<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Register Student') }}
        </h2>
    </x-slot>

    @php
        $personIconPath = 'M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z';
        $goldWave = '<svg class="h-3 w-full shrink-0 text-gold-500" viewBox="0 0 400 16" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 8c50 9 150-9 200 0s150 9 200 0" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke" /></svg>';
    @endphp

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl overflow-hidden">
                <div class="bg-navy px-4 py-6 sm:px-8">
                    <div class="flex items-center gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-500 text-navy-900">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $personIconPath }}" /></svg>
                        </span>
                        <div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white">{{ __('Register') }} <span class="text-gold-400">{{ __('Student') }}</span></h3>
                            <p class="text-sm text-navy-200">{{ __('Add a new student to the school') }}</p>
                        </div>
                    </div>
                </div>
                {!! $goldWave !!}

                <form method="post" action="{{ route('students.store') }}" class="p-4 sm:p-8 space-y-6" enctype="multipart/form-data" x-data="{
                    registrationType: '{{ (! old('course_id') && ! empty(old('service_ids'))) ? 'service' : 'course' }}',
                    setRegistrationType(type) {
                        this.registrationType = type;
                        // Switching to Service Only doesn't erase a course
                        // already picked before the switch - clear it so
                        // the server sees a clean service-only submission
                        // rather than treating it as a course enrollment.
                        if (type === 'service') {
                            const courseSelect = document.getElementById('course_id');
                            if (courseSelect) {
                                courseSelect.value = '';
                                courseSelect.dispatchEvent(new Event('change'));
                            }
                        }
                    },
                }">
                    @csrf

                    @include('students.partials.form-fields')

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 rounded-full px-5 py-2.5 ring-1 ring-line bg-white text-sm font-semibold text-gray-700 hover:bg-paper transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                            {{ __('Cancel') }}
                        </a>
                        <x-primary-button id="registration-submit-button" data-default-label="{{ __('Register Student') }}" class="!rounded-full !px-6">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4Z M17 21v-8H7v8 M7 3v5h8" /></svg>
                            <span data-submit-label>{{ __('Register Student') }}</span>
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
