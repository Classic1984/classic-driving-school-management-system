<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vehicles') }}
        </h2>
    </x-slot>

    @php
        $vehicleIconPath = 'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 0h-12';
        $checkCircleIconPath = 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z';
        $xCircleIconPath = 'M9.75 9.75l4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z';
        $printerIconPath = 'M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.055 48.055 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z';
        $downloadIconPath = 'M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50">
                        <svg class="h-7 w-7 text-gold-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                    </span>
                    <div>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Vehicles') }}</h3>
                        <p class="text-sm text-gray-500">{{ __('Manage every vehicle in the training fleet.') }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $printerIconPath }}" /></svg>
                        {{ __('Print') }}
                    </button>
                    <a href="{{ route('vehicles.export') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $downloadIconPath }}" /></svg>
                        {{ __('Export') }}
                    </a>
                    @if (auth()->user()->canManageCourses())
                        <a href="{{ route('vehicles.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gold-500 hover:bg-gold-600 px-4 py-2.5 text-sm font-bold text-navy transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                            {{ __('Add Vehicle') }}
                        </a>
                    @endif
                </div>
            </div>

            @if (session('status') === 'vehicle-created')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Vehicle registered successfully.') }}</p>
            @elseif (session('status') === 'vehicle-updated')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Vehicle updated successfully.') }}</p>
            @elseif (session('status') === 'vehicle-deleted')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Vehicle removed successfully.') }}</p>
            @endif

            @php
                $vehicleStatCards = [
                    ['label' => 'Total Vehicles', 'value' => $totalVehicles, 'icon' => 'bg-navy text-gold-400', 'path' => $vehicleIconPath],
                    ['label' => 'Active', 'value' => $activeVehicles, 'icon' => 'bg-green-100 text-green-600', 'path' => $checkCircleIconPath],
                    ['label' => 'Inactive', 'value' => $inactiveVehicles, 'icon' => 'bg-red-100 text-red-600', 'path' => $xCircleIconPath],
                ];
            @endphp

            <div class="grid grid-cols-3 gap-3 sm:gap-4 mb-6">
                @foreach ($vehicleStatCards as $card)
                    <div class="flex items-center gap-3 bg-white ring-1 ring-gray-200 rounded-xl p-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $card['icon'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['path'] }}" /></svg>
                        </span>
                        <div>
                            <p class="text-xl font-extrabold text-gray-900 leading-none">{{ $card['value'] }}</p>
                            <p class="mt-1 text-xs text-gray-500 whitespace-nowrap">{{ __($card['label']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-6 py-4">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 text-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                        <h3 class="text-base font-bold text-navy">{{ __('Vehicle Records') }}</h3>
                    </div>

                    <form method="GET" action="{{ route('vehicles.index') }}" class="flex items-center gap-2">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <input type="text" name="search" value="{{ $search }}" placeholder="{{ __('Search vehicle (name or plate number)...') }}" class="w-48 sm:w-72 rounded-lg border-0 pl-9 pr-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:ring-navy">
                        </div>
                        <button type="submit" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-navy text-gold-400 hover:bg-navy-600 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        </button>
                    </form>
                </div>

                <div class="p-6">

                <div class="sm:hidden space-y-3">
                    @forelse ($vehicles as $vehicle)
                        <div class="rounded-xl ring-1 ring-gray-200 border-l-4 {{ $vehicle->status === 'active' ? 'border-green-500' : 'border-gray-300' }} p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold-100 text-gold-600">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                    </span>
                                    <span class="font-semibold text-gray-800 truncate">{{ $vehicle->name }}</span>
                                </div>
                                <x-badge :color="$vehicle->status === 'active' ? 'green' : 'gray'" class="capitalize shrink-0">{{ $vehicle->status }}</x-badge>
                            </div>
                            <p class="mt-2 text-sm font-mono text-gray-600">{{ $vehicle->plate_number }}</p>
                            <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="text-sm text-gold-600 hover:underline">{{ __('View') }}</a>
                                @if (auth()->user()->canManageCourses())
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="text-sm text-gold-600 hover:underline">{{ __('Edit') }}</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <form method="post" action="{{ route('vehicles.destroy', $vehicle) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this vehicle?') }}');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">{{ __('Delete') }}</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-500">{{ __('No vehicles registered yet.') }}</p>
                    @endforelse
                </div>

                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-navy rounded-xl text-left text-xs font-semibold uppercase tracking-wider text-gold-400">
                                <th class="px-3 py-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                        {{ __('Vehicle (Model)') }}
                                    </span>
                                </th>
                                <th class="px-3 py-3">{{ __('Plate Number') }}</th>
                                <th class="px-3 py-3">{{ __('Status') }}</th>
                                <th class="px-3 py-3">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($vehicles as $vehicle)
                                <tr class="border-l-4 {{ $vehicle->status === 'active' ? 'border-green-500' : 'border-gray-300' }}">
                                    <td class="px-3 py-3 text-sm align-top">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gold-100 text-gold-600">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $vehicleIconPath }}" /></svg>
                                            </span>
                                            <span class="font-semibold text-gray-800">{{ $vehicle->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top font-mono text-gray-600">{{ $vehicle->plate_number }}</td>
                                    <td class="px-3 py-3 text-sm align-top">
                                        <x-badge :color="$vehicle->status === 'active' ? 'green' : 'gray'" class="capitalize">{{ $vehicle->status }}</x-badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm align-top text-right">
                                        <div class="relative inline-block text-left" x-data="{ open: false }">
                                            <button type="button" @click="open = !open" class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gold-100 hover:text-gold-600 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c.621 0 1.125-.504 1.125-1.125S12.621 4.5 12 4.5s-1.125.504-1.125 1.125S11.379 6.75 12 6.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 10.5 12 10.5s-1.125.504-1.125 1.125S11.379 12.75 12 12.75Zm0 6c.621 0 1.125-.504 1.125-1.125S12.621 16.5 12 16.5s-1.125.504-1.125 1.125S11.379 18.75 12 18.75Z" /></svg>
                                            </button>
                                            <div x-show="open" @click.outside="open = false" x-cloak class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg ring-1 ring-gray-200 py-1 z-10">
                                                <a href="{{ route('vehicles.show', $vehicle) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('View') }}</a>
                                                @if (auth()->user()->canManageCourses())
                                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('Edit') }}</a>
                                                @endif
                                                @if (auth()->user()->isAdmin())
                                                    <form method="post" action="{{ route('vehicles.destroy', $vehicle) }}" onsubmit="return confirm('{{ __('Are you sure you want to remove this vehicle?') }}');">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('Delete') }}</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                        {{ __('No vehicles registered yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $vehicles->links() }}
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
