<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificateFeedbackRequest;
use App\Models\CertificateFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Where a certificate's "Send Survey" link actually leads - no login,
 * no session; looked up by the feedback row's own unguessable token
 * rather than route-model-bound, so a tampered-with link renders a
 * clear "not found" result instead of a bare 404, the same pattern
 * TrainingCheckInController uses for scan links.
 */
class CertificateFeedbackController extends Controller
{
    public function show(string $token): View
    {
        $feedback = CertificateFeedback::where('token', $token)->with('certificate.student', 'certificate.course')->first();

        if ($feedback === null) {
            return view('certificate-feedback.show', ['result' => 'invalid']);
        }

        return view('certificate-feedback.show', [
            'result' => $feedback->isSubmitted() ? 'submitted' : 'form',
            'feedback' => $feedback,
        ]);
    }

    public function store(StoreCertificateFeedbackRequest $request, string $token): RedirectResponse
    {
        $feedback = CertificateFeedback::where('token', $token)->firstOrFail();

        if (! $feedback->isSubmitted()) {
            $feedback->forceFill([...$request->validated(), 'submitted_at' => now()])->save();
        }

        return redirect()->route('public-certificate-feedback.show', $token);
    }
}
