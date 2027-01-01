<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\StoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_store_still_renders(): void
    {
        $this->get('/')->assertOk()->assertViewIs('rt.store')
            ->assertViewHas('products', fn ($items) => $items->isEmpty());
    }

    public function test_only_active_products_in_active_categories_are_visible(): void
    {
        $this->seed(CatalogSeeder::class);
        $hidden = Category::firstOrFail();
        $hidden->update(['is_active' => false]);
        $category = Category::where('is_active', true)->firstOrFail();
        $product = $category->products()->firstOrFail();
        $product->update(['is_active' => false]);

        $response = $this->get('/store')->assertOk();
        $products = $response->viewData('products');
        $this->assertNotEmpty($products);
        $this->assertFalse($products->contains('category_id', $hidden->id));
        $this->assertFalse($products->contains('id', $product->id));
        $response->assertSee('#categories/'.$category->id, false);
        $this->assertNotEmpty($products->first()->specs);
        $this->assertArrayNotHasKey('stock', $products->first()->toArray());
    }

    public function test_store_seeding_preserves_edits_and_creates_no_accounts(): void
    {
        $this->seed(StoreSeeder::class);
        $product = Product::firstOrFail();
        $count = Product::count();
        $product->update(['price' => 123]);
        $this->seed(StoreSeeder::class);

        $this->assertDatabaseCount('products', $count);
        $this->assertDatabaseCount('users', 0);
        $this->assertEquals(123, $product->fresh()->price);
    }

    public function test_customer_cannot_manage_the_catalog(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/manage/products')->assertForbidden();
        $this->post('/admin/manage/categories', ['name' => 'Screens'])->assertForbidden();
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_existing_admin_routes_and_validation(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/admin/manage/categories')->assertOk();
        $this->get('/admin/manage/products')->assertOk();
        $this->post('/admin/manage/products', ['price' => -1])
            ->assertSessionHasErrors(['category_id', 'name', 'price']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_edit_catalog_records_without_breaking_their_relationship(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post('/admin/manage/categories', ['name' => 'Screens'])->assertSessionHasNoErrors();
        $category = Category::firstOrFail();
        $this->put(route('admin.manage.categories.update', $category), [
            'name' => 'Screens', 'image' => '2',
        ])->assertSessionHasNoErrors();

        $data = [
            'name' => 'Display', 'category_id' => $category->id,
            'summary' => 'IPS panel', 'price' => 50000, 'stock' => 2, 'image' => '2',
        ];
        $this->post(route('admin.manage.products.store'), $data)->assertSessionHasNoErrors();
        $product = Product::firstOrFail();
        $this->put(route('admin.manage.products.update', $product), [
            ...$data, 'name' => 'Wide display', 'price' => 45000,
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'id' => $product->id, 'name' => 'Wide display', 'price' => 45000,
        ]);

        $this->delete(route('admin.manage.categories.destroy', $category))->assertSessionHasErrors('category');
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'image' => '2']);
        $this->delete(route('admin.manage.products.destroy', $product))->assertSessionHasNoErrors();
        $this->delete(route('admin.manage.categories.destroy', $category))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('categories', 0);
    }
}
