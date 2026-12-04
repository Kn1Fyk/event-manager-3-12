<?php

namespace Tests\Feature;

use App\Models\{Application, Category, Item, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    private function payload(array $override = []): array
    {
        $start = now()->addDays(10)->setTime(10, 0);
        return array_merge([
            'title' => 'Тестовий захід', 'description' => 'Опис тестового заходу довжиною понад двадцять символів.',
            'category_id' => Category::first()->id, 'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->copy()->addHours(2)->format('Y-m-d\TH:i'), 'capacity' => 25, 'status' => 'published',
        ], $override);
    }

    public function test_admin_creates_and_updates_item(): void
    {
        $this->actingAs($this->admin)->post(route('admin.items.store'), $this->payload())
            ->assertRedirect(route('admin.items.index'))->assertSessionHas('success', 'Створено');
        $item = Item::where('title', 'Тестовий захід')->firstOrFail();
        $this->assertSame($this->admin->id, $item->created_by);

        $this->put(route('admin.items.update', $item), $this->payload(['title' => 'Оновлений захід', 'capacity' => 30]))
            ->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseHas('items', ['id' => $item->id, 'title' => 'Оновлений захід', 'capacity' => 30]);
    }

    public function test_user_gets_403_on_admin_actions(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $item = Item::first();
        $this->actingAs($user)->get(route('admin.items.index'))->assertForbidden();
        $this->post(route('admin.items.store'), $this->payload())->assertForbidden();
        $this->put(route('admin.items.update', $item), $this->payload())->assertForbidden();
        $this->delete(route('admin.items.destroy', $item))->assertForbidden();
        $this->get(route('admin.statistics'))->assertForbidden();
        $this->assertDatabaseMissing('items', ['title' => 'Тестовий захід']);
    }

    public function test_destroy_archives_item_with_applications_and_keeps_them(): void
    {
        $item = Item::where('title', 'Навчальний захід 6')->firstOrFail(); // лише скасовані заявки
        $count = $item->applications()->count();
        $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item))
            ->assertSessionHas('success', 'Об’єкт архівовано');
        $this->assertSame('archived', $item->fresh()->status);
        $this->assertSame($count, Application::where('item_id', $item->id)->count());
    }

    public function test_destroy_deletes_item_without_applications(): void
    {
        $item = Item::doesntHave('applications')->firstOrFail();
        $this->actingAs($this->admin)->delete(route('admin.items.destroy', $item))
            ->assertSessionHas('success', 'Об’єкт видалено');
        $this->assertModelMissing($item);
    }

    public function test_unchanged_past_start_is_allowed_on_update(): void
    {
        $item = Item::doesntHave('applications')->firstOrFail();
        $item->update(['starts_at' => now()->subDays(2)->setTime(10, 0), 'ends_at' => now()->subDays(2)->setTime(12, 0)]);
        $data = $this->payload(['starts_at' => $item->starts_at->format('Y-m-d\TH:i'),
            'ends_at' => $item->ends_at->format('Y-m-d\TH:i'), 'title' => 'Минулий захід']);
        $this->actingAs($this->admin)->put(route('admin.items.update', $item), $data)->assertSessionHasNoErrors();
        $this->assertSame('Минулий захід', $item->fresh()->title);
    }
}
