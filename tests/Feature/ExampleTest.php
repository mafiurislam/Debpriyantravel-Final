<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Specialization;
use App\Models\TourPackage;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test all front-end website pages return 200 OK.
     */
    public function test_all_frontend_pages_return_200_ok(): void
    {
        $pages = [
            '/',
            '/about',
            '/services',
            '/packages',
            '/car-rental',
            '/bus-booking',
            '/contact',
        ];

        foreach ($pages as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('Debpriyan');
            $response->assertSee('ডেভেলপমেন্ট বাই');
            $response->assertSee('ওয়েবগ্রিড.স্টোর');
        }
    }

    /**
     * Test every card across all sections has at least 5 sliding images and renders carousels.
     */
    public function test_every_card_has_minimum_five_sliding_images(): void
    {
        foreach (Service::all() as $service) {
            $this->assertGreaterThanOrEqual(5, count($service->slider_images), "Service {$service->title} must have at least 5 sliding images.");
        }

        foreach (Specialization::all() as $spec) {
            $this->assertGreaterThanOrEqual(5, count($spec->slider_images), "Specialization {$spec->title} must have at least 5 sliding images.");
        }

        foreach (Vehicle::all() as $vehicle) {
            $this->assertGreaterThanOrEqual(5, count($vehicle->slider_images), "Vehicle {$vehicle->name} must have at least 5 sliding images.");
        }

        foreach (TourPackage::all() as $pkg) {
            $this->assertGreaterThanOrEqual(5, count($pkg->slider_images), "TourPackage {$pkg->name} must have at least 5 sliding images.");
        }

        $homeResp = $this->get('/');
        $homeResp->assertStatus(200);
        $homeResp->assertSee('card-image-carousel');
        $homeResp->assertSee('homeServiceCarousel-1');
        $homeResp->assertSee('homeSpecCarousel-1');
        $homeResp->assertSee('homeFleetCarousel-1');

        $packagesResp = $this->get('/packages');
        $packagesResp->assertStatus(200);
        $packagesResp->assertSee('pkgCarousel-1');

        $carRentalResp = $this->get('/car-rental');
        $carRentalResp->assertStatus(200);
        $carRentalResp->assertSee('carRentalFleetCarousel-1');
    }

    /**
     * Test admin login and dashboard access.
     */
    public function test_admin_authentication_flow(): void
    {
        // 1. Unauthenticated access to /admin redirects to /admin/login
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');

        // 1b. Login page does not expose credentials or suggestions
        $loginPage = $this->get('/admin/login');
        $loginPage->assertStatus(200);
        $loginPage->assertDontSee('adminat@12345');
        $loginPage->assertDontSee('admin123');
        $loginPage->assertDontSee('Authorized Credentials');

        // 2. Login with user ID adminat@12345 and password admin123
        $response = $this->post('/admin/login', [
            'login' => 'adminat@12345',
            'password' => 'admin123',
        ]);
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        // 3. Test all admin sections return 200 OK
        $adminUrls = [
            '/admin/dashboard',
            '/admin/card-sliders',
            '/admin/sliders',
            '/admin/route-highlight',
            '/admin/services',
            '/admin/specializations',
            '/admin/videos',
            '/admin/vehicles',
            '/admin/packages',
            '/admin/settings',
            '/admin/inquiries',
        ];

        foreach ($adminUrls as $url) {
            $resp = $this->get($url);
            $resp->assertStatus(200);
        }
    }

    /**
     * Test admin full CRUD for card sliding images (Add, Edit/Change, Delete).
     */
    public function test_admin_can_perform_crud_on_card_slider_images(): void
    {
        $user = User::first();
        $this->actingAs($user);

        $service = Service::first();
        $initialCount = count($service->slider_images);
        $this->assertGreaterThanOrEqual(5, $initialCount);

        // 1. CREATE (Add a new slide image to card)
        $addResp = $this->post("/admin/card-sliders/service/{$service->id}/images", [
            'image_path' => 'assets/images/kolkata-tour.webp',
        ]);
        $addResp->assertRedirect();
        $service->refresh();
        $this->assertCount($initialCount + 1, $service->slider_images);
        $this->assertEquals('assets/images/kolkata-tour.webp', $service->slider_images[$initialCount]);

        // 2. UPDATE (Change/Replace a specific slide image inside the card)
        $updateResp = $this->put("/admin/card-sliders/service/{$service->id}/images/1", [
            'image_path' => 'assets/images/pkg-digha.jpg',
        ]);
        $updateResp->assertRedirect();
        $service->refresh();
        $this->assertEquals('assets/images/pkg-digha.jpg', $service->slider_images[1]);

        // 3. DELETE (Delete a specific slide image from the card)
        $deleteResp = $this->delete("/admin/card-sliders/service/{$service->id}/images/{$initialCount}");
        $deleteResp->assertRedirect();
        $service->refresh();
        $this->assertCount($initialCount, $service->slider_images);
    }

    /**
     * Test customer inquiry submission.
     */
    public function test_customer_can_submit_inquiry(): void
    {
        $response = $this->post('/inquiry/submit', [
            'name' => 'Sourav Ganguly',
            'phone' => '9876543210',
            'email' => 'sourav@example.com',
            'service_type' => 'Car Rental',
            'pickup_location' => 'Behala',
            'drop_location' => 'Airport',
            'journey_date' => '2026-12-01',
            'message' => 'Need Dzire with AC',
        ]);

        $this->assertDatabaseHas('inquiries', [
            'phone' => '9876543210',
            'name' => 'Sourav Ganguly',
        ]);
    }

    /**
     * Test admin can update sections without 500 error.
     */
    public function test_admin_can_update_all_sections(): void
    {
        $user = User::first();
        $this->actingAs($user);

        // 1. Test Service update
        $service = Service::first();
        $resp = $this->put('/admin/services/'.$service->id, [
            'title' => 'Updated Dzire Rental',
            'bengali_subtitle' => 'আপডেটেড গাড়ি ভাড়া',
            'category' => 'Rental',
            'description' => 'Updated description text',
            'icon' => 'fa-solid fa-car',
            'image' => $service->image,
            'btn_text' => 'Book Now',
            'whatsapp_message' => 'Hello test message',
            'sort_order' => 1,
            'is_active' => '1',
        ]);
        $resp->assertRedirect('/admin/services');
        $this->assertDatabaseHas('services', ['title' => 'Updated Dzire Rental']);

        // 2. Test Settings update
        $resp = $this->post('/admin/settings', [
            'site_name' => 'Debpriyan Travels Live',
            'phone_1' => '9433053668',
            'phone_2' => '9432430360',
        ]);
        $resp->assertRedirect();
        $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'Debpriyan Travels Live']);

        // 3. Test Route Highlight update
        $resp = $this->put('/admin/route-highlight', [
            'title' => 'All India Bus Booking Live',
            'badge' => 'PAN-INDIA',
            'bengali_tagline' => 'সেরা পরিষেবা',
            'description' => 'Test description',
            'routes' => 'KOLKATA, DELHI, MUMBAI',
            'phone' => '9433053668',
            'email' => 'test@example.com',
            'address' => 'Kolkata',
        ]);
        $resp->assertRedirect();
        $this->assertDatabaseHas('route_highlights', ['title' => 'All India Bus Booking Live']);
    }
}
