<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Front Desk Check-In') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <p class="mb-4 text-sm text-gray-500">
                {{ __('Leave this screen open on a PC or tablet wired to a USB barcode/QR scanner. Scanning a student\'s training card here logs their attendance automatically - no need for each student to use their own phone.') }}
            </p>

            <div id="cdsms-kiosk-ready" class="rounded-2xl bg-white ring-1 ring-gray-200 p-12 text-center">
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gold-50 text-gold-500">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 0 1 1-1h2M4 17v2a1 1 0 0 0 1 1h2m10-14h2a1 1 0 0 1 1 1v2m-3 11h2a1 1 0 0 0 1-1v-2M4 12h16" />
                    </svg>
                </span>
                <p class="mt-6 text-xl font-bold text-gray-900">{{ __('Ready to scan') }}</p>
                <p class="mt-2 text-sm text-gray-500">{{ __('Scan a student\'s training card to log today\'s attendance.') }}</p>
            </div>

            <div id="cdsms-kiosk-result" class="hidden rounded-2xl bg-white ring-1 ring-gray-200 overflow-hidden">
                <iframe id="cdsms-kiosk-iframe" class="w-full" style="height: 70vh; border: 0;" src="about:blank" title="{{ __('Check-in result') }}"></iframe>
                <div class="flex items-center justify-between gap-4 border-t border-gray-100 px-6 py-3">
                    <p id="cdsms-kiosk-countdown" class="text-xs text-gray-400"></p>
                    <button type="button" id="cdsms-kiosk-reset" class="text-sm font-semibold text-gold-600 hover:underline">{{ __('Scan Next Student') }}</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const checkInBase = @json(route('public-training.check-in', ['token' => 'CDSMS_TOKEN_PLACEHOLDER'])).replace('CDSMS_TOKEN_PLACEHOLDER', '');
            const readyEl = document.getElementById('cdsms-kiosk-ready');
            const resultEl = document.getElementById('cdsms-kiosk-result');
            const iframe = document.getElementById('cdsms-kiosk-iframe');
            const countdownEl = document.getElementById('cdsms-kiosk-countdown');
            const resetButton = document.getElementById('cdsms-kiosk-reset');
            const terminalResults = ['logged', 'already-logged', 'not-eligible', 'invalid'];

            let buffer = '';
            let lastKeyAt = 0;
            let countdownTimer = null;

            function showReady() {
                clearInterval(countdownTimer);
                countdownTimer = null;
                iframe.src = 'about:blank';
                resultEl.classList.add('hidden');
                readyEl.classList.remove('hidden');
                countdownEl.textContent = '';
            }

            function showResult(token) {
                if (!/^[A-Za-z0-9_-]+$/.test(token)) {
                    return;
                }

                clearInterval(countdownTimer);
                countdownTimer = null;
                countdownEl.textContent = '';
                readyEl.classList.add('hidden');
                resultEl.classList.remove('hidden');
                iframe.src = checkInBase + encodeURIComponent(token);
            }

            function extractToken(scanned) {
                scanned = scanned.trim();
                const marker = '/public/training-check-in/';
                const markerIndex = scanned.indexOf(marker);

                if (markerIndex !== -1) {
                    scanned = scanned.slice(markerIndex + marker.length);
                }

                return scanned.split('?')[0].split('/')[0];
            }

            // A USB scanner behaves like someone typing very fast and then
            // pressing Enter - this buffers keystrokes and resets the buffer
            // if too much time passes between them, so ordinary slow human
            // typing elsewhere on the page doesn't get mistaken for a scan.
            function handleScannerKeydown(event) {
                const now = Date.now();

                if (now - lastKeyAt > 300) {
                    buffer = '';
                }
                lastKeyAt = now;

                if (event.key === 'Enter') {
                    const scanned = buffer;
                    buffer = '';

                    if (scanned.length > 0) {
                        showResult(extractToken(scanned));
                    }

                    return;
                }

                if (event.key.length === 1) {
                    buffer += event.key;
                }
            }

            document.addEventListener('keydown', handleScannerKeydown);

            // Clicking something inside the result iframe (e.g. the
            // instructor/vehicle picker) moves keyboard focus into that
            // frame's own document, whose key events never reach the
            // listener above - iframes don't bubble events to their parent.
            // Re-attaching the same handler inside the iframe on every load
            // keeps a scan working no matter which document currently has
            // focus. Safe same-origin access - this iframe only ever loads
            // the public-training.check-in route on this same domain.
            iframe.addEventListener('load', function () {
                if (iframe.contentDocument) {
                    iframe.contentDocument.addEventListener('keydown', handleScannerKeydown);
                }
            });

            resetButton.addEventListener('click', showReady);

            // The check-in page (training-check-in/show.blade.php) posts its
            // result back here once it loads in the iframe above, so this
            // screen knows when to auto-reset for the next student instead
            // of leaving a stale result on screen indefinitely.
            window.addEventListener('message', function (event) {
                if (event.origin !== window.location.origin || !event.data || event.data.cdsmsCheckIn !== true) {
                    return;
                }

                clearInterval(countdownTimer);
                countdownTimer = null;

                if (!terminalResults.includes(event.data.result)) {
                    countdownEl.textContent = '';
                    return;
                }

                let secondsLeft = 6;
                countdownEl.textContent = '{{ __('Next scan in') }} ' + secondsLeft + 's...';

                countdownTimer = setInterval(function () {
                    secondsLeft -= 1;

                    if (secondsLeft <= 0) {
                        showReady();
                        return;
                    }

                    countdownEl.textContent = '{{ __('Next scan in') }} ' + secondsLeft + 's...';
                }, 1000);
            });
        })();
    </script>
</x-app-layout>
