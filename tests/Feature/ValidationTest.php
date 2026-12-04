<?php

namespace Tests\Feature;

use App\Models\{Category, Item, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
        Storage::fake('public');
        $this->actingAs(User::where('role', 'admin')->firstOrFail());
    }

    private function payload(array $override = []): array
    {
        $start = now()->addDays(5)->setTime(9, 0);
        return array_merge([
            'title' => 'Назва5', 'description' => str_repeat('а', 20), 'category_id' => Category::first()->id,
            'starts_at' => $start->format('Y-m-d\TH:i'), 'ends_at' => $start->copy()->addHour()->format('Y-m-d\TH:i'),
            'capacity' => 1, 'status' => 'draft',
        ], $override);
    }

    public static function invalidData(): array
    {
        return [
            'назва 4 символи' => [['title' => 'Наз4'], 'title'],
            'назва 151 символ' => [['title' => str_repeat('н', 151)], 'title'],
            'опис 19 символів' => [['description' => str_repeat('о', 19)], 'description'],
            'неіснуюча категорія' => [['category_id' => 999], 'category_id'],
            'початок у минулому' => [['starts_at' => '2020-01-01T10:00'], 'starts_at'],
            'кінець = початок' => [['ends_at' => null], 'ends_at'],
            'місткість 0' => [['capacity' => 0], 'capacity'],
            'місткість 10001' => [['capacity' => 10001], 'capacity'],
            'невідомий статус' => [['status' => 'deleted'], 'status'],
            'неправильний формат дати' => [['starts_at' => '05.12.2030 10:00'], 'starts_at'],
        ];
    }

    #[DataProvider('invalidData')]
    public function test_invalid_values_are_rejected(array $override, string $field): void
    {
        $data = $this->payload($override);
        if (array_key_exists('ends_at', $override)) $data['ends_at'] = $data['starts_at'];
        $before = Item::count();
        $this->post(route('admin.items.store'), $data)->assertSessionHasErrors($field);
        $this->assertSame($before, Item::count());
    }

    public function test_boundary_values_are_accepted(): void
    {
        $this->post(route('admin.items.store'), $this->payload())->assertSessionHasNoErrors();
        $this->post(route('admin.items.store'), $this->payload(['title' => str_repeat('н', 150), 'capacity' => 10000]))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('items', ['title' => 'Назва5', 'capacity' => 1]);
    }

    public function test_wrong_mime_and_too_big_image_are_rejected(): void
    {
        $pdf = UploadedFile::fake()->create('document.pdf', 10, 'application/pdf');
        $this->post(route('admin.items.store'), $this->payload(['image' => $pdf]))->assertSessionHasErrors('image');
        $big = UploadedFile::fake()->image('big.jpg')->size(2049);
        $this->post(route('admin.items.store'), $this->payload(['image' => $big]))->assertSessionHasErrors('image');
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_capacity_cannot_be_less_than_active_applications(): void
    {
        $item = Item::where('title', 'Навчальний захід 2')->firstOrFail(); // 2 активні заявки
        $data = $this->payload(['starts_at' => $item->starts_at->format('Y-m-d\TH:i'),
            'ends_at' => $item->ends_at->format('Y-m-d\TH:i'), 'capacity' => 1, 'title' => $item->title]);
        $this->put(route('admin.items.update', $item), $data)->assertSessionHasErrors(['capacity' => 'Менше активних заявок']);
        $this->assertSame(20, $item->fresh()->capacity);
    }
}
