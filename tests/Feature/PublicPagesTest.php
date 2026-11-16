<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Commodity;
use App\Models\SupplyOffer;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Seed data minimal untuk test
        $category = Category::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        Commodity::create([
            'category_id' => $category->id,
            'name' => 'Test Commodity',
            'slug' => 'test-commodity',
            'description' => 'Test description',
            'unit' => 'kg',
            'price' => 10000,
            'is_available' => true,
            'is_featured' => true,
        ]);

        $supplier = Supplier::create([
            'name' => 'Test Supplier',
            'phone' => '081234567890',
            'area' => 'Test Area',
            'is_active' => true,
            'is_verified' => true,
        ]);

        SupplyOffer::create([
            'supplier_id' => $supplier->id,
            'commodity_name' => 'Test Supply',
            'quantity' => 100,
            'unit' => 'kg',
            'area' => 'Test Area',
            'status' => 'approved',
            'is_public' => true,
        ]);
    }

    public function test_homepage_can_be_accessed(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('TaniHub Broker');
    }

    public function test_commodities_index_can_be_accessed(): void
    {
        $response = $this->get('/komoditas');
        $response->assertStatus(200);
        $response->assertSee('Test Commodity');
    }

    public function test_commodity_detail_can_be_accessed(): void
    {
        $response = $this->get('/komoditas/test-commodity');
        $response->assertStatus(200);
        $response->assertSee('Test Commodity');
        $response->assertSee('Test description');
    }

    public function test_supply_offers_index_can_be_accessed(): void
    {
        $response = $this->get('/peluang-pasokan');
        $response->assertStatus(200);
        $response->assertSee('Test Supply');
    }

    public function test_supply_offer_detail_does_not_expose_supplier_info(): void
    {
        $offer = SupplyOffer::first();
        $response = $this->get("/peluang-pasokan/{$offer->id}");
        
        $response->assertStatus(200);
        $response->assertSee('Test Supply');
        // Pastikan data supplier TIDAK muncul
        $response->assertDontSee('Test Supplier');
        $response->assertDontSee('081234567890');
    }

    public function test_quote_request_form_can_be_accessed(): void
    {
        $response = $this->get('/minta-penawaran');
        $response->assertStatus(200);
    }

    public function test_quote_request_can_be_submitted(): void
    {
        $response = $this->post('/minta-penawaran', [
            'company_name' => 'Test Company',
            'contact_person' => 'John Doe',
            'email' => 'john@test.com',
            'phone' => '081234567890',
            'commodity_name' => 'Test Commodity',
            'quantity' => 100,
            'unit' => 'kg',
        ]);

        $response->assertRedirect('/minta-penawaran/sukses');
        $this->assertDatabaseHas('quote_requests', [
            'company_name' => 'Test Company',
            'email' => 'john@test.com',
        ]);
    }

    public function test_quote_request_validation_works(): void
    {
        $response = $this->post('/minta-penawaran', [
            'company_name' => '',
            'email' => 'invalid-email',
            'quantity' => -10,
        ]);

        $response->assertSessionHasErrors(['company_name', 'email', 'contact_person', 'phone', 'commodity_name', 'quantity', 'unit']);
    }

    public function test_contact_form_can_be_submitted(): void
    {
        $response = $this->post('/kontak', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'subject' => 'Test Subject',
            'message' => 'This is a test message with more than 10 characters.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }

    public function test_contact_form_spam_protection_works(): void
    {
        // Submit pertama kali
        $data = [
            'name' => 'Test User',
            'email' => 'spam@example.com',
            'message' => 'This is a spam message for testing duplicate submission.',
        ];

        $this->post('/kontak', $data);

        // Submit kedua dengan data sama dalam 5 menit
        $response = $this->post('/kontak', $data);
        
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_about_page_can_be_accessed(): void
    {
        $response = $this->get('/tentang');
        $response->assertStatus(200);
    }

    public function test_contact_page_can_be_accessed(): void
    {
        $response = $this->get('/kontak');
        $response->assertStatus(200);
    }

    public function test_non_public_supply_offers_are_not_shown(): void
    {
        // Buat supply offer yang tidak public
        $supplier = Supplier::first();
        SupplyOffer::create([
            'supplier_id' => $supplier->id,
            'commodity_name' => 'Private Supply',
            'quantity' => 50,
            'unit' => 'kg',
            'area' => 'Private Area',
            'status' => 'pending',
            'is_public' => false,
        ]);

        $response = $this->get('/peluang-pasokan');
        $response->assertStatus(200);
        $response->assertDontSee('Private Supply');
    }
}
