<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\MachineComponent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MachineController extends Controller
{
    public function index(Request $request): View
    {
        $query = Machine::withCount(['components', 'workOrders', 'overhaulProjects']);

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('code', "%{$search}%")
                    ->orWhereLike('name', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $machines = $query->orderBy('code')->paginate(10)->withQueryString();

        return view('master.machines.index', compact('machines'));
    }

    public function create(): View
    {
        return view('master.machines.form', ['machine' => new Machine()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:machines,code'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'model_number' => ['nullable', 'string', 'max:80'],
            'serial_number' => ['nullable', 'string', 'max:80'],
            'installation_date' => ['nullable', 'date'],
            'operating_hours' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:operational,maintenance,overhaul,breakdown,standby'],
            'criticality' => ['required', 'in:low,medium,high,critical'],
            'notes' => ['nullable', 'string'],
        ]);

        $machine = Machine::create($data);

        return redirect()->route('master.machines.show', $machine)
            ->with('success', 'Data mesin '.$machine->code.' berhasil ditambahkan.');
    }

    public function show(Machine $machine): View
    {
        $machine->load([
            'components' => fn ($q) => $q->orderBy('code'),
            'workOrders' => fn ($q) => $q->with('assignedTechnician')->latest()->limit(10),
            'overhaulProjects' => fn ($q) => $q->latest()->limit(5),
            'preventiveSchedules' => fn ($q) => $q->with('assignedTechnician')->orderBy('next_due_date'),
        ]);

        return view('master.machines.show', compact('machine'));
    }

    public function edit(Machine $machine): View
    {
        return view('master.machines.form', compact('machine'));
    }

    public function update(Request $request, Machine $machine): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:machines,code,'.$machine->id],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:120'],
            'manufacturer' => ['nullable', 'string', 'max:100'],
            'model_number' => ['nullable', 'string', 'max:80'],
            'serial_number' => ['nullable', 'string', 'max:80'],
            'installation_date' => ['nullable', 'date'],
            'operating_hours' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:operational,maintenance,overhaul,breakdown,standby'],
            'criticality' => ['required', 'in:low,medium,high,critical'],
            'notes' => ['nullable', 'string'],
        ]);

        $machine->update($data);

        return redirect()->route('master.machines.show', $machine)
            ->with('success', 'Data mesin '.$machine->code.' berhasil diperbarui.');
    }

    public function destroy(Machine $machine): RedirectResponse
    {
        $code = $machine->code;
        $machine->delete();

        return redirect()->route('master.machines.index')
            ->with('success', 'Data mesin '.$code.' berhasil dihapus.');
    }

    public function storeComponent(Request $request, Machine $machine): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:machine_components,code'],
            'name' => ['required', 'string', 'max:150'],
            'specification' => ['nullable', 'string', 'max:200'],
            'condition' => ['required', 'in:good,warning,critical,replaced'],
            'last_inspected_at' => ['nullable', 'date'],
            'lifespan_hours' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $machine->components()->create($data);

        return redirect()->route('master.machines.show', $machine)
            ->with('success', 'Komponen '.$data['name'].' berhasil ditambahkan ke mesin '.$machine->code.'.');
    }

    public function updateComponent(Request $request, Machine $machine, MachineComponent $component): RedirectResponse
    {
        abort_unless($component->machine_id === $machine->id, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'specification' => ['nullable', 'string', 'max:200'],
            'condition' => ['required', 'in:good,warning,critical,replaced'],
            'last_inspected_at' => ['nullable', 'date'],
            'lifespan_hours' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $component->update($data);

        return redirect()->route('master.machines.show', $machine)
            ->with('success', 'Kondisi komponen '.$component->code.' berhasil diperbarui.');
    }

    public function destroyComponent(Machine $machine, MachineComponent $component): RedirectResponse
    {
        abort_unless($component->machine_id === $machine->id, 404);
        $component->delete();

        return redirect()->route('master.machines.show', $machine)
            ->with('success', 'Komponen berhasil dihapus.');
    }
}
