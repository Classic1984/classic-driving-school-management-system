<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The "scan station" kiosk screen for a dedicated front-desk PC wired to
 * a USB barcode/QR scanner - lets staff log a student's training
 * attendance by scanning their printed card instead of every student
 * needing their own phone. The actual check-in logic is unchanged and
 * already covered by TrainingCheckInTest; this just covers the kiosk
 * screen itself.
 */
class FrontDeskCheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('front-desk.check-in'))->assertRedirect('/login');
    }

    public function test_any_staff_role_can_view_the_kiosk_screen(): void
    {
        $secretary = User::factory()->secretary()->create();

        $response = $this->actingAs($secretary)->get(route('front-desk.check-in'));

        $response->assertOk();
        $response->assertSee('Front Desk Check-In');
        $response->assertSee('Ready to scan');
    }

    public function test_the_kiosk_screen_embeds_the_public_check_in_route_as_its_iframe_base(): void
    {
        $director = User::factory()->director()->create();

        $response = $this->actingAs($director)->get(route('front-desk.check-in'));

        $response->assertOk();
        $response->assertSee('/public/training-check-in/', false);
    }
}
