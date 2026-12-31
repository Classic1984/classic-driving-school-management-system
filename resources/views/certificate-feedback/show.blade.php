<x-guest-layout>
    <style>
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #d4af37;
        }
    </style>

    @if ($result === 'form')
        <div class="text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gold-50">
                <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 21.07a.562.562 0 0 1-.84-.61l1.285-5.385a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
            </span>
            <p class="mt-3 text-lg font-extrabold text-gray-900">{{ __('How was your training?') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ __('Hi :name, we\'d love your quick feedback on :course.', ['name' => $feedback->certificate->student->name, 'course' => $feedback->certificate->course->name]) }}</p>
        </div>

        <form method="post" action="{{ route('public-certificate-feedback.store', $feedback->token) }}" class="mt-6 space-y-5">
            @csrf

            <div class="rounded-xl ring-1 ring-gray-200 bg-gray-50 p-4">
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-3 text-center">{{ __('Your rating') }}</label>
                <div class="star-rating flex flex-row-reverse items-center justify-center gap-1">
                    @for ($star = 5; $star >= 1; $star--)
                        <input type="radio" id="star-{{ $star }}" name="rating" value="{{ $star }}" class="sr-only" @checked(old('rating') == $star) required>
                        <label for="star-{{ $star }}" class="cursor-pointer text-4xl text-gray-300 transition-colors">&#9733;</label>
                    @endfor
                </div>
                @error('rating')
                    <p class="mt-2 text-sm text-red-600 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="comment" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-1">{{ __('Comments (optional)') }}</label>
                <textarea id="comment" name="comment" rows="3" maxlength="2000" class="block w-full rounded-md border-0 bg-white ring-1 ring-gray-300 focus:ring-gold-500 text-sm">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-3 text-sm font-bold text-navy transition">
                {{ __('Submit Feedback') }}
            </button>
        </form>
    @elseif ($result === 'submitted')
        <div class="text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50">
                <svg class="h-7 w-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
            </span>
            <p class="mt-3 text-lg font-extrabold text-gray-900">{{ __('Thank You!') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ __('Your feedback has been recorded. We appreciate you training with us.') }}</p>
        </div>
    @else
        <div class="text-center">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50">
                <svg class="h-7 w-7 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </span>
            <p class="mt-3 text-lg font-extrabold text-gray-900">{{ __('Invalid Link') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ __('This feedback link was not recognized. Please see the front desk.') }}</p>
        </div>
    @endif

    <p class="mt-8 text-center text-xs text-gray-400">
        {{ __('Classic Driving School & Son Nigeria Limited - Training Feedback') }}
    </p>
</x-guest-layout>
