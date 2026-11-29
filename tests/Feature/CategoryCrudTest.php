<?php

namespace Tests\Feature;

use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_page_links_to_edit_and_delete_actions(): void
    {
        $category = CategoryProduct::query()->create([
            'category_name' => 'Makanan',
            'description' => 'Kategori makanan.',
        ]);

        $this->get(route('category.index'))
            ->assertOk()
            ->assertSee(route('category.edit', $category), false)
            ->assertSee(route('category.destroy', $category), false);
    }

    public function test_category_can_be_updated(): void
    {
        $category = CategoryProduct::query()->create([
            'category_name' => 'Makanan',
            'description' => 'Kategori makanan.',
        ]);

        $this->put(route('category.update', $category), [
            'category_name' => 'Minuman',
            'description' => 'Kategori minuman.',
        ])
            ->assertRedirect(route('category.index'))
            ->assertSessionHas('message', 'Data Berhasil Diperbarui');

        $this->assertDatabaseHas('category_product', [
            'id_category' => $category->id_category,
            'category_name' => 'Minuman',
            'description' => 'Kategori minuman.',
        ]);
    }

    public function test_category_can_be_deleted(): void
    {
        $category = CategoryProduct::query()->create([
            'category_name' => 'Makanan',
            'description' => 'Kategori makanan.',
        ]);

        $this->delete(route('category.destroy', $category))
            ->assertRedirect(route('category.index'))
            ->assertSessionHas('message', 'Data Berhasil Dihapus');

        $this->assertDatabaseMissing('category_product', [
            'id_category' => $category->id_category,
        ]);
    }
}
