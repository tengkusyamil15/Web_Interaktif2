<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_shows_product_details_from_database(): void
    {
        Product::query()->forceCreate([
            'name_product' => 'Teh Inggris',
            'stock_product' => 19,
            'price_product' => 96000,
            'description_product' => 'Teh yang dikemas dalam 100 gram.',
        ]);

        $this->get('/product')
            ->assertOk()
            ->assertViewIs('pages.product.show')
            ->assertSee('Teh Inggris')
            ->assertSee('19')
            ->assertSee('Rp 96.000')
            ->assertSee('Teh yang dikemas dalam 100 gram.');
    }

    public function test_product_page_paginates_products(): void
    {
        foreach (range(1, 11) as $number) {
            Product::query()->forceCreate([
                'name_product' => 'Produk '.$number,
                'stock_product' => 10,
                'price_product' => 1000,
                'description_product' => 'Deskripsi produk.',
            ]);
        }

        $this->get('/product?page=2')
            ->assertOk()
            ->assertSee('Produk 11')
            ->assertDontSee('Produk 1')
            ->assertSee('page=1')
            ->assertSee('page=2');
    }

    public function test_valid_product_submission_stores_product_and_shows_success_message(): void
    {
        $this->get(route('products.add'))
            ->assertOk()
            ->assertSee('name="description_product"', false);

        $this->post(route('products.store'), [
            'name_product' => 'Chiki Foros',
            'stock_product' => 5,
            'price_product' => 5000,
            'description_product' => 'Rasa nasi goreng',
        ])
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('message', 'Data Berhasil Ditambahkan');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Data Berhasil Ditambahkan');

        $this->assertDatabaseHas('products', [
            'name_product' => 'Chiki Foros',
            'stock_product' => 5,
            'price_product' => 5000,
            'description_product' => 'Rasa nasi goreng',
        ]);
    }
}
