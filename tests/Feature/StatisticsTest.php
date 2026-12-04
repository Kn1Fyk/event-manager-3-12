<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistics_match_seeded_data(): void
    {
        $this->withoutVite();
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.statistics'))->assertOk()
            ->assertViewHas('stats', [
                'Усі об’єкти' => 15, 'Опубліковані' => 12, 'Користувачі' => 3, 'Активні заявки' => 10,
            ])
            ->assertViewHas('top', fn ($top) => $top->count() === 5
                && $top->pluck('active_applications_count')->all() === [2, 2, 2, 2, 2]
                && $top->first()->title === 'Навчальний захід 1')
            ->assertDontSee('$2y$');
    }
}
