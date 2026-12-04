<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User, Item, Application};
use Illuminate\Foundation\Testing\RefreshDatabase;

class CourseWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_guest_sees_catalog_but_not_admin(): void
    {
        $this->get(route('items.index'))->assertOk();
        $this->get(route('admin.index'))->assertRedirect(route('login'));
        $draft = Item::where('status', 'draft')->firstOrFail();
        $this->get(route('items.show', $draft))->assertNotFound();
    }

    public function test_user_cannot_access_admin(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $this->actingAs($user)->get(route('admin.index'))->assertForbidden();
    }

    public function test_full_item_rejects_new_application(): void
    {
        $user = User::factory()->create();
        $item = Item::where('capacity', 2)->firstOrFail();
        $this->actingAs($user)->from(route('items.show', $item))
            ->post(route('applications.store', $item))
            ->assertSessionHasErrors('application');
        $this->assertSame(2, $item->activeApplications()->count());
        $this->assertDatabaseMissing('applications', [
            'item_id' => $item->id, 'user_id' => $user->id,
        ]);
    }

    public function test_cancel_and_reactivate_without_duplicate(): void
    {
        $application = Application::where('status', 'active')->firstOrFail();
        $item = $application->item;
        $this->actingAs($application->user)->from(route('items.show', $item))
            ->delete(route('applications.destroy', $item))->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $application->fresh()->status);
        $this->post(route('applications.store', $item))->assertSessionHasNoErrors();
        $this->assertSame('active', $application->fresh()->status);
        $this->post(route('applications.store', $item))->assertSessionHasErrors('application');
        $this->assertSame(1, Application::where('item_id', $item->id)
            ->where('user_id', $application->user_id)->count());
    }

    public function test_guest_cannot_apply(): void
    {
        $item = Item::where('status', 'published')->where('capacity', 20)->firstOrFail();
        $before = Application::count();
        $this->post(route('applications.store', $item))->assertRedirect(route('login'));
        $this->assertSame($before, Application::count());
    }

    public function test_application_to_past_draft_or_archived_item_is_rejected(): void
    {
        $user = User::factory()->create();
        $past = Item::where('status', 'published')->where('capacity', 20)->firstOrFail();
        $past->update(['starts_at' => now()->subDay(), 'ends_at' => now()->subDay()->addHours(2)]);
        foreach ([$past, Item::where('status', 'draft')->first(), Item::where('status', 'archived')->first()] as $item) {
            $this->actingAs($user)->post(route('applications.store', $item))
                ->assertSessionHasErrors(['application' => 'Запис закрито']);
        }
        $this->assertSame(0, $user->applications()->count());
    }

    public function test_user_cannot_cancel_foreign_application(): void
    {
        $foreign = Application::where('status', 'active')->firstOrFail();
        $other = User::factory()->create();
        $this->actingAs($other)->delete(route('applications.destroy', $foreign->item), ['user_id' => $foreign->user_id])
            ->assertNotFound();
        $this->assertSame('active', $foreign->fresh()->status);
    }

    public function test_unknown_item_returns_404(): void
    {
        $this->get('/items/999999')->assertNotFound();
    }
}
