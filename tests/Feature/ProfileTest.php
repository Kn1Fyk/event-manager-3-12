<?php

namespace Tests\Feature;

use App\Models\{Application, Item, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_user_sees_only_own_applications(): void
    {
        $owner = User::factory()->create();
        $item = Item::where('title', 'Навчальний захід 9')->firstOrFail();
        Application::create(['user_id' => $owner->id, 'item_id' => $item->id, 'status' => 'active']);
        $other = User::where('email', 'user1@example.test')->firstOrFail();

        $this->actingAs($owner)->get(route('profile'))->assertOk()
            ->assertSee('Навчальний захід 9')->assertDontSee('Навчальний захід 5')
            ->assertViewHas('applications', fn ($a) => $a->total() === 1 && $a->first()->item_id === $item->id);
        // сторонній user_id у URL ігнорується: User 1 бачить лише свої 6 заявок
        $this->actingAs($other)->get(route('profile').'?user_id='.$owner->id)->assertOk()
            ->assertSee('user1@example.test')->assertDontSee('Навчальний захід 9')
            ->assertViewHas('applications', fn ($a) => $a->total() === 6 && $a->every(fn ($x) => $x->user_id === $other->id));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }

    public function test_archived_item_is_shown_without_link_and_can_be_cancelled(): void
    {
        $user = User::where('email', 'user1@example.test')->firstOrFail();
        $item = Item::where('title', 'Навчальний захід 2')->firstOrFail();
        $item->update(['status' => 'archived']);
        $this->actingAs($user)->get(route('profile'))
            ->assertDontSee(route('items.show', $item).'"', false)->assertSee('Навчальний захід 2');
        $this->delete(route('applications.destroy', $item))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('applications', ['user_id' => $user->id, 'item_id' => $item->id, 'status' => 'cancelled']);
    }
}
