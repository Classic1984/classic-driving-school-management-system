<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\ActivityLog;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $vehicles = Vehicle::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'active')->count();
        $inactiveVehicles = Vehicle::where('status', 'inactive')->count();

        return view('vehicles.index', compact('vehicles', 'search', 'totalVehicles', 'activeVehicles', 'inactiveVehicles'));
    }

    /**
     * Download a CSV export of every registered vehicle.
     */
    public function export(): StreamedResponse
    {
        $vehicles = Vehicle::latest()->get();

        return response()->streamDownload(function () use ($vehicles) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Name', 'Plate Number', 'Status']);

            foreach ($vehicles as $vehicle) {
                fputcsv($handle, [$vehicle->name, $vehicle->plate_number, $vehicle->status]);
            }

            fclose($handle);
        }, 'vehicles.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehicleRequest $request): RedirectResponse
    {
        $vehicle = Vehicle::create($request->validated());

        ActivityLog::record("Added vehicle {$vehicle->name} ({$vehicle->plate_number})");

        return Redirect::route('vehicles.index')->with('status', 'vehicle-created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle): View
    {
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        ActivityLog::record("Updated vehicle {$vehicle->name} ({$vehicle->plate_number})");

        return Redirect::route('vehicles.index')->with('status', 'vehicle-updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $description = "Removed vehicle {$vehicle->name} ({$vehicle->plate_number})";
        $vehicle->delete();

        ActivityLog::record($description);

        return Redirect::route('vehicles.index')->with('status', 'vehicle-deleted');
    }
}
