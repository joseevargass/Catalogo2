<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NovaStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductSeeder::class);
    }
    /**
     * Test products table exists and has at least 12 products.
     */
    public function test_products_table_has_at_least_12_products(): void
    {
        $count = Product::count();
        $this->assertGreaterThanOrEqual(12, $count, "The database must contain at least 12 products.");
    }

    /**
     * Test home page route returns 200 OK and uses the correct view.
     */
    public function test_home_page_is_accessible_and_renders_correctly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('pages.home');
        $response->assertViewHas('products');
        $response->assertViewHas('categories');
        $response->assertSee('NOVA');
        $response->assertSee('STORE');
        $response->assertSee('Diseñado para tu');
        $response->assertSee('Explora por Categoría');
        $response->assertSee('Nuestros Productos');
        $response->assertSee('La Experiencia NOVA STORE');
    }

    /**
     * Test products from the database are rendered on the page.
     */
    public function test_products_from_database_are_displayed(): void
    {
        $firstProduct = Product::first();
        $this->assertNotNull($firstProduct);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($firstProduct->name);
        $response->assertSee($firstProduct->formatted_price);
        $response->assertSee($firstProduct->category);
    }

    /**
     * Test filtering products by category.
     */
    public function test_category_filter_works(): void
    {
        $response = $this->get('/?category=Tecnología');

        $response->assertStatus(200);
        $products = $response->viewData('products');
        foreach ($products as $product) {
            $this->assertEquals('Tecnología', $product->category);
        }
    }

    /**
     * Test search filter works.
     */
    public function test_search_filter_works(): void
    {
        $response = $this->get('/?search=Auriculares');

        $response->assertStatus(200);
        $products = $response->viewData('products');
        $this->assertGreaterThanOrEqual(1, $products->count());
        $this->assertStringContainsString('Auriculares', $products->first()->name);
    }
}
