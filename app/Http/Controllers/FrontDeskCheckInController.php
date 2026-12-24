<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * The "scan station" screen meant to stay open all day on a dedicated
 * front-desk PC or tablet wired to a USB barcode/QR scanner. A scan types
 * the student's check-in URL followed by Enter, the same as a human
 * typing fast - the page just listens for that and loads the result into
 * an iframe, instead of every student needing their own phone to scan
 * their own card. See the inline script in the view for the capture
 * logic, and TrainingCheckInController for what actually gets loaded.
 */
class FrontDeskCheckInController extends Controller
{
    public function index(): View
    {
        return view('front-desk.check-in');
    }
}
