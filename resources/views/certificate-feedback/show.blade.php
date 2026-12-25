<x-guest-layout>
    <style>
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #f59e0b;
        }
    </style>

    <div class="text-center">
        <x-application-logo class="h-16 w-16 mx-auto" />
        <p class="mt-1 text-xs uppercase tracking-widest text-gold-600">{{ __('Classic Driving School & Son Nigeria Limited') }}</p>
    </div>

    @if ($result === 'form')
        <div class="mt-6 text-center">
            <p class="text-lg font-bold text-gray-900">{{ __('How was your training?') }}</p>
            <p class="text-sm text-gray-500">{{ __('Hi :name, we\'d love your quick feedback on :course.', ['name' => $feedback->certificate->student->name, 'course' => $feedback->certificate->course->name]) }}</p>
        </div>

        <form method="post" action="{{ route('public-certificate-feedback.store', $feedback->token) }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 mb-2 text-center">{{ __('Your rating') }}</label>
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

            <button type="submit" class="w-full rounded-md bg-gold-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gold-700">
                {{ __('Submit Feedback') }}
            </button>
        </form>
    @elseif ($result === 'submitted')
        <div class="mt-6 rounded-lg border-2 border-green-500 bg-green-50 p-4 text-center">
            <p class="text-lg font-bold text-green-700">{{ __('Thank You!') }}</p>
            <p class="text-sm text-green-600">{{ __('Your feedback has been recorded. We appreciate you training with us.') }}</p>
        </div>
    @else
        <div class="mt-6 rounded-lg border-2 border-red-500 bg-red-50 p-4 text-center">
            <p class="text-lg font-bold text-red-700">❌ {{ __('Invalid Link') }}</p>
            <p class="text-sm text-red-600">{{ __('This feedback link was not recognized. Please see the front desk.') }}</p>
        </div>
    @endif

    <p class="mt-8 text-center text-xs text-gray-400">
        {{ __('Classic Driving School & Son Nigeria Limited - Training Feedback') }}
    </p>
</x-guest-layout>
