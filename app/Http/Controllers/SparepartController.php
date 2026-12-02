<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sparepart::query();

        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->whereLike('code', "%{$search}%")
                    ->orWhereLike('name', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%");
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        $spareparts = $query->orderBy('code')->paginate(12)->withQueryString();
        $lowStockCount = Sparepart::whereColumn('stock', '<=', 'min_stock')->count();

        return view('master.spareparts.index', compact('spareparts', 'lowStockCount'));
    }

    public function create(): View
    {
        return view('master.spareparts.form', ['sparepart' => new Sparepart()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:spareparts,code'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'location_rack' => ['nullable', 'string', 'max:60'],
            'supplier' => ['nullable', 'string', 'max:120'],
        ]);

        Sparepart::create($data);

        return redirect()->route('master.spareparts.index')
            ->with('success', 'Data sparepart '.$data['code'].' berhasil disimpan.');
    }

    public function edit(Sparepart $sparepart): View
    {
        return view('master.spareparts.form', compact('sparepart'));
    }

    public function update(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:spareparts,code,'.$sparepart->id],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'location_rack' => ['nullable', 'string', 'max:60'],
            'supplier' => ['nullable', 'string', 'max:120'],
        ]);

        $sparepart->update($data);

        return redirect()->route('master.spareparts.index')
            ->with('success', 'Data sparepart '.$sparepart->code.' berhasil diperbarui.');
    }

    public function restock(Request $request, Sparepart $sparepart): RedirectResponse
    {
        $data = $request->validate([
            'add_stock' => ['required', 'integer', 'min:1'],
        ]);

        $sparepart->increment('stock', $data['add_stock']);

        return redirect()->route('master.spareparts.index')
            ->with('success', 'Stok '.$sparepart->name.' berhasil ditambah +'.$data['add_stock'].' '.$sparepart->unit.'.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $code = $sparepart->code;
        $sparepart->delete();

        return redirect()->route('master.spareparts.index')
            ->with('success', 'Sparepart '.$code.' berhasil dihapus.');
    }
}
