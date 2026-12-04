<?php

namespace Tests\Feature;

use App\Models\{Category, Item, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_is_stored_and_replaced(): void
    {
        $this->withoutVite();
        $this->seed();
        Storage::fake('public');
        $admin = User::where('role', 'admin')->firstOrFail();
        $start = now()->addDays(3)->setTime(10, 0);
        $data = ['title' => 'Захід із зображенням', 'description' => 'Опис заходу із завантаженим зображенням.',
            'category_id' => Category::first()->id, 'starts_at' => $start->format('Y-m-d\TH:i'),
            'ends_at' => $start->copy()->addHours(3)->format('Y-m-d\TH:i'), 'capacity' => 10, 'status' => 'published'];

        $this->actingAs($admin)->post(route('admin.items.store'),
            $data + ['image' => UploadedFile::fake()->image('photo.jpg', 800, 450)])->assertSessionHasNoErrors();
        $item = Item::where('title', 'Захід із зображенням')->firstOrFail();
        $this->assertStringStartsWith('items/', $item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
        $old = $item->image_path;

        $this->put(route('admin.items.update', $item),
            $data + ['image' => UploadedFile::fake()->image('new.png', 640, 360)])->assertSessionHasNoErrors();
        $new = $item->fresh()->image_path;
        $this->assertNotSame($old, $new);
        Storage::disk('public')->assertExists($new);
        Storage::disk('public')->assertMissing($old);
    }
}
