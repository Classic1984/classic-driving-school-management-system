<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateFeedback;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_survey_form_is_shown_for_a_valid_unsubmitted_token(): void
    {
        $certificate = Certificate::factory()->create();
        $feedback = CertificateFeedback::factory()->for($certificate)->create();

        $response = $this->get(route('public-certificate-feedback.show', $feedback->token));

        $response->assertOk();
        $response->assertSee('How was your training?');
    }

    public function test_an_unrecognized_token_shows_an_invalid_link_message_instead_of_a_404(): void
    {
        $response = $this->get(route('public-certificate-feedback.show', 'not-a-real-token'));

        $response->assertOk();
        $response->assertSee('Invalid Link');
    }

    public function test_a_student_can_submit_feedback(): void
    {
        $certificate = Certificate::factory()->create();
        $feedback = CertificateFeedback::factory()->for($certificate)->create();

        $response = $this->post(route('public-certificate-feedback.store', $feedback->token), [
            'rating' => 4,
            'comment' => 'Great instructors!',
        ]);

        $response->assertRedirect(route('public-certificate-feedback.show', $feedback->token));
        $this->assertTrue($feedback->fresh()->isSubmitted());
        $this->assertSame(4, $feedback->fresh()->rating);
        $this->assertSame('Great instructors!', $feedback->fresh()->comment);
    }

    public function test_feedback_requires_a_rating_between_one_and_five(): void
    {
        $certificate = Certificate::factory()->create();
        $feedback = CertificateFeedback::factory()->for($certificate)->create();

        $response = $this->post(route('public-certificate-feedback.store', $feedback->token), [
            'rating' => 6,
        ]);

        $response->assertSessionHasErrors('rating');
        $this->assertFalse($feedback->fresh()->isSubmitted());
    }

    public function test_the_already_submitted_page_is_shown_once_feedback_has_been_recorded(): void
    {
        $certificate = Certificate::factory()->create();
        $feedback = CertificateFeedback::factory()->for($certificate)->submitted()->create();

        $response = $this->get(route('public-certificate-feedback.show', $feedback->token));

        $response->assertOk();
        $response->assertSee('Thank You!');
    }

    public function test_feedback_cannot_be_resubmitted_once_already_recorded(): void
    {
        $certificate = Certificate::factory()->create();
        $feedback = CertificateFeedback::factory()->for($certificate)->submitted()->create(['rating' => 2, 'comment' => 'Original comment']);

        $this->post(route('public-certificate-feedback.store', $feedback->token), [
            'rating' => 5,
            'comment' => 'Overwritten comment',
        ]);

        $this->assertSame(2, $feedback->fresh()->rating);
        $this->assertSame('Original comment', $feedback->fresh()->comment);
    }
}
