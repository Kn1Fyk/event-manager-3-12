<?php

namespace Tests\Feature;

use App\Models\{Category, Item};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_only_published_items_nine_per_page(): void
    {
        $this->get(route('items.index'))->assertOk()
            ->assertViewHas('items', fn ($items) => $items->count() === 9 && $items->total() === 12
                && $items->every(fn ($i) => $i->status === 'published'));
        $this->get(route('items.index', ['page' => 2]))
            ->assertViewHas('items', fn ($items) => $items->count() === 3);
        $this->get(route('items.index', ['q' => 'Навчальний захід 13']))
            ->assertViewHas('items', fn ($items) => $items->total() === 0);
    }

    public function test_search_category_and_dates_combine(): void
    {
        $cat = Category::where('slug', 'conference')->firstOrFail();
        $from = now()->addDays(4)->toDateString();
        $this->get(route('items.index', ['q' => 'захід', 'category' => $cat->id, 'from' => $from]))
            ->assertViewHas('items', fn ($items) => $items->pluck('title')->all()
                === ['Навчальний захід 4', 'Навчальний захід 7', 'Навчальний захід 10']);
        $this->get(route('items.index', ['q' => 'захід 1']))
            ->assertViewHas('items', fn ($items) => $items->total() === 4);
        $this->get(route('items.index', ['to' => now()->addDays(2)->toDateString()]))
            ->assertViewHas('items', fn ($items) => $items->total() === 2);
    }

    public function test_pagination_keeps_query_string(): void
    {
        $this->get(route('items.index', ['q' => 'захід']))->assertOk()
            ->assertSee('q=%D0%B7%D0%B0%D1%85%D1%96%D0%B4&amp;page=2', false);
    }

    public function test_invalid_filters_redirect_to_clean_catalog(): void
    {
        $this->get(route('items.index', ['category' => 999]))
            ->assertRedirect(route('items.index'))->assertSessionHasErrors('category');
        $this->get(route('items.index', ['from' => '2030-01-10', 'to' => '2030-01-01']))
            ->assertRedirect(route('items.index'))->assertSessionHasErrors('to');
    }
}
