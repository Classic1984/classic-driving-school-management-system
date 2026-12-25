<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Certificate') }}
        </h2>
    </x-slot>

    @php
        $transmissionLabels = ['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Manual & Automatic'];
        $transmissionLabel = $transmissionLabels[$certificate->course->course_type] ?? null;
        $levelLabel = $certificate->course->level ? ucfirst($certificate->course->level) : null;
    @endphp

    <style>
        .certificate-card {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    </style>

    <div class="py-12 print:py-0">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 print:max-w-full print:px-0">
            @if (session('status') === 'certificate-whatsapp-sent')
                <p class="print:hidden mb-4 text-sm font-medium text-green-600">{{ __('Certificate sent via WhatsApp.') }}</p>
            @elseif (session('status') === 'certificate-whatsapp-not-configured')
                <p class="print:hidden mb-4 text-sm font-medium text-red-600">{{ __('WhatsApp sending isn\'t set up yet. Ask your developer to add the Twilio WhatsApp credentials.') }}</p>
            @elseif (session('status') === 'certificate-whatsapp-no-phone')
                <p class="print:hidden mb-4 text-sm font-medium text-red-600">
                    {{ __('This student has no phone number on file.') }}
                    <a href="{{ route('students.edit', $certificate->student) }}" class="underline hover:no-underline">{{ __('Add one') }}</a>
                    {{ __('and try again.') }}
                </p>
            @elseif (session('status') === 'certificate-whatsapp-failed')
                <p class="print:hidden mb-4 text-sm font-medium text-red-600">{{ __('WhatsApp could not deliver this message. Double-check the phone number is correct and on WhatsApp, or use "Open in WhatsApp" below to send it yourself.') }}</p>
            @elseif (session('status') === 'certificate-feedback-no-phone')
                <p class="print:hidden mb-4 text-sm font-medium text-red-600">
                    {{ __('This student has no phone number on file.') }}
                    <a href="{{ route('students.edit', $certificate->student) }}" class="underline hover:no-underline">{{ __('Add one') }}</a>
                    {{ __('and try again.') }}
                </p>
            @endif
            <div class="certificate-card relative bg-navy-800 text-white p-1.5 sm:p-2 rounded-2xl print:rounded-none overflow-hidden">
                <div class="relative border-2 border-gold-500/70 rounded-xl p-8 sm:p-14 text-center">
                    <div class="pointer-events-none absolute inset-3 rounded-lg border border-gold-500/25"></div>

                    <!-- Corner flourishes -->
                    <svg class="absolute top-3 left-3 h-8 w-8 text-gold-500/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" d="M2 13V4a2 2 0 0 1 2-2h9" /><path stroke-linecap="round" d="M2 2l9 9" /></svg>
                    <svg class="absolute top-3 right-3 h-8 w-8 text-gold-500/60 -scale-x-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" d="M2 13V4a2 2 0 0 1 2-2h9" /><path stroke-linecap="round" d="M2 2l9 9" /></svg>
                    <svg class="absolute bottom-3 left-3 h-8 w-8 text-gold-500/60 -scale-y-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" d="M2 13V4a2 2 0 0 1 2-2h9" /><path stroke-linecap="round" d="M2 2l9 9" /></svg>
                    <svg class="absolute bottom-3 right-3 h-8 w-8 text-gold-500/60 -scale-x-100 -scale-y-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" d="M2 13V4a2 2 0 0 1 2-2h9" /><path stroke-linecap="round" d="M2 2l9 9" /></svg>

                    <!-- Top row: FRSC seal · Certificate No -->
                    <div class="relative flex items-start justify-between gap-3 text-left">
                        <div class="flex items-center gap-2">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-gold-400 bg-white p-1 overflow-hidden">
                                <img src="{{ asset('images/frsc-logo.jpg') }}" alt="{{ __('FRSC') }}" class="h-full w-full object-contain">
                            </span>
                            <div>
                                <p class="text-[8px] uppercase tracking-wide text-gold-400 leading-tight">{{ __('FRSC Approved No.') }}</p>
                                <p class="text-[9px] font-mono text-gold-300 leading-tight">FRSC/008679/RV/0042</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] uppercase tracking-widest text-gold-400">{{ __('Certificate No.') }}</p>
                            <p class="text-sm font-mono text-gold-300">{{ $certificate->certificate_number }}</p>
                        </div>
                    </div>

                    <x-application-logo class="h-16 w-16 mx-auto mt-4" />
                    <p class="mt-1 text-[11px] uppercase tracking-[0.3em] text-gold-400">{{ __('& Son Nigeria Limited') }}</p>

                    <div class="mt-5 flex items-center justify-center gap-3">
                        <span class="h-px w-10 bg-gold-500/60"></span>
                        <svg class="h-4 w-4 text-gold-400" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.5 6.5L21 11l-6.5 2.5L12 20l-2.5-6.5L3 11l6.5-2.5L12 2z" /></svg>
                        <span class="h-px w-10 bg-gold-500/60"></span>
                    </div>
                    <h1 class="mt-3 text-3xl sm:text-4xl font-bold tracking-wide text-gold-400" style="font-family: Georgia, 'Times New Roman', serif;">{{ __('Certificate of Training Completion') }}</h1>

                    <p class="mt-8 text-sm text-gray-300">{{ __('This is to certify that') }}</p>
                    <p class="mt-3 font-bold text-4xl sm:text-5xl text-gold-400" style="font-family: 'Dancing Script', cursive;">
                        {{ $certificate->student->name }}
                    </p>
                    <div class="mt-3 flex items-center justify-center gap-3">
                        <span class="h-px w-16 bg-gold-500/60"></span>
                        <span class="h-1.5 w-1.5 rounded-full bg-gold-500"></span>
                        <span class="h-px w-16 bg-gold-500/60"></span>
                    </div>

                    <p class="mt-6 text-sm text-gray-300 max-w-xl mx-auto">
                        {{ __('has successfully completed the approved training program and satisfied all the requirements in') }}
                    </p>
                    <p class="mt-1 text-xl font-bold text-gold-400 uppercase tracking-wide">{{ $certificate->course->name }}</p>
                    <p class="text-sm text-gray-300">
                        {{ __('and is hereby awarded this certificate.') }}
                    </p>

                    <div class="mt-10 grid grid-cols-2 sm:grid-cols-5 gap-y-5 gap-x-2 rounded-xl bg-black/30 ring-1 ring-gold-500/20 px-4 py-5">
                        <div class="flex flex-col items-center">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0" /></svg>
                            <p class="mt-1 text-[10px] uppercase tracking-widest text-gold-400">{{ __('Student ID') }}</p>
                            <p class="text-sm font-mono">{{ $certificate->student->student_id_number }}</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                            <p class="mt-1 text-[10px] uppercase tracking-widest text-gold-400">{{ __('Date of Completion') }}</p>
                            <p class="text-sm">{{ $certificate->issue_date->format('l, M j, Y') }}</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <p class="mt-1 text-[10px] uppercase tracking-widest text-gold-400">{{ __('Duration') }}</p>
                            <p class="text-sm">{{ $certificate->course->duration_weeks }} {{ __('WEEKS') }} ({{ $certificate->course->totalTrainingDays() }} {{ __('HOURS') }})</p>
                        </div>
                        <div class="flex flex-col items-center">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m3-6h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5" /></svg>
                            <p class="mt-1 text-[10px] uppercase tracking-widest text-gold-400">{{ __('Transmission') }}</p>
                            <p class="text-sm">{{ $transmissionLabel ?? '—' }}</p>
                        </div>
                        <div class="flex flex-col items-center col-span-2 sm:col-span-1">
                            <svg class="h-5 w-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 2.25 2.25L15 10.5m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg>
                            <p class="mt-1 text-[10px] uppercase tracking-widest text-gold-400">{{ __('Level') }}</p>
                            <p class="text-sm">{{ $levelLabel ?? '—' }}</p>
                        </div>
                    </div>

                    <p class="mt-8 text-sm text-gray-400 max-w-xl mx-auto italic">
                        {{ __('We commend your dedication to becoming a responsible, skilled and safety-conscious driver.') }}
                    </p>

                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 items-end gap-8">
                        <div class="text-center sm:text-left">
                            <p class="border-t border-gold-500/40 pt-2 text-sm">{{ $certificate->instructor?->name }}&nbsp;</p>
                            <p class="text-[10px] uppercase tracking-widest text-gold-400">{{ __('Chief Instructor') }}</p>
                        </div>
                        <div class="flex justify-center order-first sm:order-none">
                            <x-qr-code :data="$certificate->verificationUrl()" class="bg-white p-1.5 rounded-md [&_svg]:h-16 [&_svg]:w-16" />
                        </div>
                        <div class="text-center sm:text-right">
                            <p class="border-t border-gold-500/40 pt-2 text-sm">&nbsp;</p>
                            <p class="text-[10px] uppercase tracking-widest text-gold-400">{{ __('Managing Director') }}</p>
                        </div>
                    </div>

                    <p class="mt-8 italic text-gold-400 text-sm">{{ __('"When you say Classic, you say it all."') }}</p>

                    <div class="mt-6 pt-4 border-t border-gold-500/30 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-[10px] text-gray-400">
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                            {{ __('2 Trans Woji Elelenwo Road, YKC Junction, Woji, Port Harcourt') }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            {{ __('0806 887 8663 · 0809 476 0609') }}
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5 text-gold-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 21c-1.657 0-3-4.03-3-9s1.343-9 3-9 3 4.03 3 9-1.343 9-3 9ZM3.75 9h16.5M3.75 15h16.5" /></svg>
                            {{ __('https://classicdriving.com.ng') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-4 print:hidden">
                <x-secondary-button type="button" onclick="window.print()">{{ __('Print') }}</x-secondary-button>
                <a href="{{ route('certificates.edit', $certificate) }}">
                    <x-secondary-button type="button">{{ __('Edit') }}</x-secondary-button>
                </a>
                <form method="post" action="{{ route('certificates.whatsapp', $certificate) }}">
                    @csrf
                    <x-secondary-button type="submit">
                        <svg class="h-4 w-4 -ml-1 mr-1.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                        {{ __('Send WhatsApp') }}
                    </x-secondary-button>
                </form>
                <form method="post" action="{{ route('certificates.whatsapp-link', $certificate) }}">
                    @csrf
                    <x-secondary-button type="submit" title="{{ __('Opens WhatsApp with the message ready - you press Send. No Twilio needed.') }}">
                        <svg class="h-4 w-4 -ml-1 mr-1.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                        {{ __('Open in WhatsApp') }}
                    </x-secondary-button>
                </form>
                <form method="post" action="{{ route('certificates.feedback-survey', $certificate) }}">
                    @csrf
                    <x-secondary-button type="submit" title="{{ __('Opens WhatsApp with a link to a quick feedback survey - you press Send.') }}">
                        <svg class="h-4 w-4 -ml-1 mr-1.5 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 21.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                        {{ __('Send Survey') }}
                    </x-secondary-button>
                </form>
                <a href="{{ route('certificates.index') }}" class="text-sm text-gray-600 hover:underline">{{ __('Back to list') }}</a>
            </div>

            @if ($certificate->feedback?->isSubmitted())
                <div class="mt-6 print:hidden rounded-lg border border-gray-200 bg-white p-4">
                    <p class="text-sm font-medium text-gray-700">{{ __('Student feedback') }}</p>
                    <p class="mt-1 text-amber-500" aria-hidden="true">{{ str_repeat('★', $certificate->feedback->rating).str_repeat('☆', 5 - $certificate->feedback->rating) }}</p>
                    <p class="sr-only">{{ __(':rating out of 5 stars', ['rating' => $certificate->feedback->rating]) }}</p>
                    @if ($certificate->feedback->comment)
                        <p class="mt-2 text-sm text-gray-600">&ldquo;{{ $certificate->feedback->comment }}&rdquo;</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
