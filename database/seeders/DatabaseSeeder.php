<?php

namespace Database\Seeders;

use App\Models\{User, Category, Item, Application};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@example.test']);
        $admin->forceFill(['name' => 'Admin', 'role' => 'admin',
            'password' => Hash::make('DemoPass123!')])->save();

        $users = collect([1, 2])->map(function ($n) {
            return User::updateOrCreate(['email' => "user$n@example.test"], [
                'name' => "User $n", 'password' => Hash::make('DemoPass123!'),
            ]);
        });

        // Назви категорій українською; slug залишено як у методичці
        $names = ['conference' => 'Конференції', 'training' => 'Тренінги', 'competition' => 'Змагання'];
        $categories = collect(array_keys($names))
            ->map(fn ($slug) => Category::firstOrCreate(['slug' => $slug],
                ['name' => $names[$slug]]));

        for ($i = 1; $i <= 15; $i++) {
            $item = Item::updateOrCreate(['title' => "Навчальний захід $i"], [
                'category_id' => $categories[($i - 1) % 3]->id,
                'created_by' => $admin->id,
                'description' => 'Демонстраційний опис навчального заходу.',
                'starts_at' => now()->addDays($i)->startOfHour(),
                'ends_at' => now()->addDays($i)->startOfHour()->addHours(2),
                'capacity' => $i === 1 ? 2 : 20,
                'status' => $i <= 12 ? 'published' :
                    ($i === 15 ? 'archived' : 'draft'),
            ]);

            if ($i <= 6) {
                foreach ($users as $user) {
                    Application::updateOrCreate([
                        'user_id' => $user->id, 'item_id' => $item->id,
                    ], ['status' => $i === 6 ? 'cancelled' : 'active']);
                }
            }
        }
    }
}
