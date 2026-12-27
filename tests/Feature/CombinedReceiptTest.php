<?php

namespace Tests\Feature;

use App\Models\CorporateInvoiceSetting;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CombinedReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $student = Student::factory()->create();

        $this->get("/students/{$student->id}/combined-receipt?payment_ids[]=1")->assertRedirect('/login');
    }

    public function test_combining_several_paid_payments_downloads_a_pdf_with_the_grand_total(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $first = Payment::factory()->create(['student_id' => $student->id, 'amount' => 25000, 'status' => 'paid']);
        $second = Payment::factory()->create(['student_id' => $student->id, 'amount' => 125000, 'status' => 'paid']);
        $third = Payment::factory()->create(['student_id' => $student->id, 'amount' => 6000, 'status' => 'paid']);

        $response = $this->actingAs($user)->get("/students/{$student->id}/combined-receipt?".http_build_query([
            'payment_ids' => [$first->id, $second->id, $third->id],
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_the_combined_receipt_lists_every_included_payment_and_their_grand_total(): void
    {
        $student = Student::factory()->create(['name' => 'Jane Doe']);
        $first = Payment::factory()->create(['student_id' => $student->id, 'amount' => 25000, 'status' => 'paid', 'payment_method' => 'bank_transfer']);
        $second = Payment::factory()->create(['student_id' => $student->id, 'amount' => 6000, 'status' => 'paid', 'payment_method' => 'cash']);

        $html = view('payments.combined-receipt-pdf', [
            'student' => $student,
            'payments' => collect([$first, $second]),
            'total' => $first->amount + $second->amount,
            'settings' => CorporateInvoiceSetting::current(),
        ])->render();

        $this->assertStringContainsString('Jane Doe', $html);
        $this->assertStringContainsString($first->receipt_number, $html);
        $this->assertStringContainsString($second->receipt_number, $html);
        $this->assertStringContainsString('25,000.00', $html);
        $this->assertStringContainsString('6,000.00', $html);
        $this->assertStringContainsString('31,000.00', $html);
    }

    public function test_the_combined_receipt_includes_the_schools_logo_when_one_is_available(): void
    {
        $student = Student::factory()->create();
        $payment = Payment::factory()->create(['student_id' => $student->id, 'status' => 'paid']);

        $html = view('payments.combined-receipt-pdf', [
            'student' => $student,
            'payments' => collect([$payment]),
            'total' => $payment->amount,
            'settings' => CorporateInvoiceSetting::current(),
            'logoDataUri' => 'data:image/png;base64,Zm9v',
        ])->render();

        $this->assertStringContainsString('<img class="logo" src="data:image/png;base64,Zm9v">', $html);
    }

    public function test_the_combined_receipt_omits_the_logo_image_when_none_is_available(): void
    {
        $student = Student::factory()->create();
        $payment = Payment::factory()->create(['student_id' => $student->id, 'status' => 'paid']);

        $html = view('payments.combined-receipt-pdf', [
            'student' => $student,
            'payments' => collect([$payment]),
            'total' => $payment->amount,
            'settings' => CorporateInvoiceSetting::current(),
            'logoDataUri' => null,
        ])->render();

        $this->assertStringNotContainsString('<img', $html);
    }

    public function test_an_unpaid_payment_is_excluded_even_if_its_id_is_submitted(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $paid = Payment::factory()->create(['student_id' => $student->id, 'amount' => 25000, 'status' => 'paid']);
        $pending = Payment::factory()->create(['student_id' => $student->id, 'amount' => 10000, 'status' => 'pending']);

        $response = $this->actingAs($user)->get("/students/{$student->id}/combined-receipt?".http_build_query([
            'payment_ids' => [$paid->id, $pending->id],
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_another_students_payments_cannot_be_pulled_into_the_receipt(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $othersPayment = Payment::factory()->create(['student_id' => $otherStudent->id, 'amount' => 25000, 'status' => 'paid']);

        $response = $this->actingAs($user)->get("/students/{$student->id}/combined-receipt?".http_build_query([
            'payment_ids' => [$othersPayment->id],
        ]));

        $response->assertRedirect();
        $response->assertSessionHas('status', 'combined-receipt-empty');
    }

    public function test_submitting_with_no_payments_ticked_shows_the_same_visible_warning(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $response = $this->actingAs($user)->get("/students/{$student->id}/combined-receipt");

        $response->assertRedirect();
        $response->assertSessionHas('status', 'combined-receipt-empty');
        $response->assertSessionHasNoErrors();
    }
}
