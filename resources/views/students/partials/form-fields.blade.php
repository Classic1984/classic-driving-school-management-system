@php
    $student = $student ?? null;
    $fieldsLocked = $student && ! auth()->user()->isDirector();

    $personIconPath = 'M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 22.5c-2.676 0-5.216-.584-7.499-1.632Z';
    $envelopeIconPath = 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75';
    $infoCircleIconPath = 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z';
    $shieldCheckIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
    $documentIconPath = 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z';
    $calendarIconPath = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5';
    $phoneIconPath = 'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z';
    $userCircleIconPath = 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z';
    $usersIconPath = 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z';
    $mapPinIconPath = 'M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z';
    $buildingIconPath = 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21';
    $briefcaseIconPath = 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0';
    $academicCapIconPath = 'M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5';
    $carIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5V12.75a4.504 4.504 0 0 0-4.5-4.5H3.375A1.125 1.125 0 0 0 2.25 9.375v4.5';
    $idCardIconPath = 'M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6.75-10.5a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-4.5 4.5a4.5 4.5 0 0 1 4.5 0';
    $megaphoneIconPath = 'M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535';
    $beakerIconPath = 'M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5.5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.693L5.5 14.5m14.3.8 1.228 3.06a1.125 1.125 0 0 1-1.091 1.384H4.063a1.125 1.125 0 0 1-1.091-1.384L5.5 14.5';
    $arrowsUpDownIconPath = 'M3 7.5 7.5 3m0 0L12 7.5M7.5 3v13.5m13.5 0L16.5 21m0 0L12 16.5m4.5 4.5V7.5';

    $sectionHeading = function (string $iconPath, string $label) {
        return '<div class="flex items-center gap-3 mb-4">'
            .'<span class="inline-flex items-center gap-2 rounded-full bg-navy px-4 py-2 text-xs font-bold uppercase tracking-widest text-white whitespace-nowrap">'
            .'<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="'.$iconPath.'" /></svg>'
            .e(__($label))
            .'</span>'
            .'<span class="h-0.5 flex-1 bg-gold-500"></span>'
            .'</div>';
    };

    $fieldLabel = function (string $iconPath, string $label, ?string $for = null, bool $required = false) {
        $tag = $for ? 'label for="'.e($for).'"' : 'span';
        $closeTag = $for ? 'label' : 'span';

        return '<'.$tag.' class="mb-1.5 flex items-center gap-1.5 text-sm font-bold text-gray-700">'
            .'<svg class="h-4 w-4 text-gold-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="'.$iconPath.'" /></svg>'
            .'<span>'.e(__($label)).($required ? ' <span class="text-red-500">*</span>' : '').'</span>'
            .'</'.$closeTag.'>';
    };

    $pillFieldClass = '!rounded-full !border-gray-300 !bg-gray-50 !px-4';
@endphp

@if ($fieldsLocked)
    @php($sexLabels = ['male' => 'Male', 'female' => 'Female'])
    @php($occupationLabels = ['student' => 'Student', 'business' => 'Business', 'other' => 'Others'])
    @php($courseTypeLabels = ['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Both'])
    @php($vehicleClassLabels = ['light' => 'Light', 'heavy' => 'Heavy'])
    @php($referralSourceLabels = ['flyer' => 'Flyer', 'referral' => 'Referral', 'facebook' => 'Facebook', 'other' => 'Others'])
    @php($statusLabels = ['active' => 'Active', 'completed' => 'Completed', 'withdrawn' => 'Withdrawn'])
    @php($yesNo = fn ($value) => $value === null ? '—' : ($value ? __('Yes') : __('No')))

    <div class="rounded-xl bg-gold-50 ring-1 ring-gold-200 p-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-500/20 text-gold-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
            </span>
            <div>
                <p class="text-sm font-bold text-gold-800">{{ __('Director-controlled information') }}</p>
                <p class="text-sm text-gold-700 mt-0.5">{{ __('Only a Director can edit an already registered student. Submit a request below and a Director will review it.') }}</p>
            </div>
        </div>
        <a href="{{ route('student-correction-requests.create', $student) }}" class="shrink-0 inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2 text-sm font-bold text-navy transition">{{ __('Request a Correction') }}</a>
    </div>

    {{-- These fields are all required by the validator, so a hidden input
    carries the unchanged value forward - the server strips it from the
    update regardless, but omitting it here would fail validation before
    the request even reaches that check. --}}
    <input type="hidden" name="name" value="{{ $student->name }}">
    <input type="hidden" name="phone" value="{{ $student->phone }}">
    <input type="hidden" name="date_of_birth" value="{{ optional($student->date_of_birth)->format('Y-m-d') }}">
    <input type="hidden" name="email" value="{{ $student->email }}">
    <input type="hidden" name="enrollment_date" value="{{ optional($student->enrollment_date)->format('Y-m-d') }}">
    <input type="hidden" name="status" value="{{ $student->status }}">
@endif

<div>
    {!! $sectionHeading($personIconPath, 'Personal Information') !!}

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if ($fieldsLocked)
            <div>
                {!! $fieldLabel($personIconPath, 'Name') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                {!! $fieldLabel($phoneIconPath, 'Phone') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->phone }}</p>
            </div>
            <div>
                {!! $fieldLabel($calendarIconPath, 'Date of Birth') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ optional($student->date_of_birth)->format('l, M j, Y') ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($userCircleIconPath, 'Sex') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $sexLabels[$student->sex] ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($usersIconPath, "Mother's Maiden Name") !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->mother_maiden_name ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($beakerIconPath, 'Blood Group') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->blood_group ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($arrowsUpDownIconPath, 'Height (cm)') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->height ?? '—' }}</p>
            </div>
        @else
            <div>
                {!! $fieldLabel($personIconPath, 'Full Name', 'name', true) !!}
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('name', $student?->name ?? request('name'))" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                {!! $fieldLabel($phoneIconPath, 'Phone Number', 'phone', true) !!}
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('phone', $student?->phone ?? request('phone'))" required />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                {!! $fieldLabel($calendarIconPath, 'Date of Birth', 'date_of_birth', true) !!}
                <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('date_of_birth', optional($student?->date_of_birth)->format('Y-m-d'))" required />
                <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
            </div>

            <div>
                {!! $fieldLabel($userCircleIconPath, 'Sex', 'sex', true) !!}
                <x-select id="sex" name="sex" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select sex') }}</option>
                    @foreach (['male' => 'Male', 'female' => 'Female'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('sex', $student?->sex) === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('sex')" />
            </div>

            <div>
                {!! $fieldLabel($usersIconPath, "Mother's Maiden Name", 'mother_maiden_name') !!}
                <x-text-input id="mother_maiden_name" name="mother_maiden_name" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('mother_maiden_name', $student?->mother_maiden_name)" />
                <x-input-error class="mt-2" :messages="$errors->get('mother_maiden_name')" />
            </div>

            <div>
                {!! $fieldLabel($beakerIconPath, 'Blood Group', 'blood_group') !!}
                <x-select id="blood_group" name="blood_group" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select blood group') }}</option>
                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $value)
                        <option value="{{ $value }}" @selected(old('blood_group', $student?->blood_group) === $value)>{{ $value }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('blood_group')" />
            </div>

            <div>
                {!! $fieldLabel($arrowsUpDownIconPath, 'Height (cm)', 'height') !!}
                <x-text-input id="height" name="height" type="number" step="0.1" min="30" max="300" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('height', $student?->height)" placeholder="{{ __('Enter height in centimetres') }}" />
                <x-input-error class="mt-2" :messages="$errors->get('height')" />
            </div>

        @endif
    </div>
</div>

<div>
    {!! $sectionHeading($envelopeIconPath, 'Contact Information') !!}

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if ($fieldsLocked)
            <div>
                {!! $fieldLabel($envelopeIconPath, 'Email') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                {!! $fieldLabel($mapPinIconPath, 'Address') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->address ?? '—' }}</p>
            </div>
        @else
            <div>
                {!! $fieldLabel($envelopeIconPath, 'Email Address', 'email') !!}
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('email', $student?->email)" required />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                {!! $fieldLabel($mapPinIconPath, 'Residential Address', 'address') !!}
                <x-text-input id="address" name="address" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('address', $student?->address)" />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
        @endif
    </div>
</div>

<div>
    {!! $sectionHeading($infoCircleIconPath, 'Additional Information') !!}

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if ($fieldsLocked)
            <div>
                {!! $fieldLabel($mapPinIconPath, 'State of Origin') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->state_of_origin ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($buildingIconPath, 'Local Govt. Area') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->local_government_area ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($briefcaseIconPath, 'Occupation') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $occupationLabels[$student->occupation] ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($academicCapIconPath, 'Course Type') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $courseTypeLabels[$student->course_type] ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($carIconPath, 'Class of Vehicle You Wish to Operate After Training') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $vehicleClassLabels[$student->vehicle_class] ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($idCardIconPath, 'License Number') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->license_number ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($infoCircleIconPath, 'Do You Have Any Previous Knowledge of Driving?') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $yesNo($student->has_driving_experience) }}</p>
            </div>
            <div>
                {!! $fieldLabel($shieldCheckIconPath, 'Do You Wear Glasses to Drive?') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $yesNo($student->wears_glasses) }}</p>
            </div>
            <div>
                {!! $fieldLabel($megaphoneIconPath, 'How Did You Know About Us?') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $referralSourceLabels[$student->referral_source] ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($infoCircleIconPath, 'If Others, Please Specify') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->referral_source_other ?? '—' }}</p>
            </div>
        @else
            @php($statesAndLgas = config('nigeria.states'))
            <div>
                {!! $fieldLabel($mapPinIconPath, 'State of Origin', 'state_of_origin', true) !!}
                <x-select id="state_of_origin" name="state_of_origin" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select state') }}</option>
                    @foreach (array_keys($statesAndLgas) as $state)
                        <option value="{{ $state }}" @selected(old('state_of_origin', $student?->state_of_origin) === $state)>{{ $state }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('state_of_origin')" />
            </div>

            <div>
                {!! $fieldLabel($buildingIconPath, 'Local Government Area', 'local_government_area', true) !!}
                <x-select id="local_government_area" name="local_government_area" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select a state first') }}</option>
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('local_government_area')" />
            </div>

            <script>
                (function () {
                    var statesAndLgas = @json($statesAndLgas);
                    var selectedLga = @json(old('local_government_area', $student?->local_government_area));
                    var stateSelect = document.getElementById('state_of_origin');
                    var lgaSelect = document.getElementById('local_government_area');

                    function populateLgas(stateName, preselect) {
                        var lgas = statesAndLgas[stateName] || [];
                        lgaSelect.innerHTML = '';

                        var placeholder = document.createElement('option');
                        placeholder.value = '';
                        placeholder.textContent = lgas.length ? 'Select' : 'Select a state first';
                        lgaSelect.appendChild(placeholder);

                        lgas.forEach(function (lga) {
                            var option = document.createElement('option');
                            option.value = lga;
                            option.textContent = lga;
                            if (lga === preselect) {
                                option.selected = true;
                            }
                            lgaSelect.appendChild(option);
                        });
                    }

                    if (stateSelect.value) {
                        populateLgas(stateSelect.value, selectedLga);
                    }

                    stateSelect.addEventListener('change', function () {
                        populateLgas(stateSelect.value, null);
                    });
                })();
            </script>

            <div>
                {!! $fieldLabel($briefcaseIconPath, 'Occupation', 'occupation') !!}
                <x-select id="occupation" name="occupation" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select occupation') }}</option>
                    @foreach (['student' => 'Student', 'business' => 'Business', 'other' => 'Others'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('occupation', $student?->occupation) === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('occupation')" />
            </div>

            <div @if (! $student) x-show="registrationType === 'course'" @endif>
                {!! $fieldLabel($academicCapIconPath, 'Course / Programme Type', 'course_type', true) !!}
                <x-select id="course_type" name="course_type" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select course type') }}</option>
                    @foreach (['manual' => 'Manual', 'automatic' => 'Automatic', 'both' => 'Both'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('course_type', $student?->course_type) === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('course_type')" />
            </div>

            <div @if (! $student) x-show="registrationType === 'course'" @endif>
                {!! $fieldLabel($carIconPath, 'Class of Vehicle You Wish to Operate After Training', 'vehicle_class') !!}
                <x-select id="vehicle_class" name="vehicle_class" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select vehicle class') }}</option>
                    @foreach (['light' => 'Light', 'heavy' => 'Heavy'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('vehicle_class', $student?->vehicle_class) === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('vehicle_class')" />
            </div>

            <div>
                {!! $fieldLabel($idCardIconPath, "Driver's License Number (if any)", 'license_number') !!}
                <x-text-input id="license_number" name="license_number" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('license_number', $student?->license_number ?? request('license_number'))" />
                <x-input-error class="mt-2" :messages="$errors->get('license_number')" />
            </div>

            @php($hasDrivingExperience = old('has_driving_experience', $student?->has_driving_experience))
            <div>
                {!! $fieldLabel($infoCircleIconPath, 'Do You Have Any Previous Knowledge of Driving?', 'has_driving_experience') !!}
                <x-select id="has_driving_experience" name="has_driving_experience" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select') }}</option>
                    <option value="1" @selected($hasDrivingExperience !== null && $hasDrivingExperience !== '' && filter_var($hasDrivingExperience, FILTER_VALIDATE_BOOLEAN))>{{ __('Yes') }}</option>
                    <option value="0" @selected($hasDrivingExperience !== null && $hasDrivingExperience !== '' && ! filter_var($hasDrivingExperience, FILTER_VALIDATE_BOOLEAN))>{{ __('No') }}</option>
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('has_driving_experience')" />
            </div>

            @php($wearsGlasses = old('wears_glasses', $student?->wears_glasses))
            <div>
                {!! $fieldLabel($shieldCheckIconPath, 'Do You Wear Glasses to Drive?', 'wears_glasses') !!}
                <x-select id="wears_glasses" name="wears_glasses" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select') }}</option>
                    <option value="1" @selected($wearsGlasses !== null && $wearsGlasses !== '' && filter_var($wearsGlasses, FILTER_VALIDATE_BOOLEAN))>{{ __('Yes') }}</option>
                    <option value="0" @selected($wearsGlasses !== null && $wearsGlasses !== '' && ! filter_var($wearsGlasses, FILTER_VALIDATE_BOOLEAN))>{{ __('No') }}</option>
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('wears_glasses')" />
            </div>

            <div>
                {!! $fieldLabel($megaphoneIconPath, 'How Did You Know About Us?', 'referral_source') !!}
                <x-select id="referral_source" name="referral_source" class="mt-1 block w-full {{ $pillFieldClass }}">
                    <option value="">{{ __('Select') }}</option>
                    @foreach (['flyer' => 'Flyer', 'referral' => 'Referral', 'facebook' => 'Facebook', 'other' => 'Others'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('referral_source', $student?->referral_source) === $value)>{{ __($label) }}</option>
                    @endforeach
                </x-select>
                <x-input-error class="mt-2" :messages="$errors->get('referral_source')" />
            </div>

            <div>
                {!! $fieldLabel($infoCircleIconPath, 'If Others, Please Specify', 'referral_source_other') !!}
                <x-text-input id="referral_source_other" name="referral_source_other" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('referral_source_other', $student?->referral_source_other)" />
                <x-input-error class="mt-2" :messages="$errors->get('referral_source_other')" />
            </div>
        @endif
    </div>
</div>

@if (! $student)
    @php($registrationType = (! old('course_id') && ! empty(old('service_ids'))) ? 'service' : 'course')
    <div>
        {!! $fieldLabel($shieldCheckIconPath, 'Registration Type') !!}
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label
                class="relative flex items-start gap-3 rounded-xl border p-4 cursor-pointer transition"
                :class="registrationType === 'course' ? 'border-gold-500 bg-gold-50 ring-1 ring-gold-500' : 'border-line hover:bg-paper'"
            >
                <input type="radio" name="registration_type" value="course" @checked($registrationType === 'course') @change="setRegistrationType('course')" class="mt-0.5 border-gray-300 text-gold-600 shadow-sm focus:ring-gold-500">
                <span class="text-sm text-gray-700">{{ __('Enroll in a Course') }}</span>
            </label>
            <label
                class="relative flex items-start gap-3 rounded-xl border p-4 cursor-pointer transition"
                :class="registrationType === 'service' ? 'border-gold-500 bg-gold-50 ring-1 ring-gold-500' : 'border-line hover:bg-paper'"
            >
                <input type="radio" name="registration_type" value="service" @checked($registrationType === 'service') @change="setRegistrationType('service')" class="mt-0.5 border-gray-300 text-gold-600 shadow-sm focus:ring-gold-500">
                <span class="text-sm text-gray-700">{{ __("Register for a Service Only (Learner's Permit, Driver's Licence, Certificate) - no course") }}</span>
            </label>
        </div>
    </div>
@endif

<fieldset class="rounded-xl ring-1 ring-line bg-paper/40 p-4">
    <legend class="inline-flex items-center gap-2 rounded-full bg-navy px-4 py-2 text-xs font-bold uppercase tracking-widest text-white">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $shieldCheckIconPath }}" /></svg>
        {{ __('Next of Kin') }}
    </legend>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
        @if ($fieldsLocked)
            <div>
                {!! $fieldLabel($personIconPath, 'Name') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->next_of_kin_name ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($mapPinIconPath, 'Address') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->next_of_kin_address ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($phoneIconPath, 'Phone No.') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->next_of_kin_phone ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($envelopeIconPath, 'Email') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $student->next_of_kin_email ?? '—' }}</p>
            </div>
        @else
            <div>
                {!! $fieldLabel($personIconPath, 'Name', 'next_of_kin_name') !!}
                <x-text-input id="next_of_kin_name" name="next_of_kin_name" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('next_of_kin_name', $student?->next_of_kin_name)" />
                <x-input-error class="mt-2" :messages="$errors->get('next_of_kin_name')" />
            </div>

            <div>
                {!! $fieldLabel($mapPinIconPath, 'Address', 'next_of_kin_address') !!}
                <x-text-input id="next_of_kin_address" name="next_of_kin_address" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('next_of_kin_address', $student?->next_of_kin_address)" />
                <x-input-error class="mt-2" :messages="$errors->get('next_of_kin_address')" />
            </div>

            <div>
                {!! $fieldLabel($phoneIconPath, 'Phone No.', 'next_of_kin_phone') !!}
                <x-text-input id="next_of_kin_phone" name="next_of_kin_phone" type="text" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('next_of_kin_phone', $student?->next_of_kin_phone)" />
                <x-input-error class="mt-2" :messages="$errors->get('next_of_kin_phone')" />
            </div>

            <div>
                {!! $fieldLabel($envelopeIconPath, 'Email', 'next_of_kin_email') !!}
                <x-text-input id="next_of_kin_email" name="next_of_kin_email" type="email" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('next_of_kin_email', $student?->next_of_kin_email)" />
                <x-input-error class="mt-2" :messages="$errors->get('next_of_kin_email')" />
            </div>
        @endif
    </div>
</fieldset>

<div>
    {!! $sectionHeading($documentIconPath, 'Documents') !!}

    <div class="space-y-6">
        <div
            x-data="{
                webcamOpen: false,
                stream: null,
                previewUrl: null,
                error: '',
                async openWebcam() {
                    this.error = '';

                    if (! navigator.mediaDevices?.getUserMedia) {
                        this.error = '{{ __('Webcam capture is not supported in this browser.') }}';
                        return;
                    }

                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                        this.webcamOpen = true;
                        this.$nextTick(() => { this.$refs.video.srcObject = this.stream; });
                    } catch (e) {
                        this.error = '{{ __('Could not access the camera - check your browser permissions.') }}';
                    }
                },
                closeWebcam() {
                    this.stream?.getTracks().forEach(track => track.stop());
                    this.stream = null;
                    this.webcamOpen = false;
                },
                capture() {
                    const video = this.$refs.video;
                    const canvas = document.createElement('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    canvas.getContext('2d').drawImage(video, 0, 0);

                    canvas.toBlob((blob) => {
                        if (! blob) return;

                        const file = new File([blob], 'webcam-photo.jpg', { type: 'image/jpeg' });
                        const transfer = new DataTransfer();
                        transfer.items.add(file);
                        this.$refs.photoInput.files = transfer.files;

                        if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                        this.previewUrl = URL.createObjectURL(blob);

                        this.closeWebcam();
                    }, 'image/jpeg', 0.9);
                },
            }"
            @beforeunload.window="closeWebcam()"
            class="rounded-xl border-2 border-dashed border-line bg-paper/40 p-4"
        >
            {!! $fieldLabel($documentIconPath, '3 Colour Passport Size Photograph', 'photo') !!}
            @if ($student?->photo_path)
                <img src="{{ Storage::disk('public')->url($student->photo_path) }}" alt="{{ __('Current photo') }}" class="mt-2 mb-2 h-24 w-24 object-cover rounded-lg ring-1 ring-line">
            @endif
            <template x-if="previewUrl">
                <img :src="previewUrl" alt="{{ __('Captured photo preview') }}" class="mt-2 mb-2 h-24 w-24 object-cover rounded-lg ring-2 ring-gold-400">
            </template>

            <div class="mt-1 flex items-center gap-3">
                <input id="photo" name="photo" x-ref="photoInput" type="file" accept="image/*" class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gold-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gold-800 hover:file:bg-gold-100">
                <button type="button" @click="openWebcam" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 ring-1 ring-line rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-paper transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" /></svg>
                    {{ __('Use Webcam') }}
                </button>
            </div>

            <p x-show="error" x-text="error" class="mt-1 text-sm text-red-600"></p>
            <x-input-error class="mt-2" :messages="$errors->get('photo')" />

            <div x-show="webcamOpen" class="mt-3 rounded-lg ring-1 ring-line bg-white p-3">
                <video x-ref="video" autoplay playsinline class="w-full max-w-xs rounded-lg bg-navy"></video>
                <div class="mt-2 flex gap-2">
                    <button type="button" @click="capture" class="rounded-lg bg-gold-500 px-3 py-1.5 text-sm font-bold text-navy hover:bg-gold-400">{{ __('Capture') }}</button>
                    <button type="button" @click="closeWebcam" class="rounded-lg ring-1 ring-line px-3 py-1.5 text-sm font-medium text-gray-700 bg-white hover:bg-paper">{{ __('Cancel') }}</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="rounded-xl border-2 border-dashed border-line bg-paper/40 p-4">
                {!! $fieldLabel($idCardIconPath, 'Identification Document', 'id_document') !!}
                @if ($student?->id_document_path)
                    <p class="mt-1 mb-2 text-sm"><a href="{{ Storage::disk('public')->url($student->id_document_path) }}" target="_blank" class="text-gold-600 hover:underline">{{ __('View current document') }}</a></p>
                @endif
                <input id="id_document" name="id_document" type="file" accept="image/*,.pdf" class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gold-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gold-800 hover:file:bg-gold-100">
                <x-input-error class="mt-2" :messages="$errors->get('id_document')" />
            </div>

            <div class="rounded-xl border-2 border-dashed border-line bg-paper/40 p-4">
                {!! $fieldLabel($idCardIconPath, 'Licence Document', 'license_document') !!}
                @if ($student?->license_document_path)
                    <p class="mt-1 mb-2 text-sm"><a href="{{ Storage::disk('public')->url($student->license_document_path) }}" target="_blank" class="text-gold-600 hover:underline">{{ __('View current document') }}</a></p>
                @endif
                <input id="license_document" name="license_document" type="file" accept="image/*,.pdf" class="mt-1 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-gold-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-gold-800 hover:file:bg-gold-100">
                <x-input-error class="mt-2" :messages="$errors->get('license_document')" />
            </div>
        </div>
    </div>
</div>

@if (! $student)
    @include('students.partials.enrollment-fields', ['courses' => $courses, 'additionalOffers' => $additionalOffers ?? collect()])
@endif

<div>
    {!! $sectionHeading($calendarIconPath, 'Enrollment') !!}

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @if ($fieldsLocked)
            <div>
                {!! $fieldLabel($calendarIconPath, 'Enrollment Date') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ optional($student->enrollment_date)->format('l, M j, Y') ?? '—' }}</p>
            </div>
            <div>
                {!! $fieldLabel($shieldCheckIconPath, 'Status') !!}
                <p class="mt-1 text-sm font-bold text-gray-900">{{ $statusLabels[$student->status] ?? $student->status }}</p>
            </div>
        @else
            <div>
                {!! $fieldLabel($calendarIconPath, 'Enrollment Date', 'enrollment_date', true) !!}
                @if ($student)
                    <x-text-input id="enrollment_date" name="enrollment_date" type="date" class="mt-1 block w-full {{ $pillFieldClass }}" :value="old('enrollment_date', optional($student->enrollment_date)->format('Y-m-d'))" :max="now()->format('Y-m-d')" required />
                @else
                    <x-text-input id="enrollment_date" type="text" class="mt-1 block w-full {{ $pillFieldClass }} !bg-paper" :value="now()->format('l, M j, Y')" disabled />
                    <input type="hidden" name="enrollment_date" value="{{ now()->toDateString() }}">
                    <p class="mt-1 text-xs text-gray-500">{{ __('Registration always enrolls as of today.') }}</p>
                @endif
                <x-input-error class="mt-2" :messages="$errors->get('enrollment_date')" />
            </div>

            @if ($student)
                <div>
                    {!! $fieldLabel($shieldCheckIconPath, 'Status', 'status', true) !!}
                    <x-select id="status" name="status" class="mt-1 block w-full {{ $pillFieldClass }}" required>
                        @foreach (['active' => 'Active', 'completed' => 'Completed', 'withdrawn' => 'Withdrawn'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $student->status) === $value)>{{ __($label) }}</option>
                        @endforeach
                    </x-select>
                    <p class="mt-1 text-xs text-gray-500">{{ __('Active/Completed are normally set automatically as training progresses. Use Withdrawn to record that a student has left the program.') }}</p>
                    <x-input-error class="mt-2" :messages="$errors->get('status')" />
                </div>
            @endif
        @endif
    </div>
</div>
