<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::with('layups.layers')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        Supplier::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.index', [
            'suppliers' => Supplier::with('layups.layers')->get(),
            'editSupplier' => $supplier
        ]);
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $supplier->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diupdate.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'layups' => 'required|array',
            'strategy' => 'required|in:overwrite,skip,duplicate,reject'
        ]);

        $data = $request->all();
        $strategy = $data['strategy'];
        $conflicts = [];

        $supplier = Supplier::firstOrCreate([
            'name' => $data['name']
        ]);

        foreach ($data['layups'] as $layupData) {

            if (!isset($layupData['name'])) continue;

            $layup = $supplier->layups()
                ->where('name', $layupData['name'])
                ->first();

            if ($layup && $strategy === 'duplicate') {
                $layup = $supplier->layups()->create([
                    'name' => $layupData['name'] . ' (imported)'
                ]);
            }

            if (!$layup) {
                $layup = $supplier->layups()->create([
                    'name' => $layupData['name']
                ]);
            }

            if (!isset($layupData['layers'])) continue;

            foreach ($layupData['layers'] as $layerData) {

                if (!isset($layerData['layer_order'])) continue;

                $existingLayer = $layup->layers()
                    ->where('layer_order', $layerData['layer_order'])
                    ->first();

                if ($existingLayer) {

                    $isConflict =
                        $existingLayer->thickness != $layerData['thickness'] ||
                        $existingLayer->width != $layerData['width'] ||
                        $existingLayer->angle != $layerData['angle'];

                    if ($isConflict) {

                        $conflict = [
                            'id' => uniqid(),
                            'supplier' => $supplier->name,
                            'layup' => $layup->name,
                            'layer_order' => $layerData['layer_order'],
                            'existing' => [
                                'thickness' => $existingLayer->thickness,
                                'width' => $existingLayer->width,
                                'angle' => $existingLayer->angle
                            ],
                            'incoming' => $layerData
                        ];

                        if ($strategy === 'reject') {
                            return response()->json([
                                'message' => 'Import rejected due to conflict',
                                'conflict' => $conflict
                            ], 409);
                        }

                        if ($strategy === 'skip') {
                            $conflicts[] = $conflict;
                            continue;
                        }

                        if ($strategy === 'overwrite') {
                            $existingLayer->update([
                                'thickness' => $layerData['thickness'],
                                'width' => $layerData['width'],
                                'angle' => $layerData['angle']
                            ]);
                        }
                    }

                } else {
                    $layup->layers()->create([
                        'layer_order' => $layerData['layer_order'],
                        'thickness' => $layerData['thickness'] ?? 0,
                        'width' => $layerData['width'] ?? 0,
                        'angle' => $layerData['angle'] ?? 0,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Import completed',
            'strategy' => $strategy,
            'conflicts' => $conflicts
        ]);
    }

    public function export($id)
    {
        $supplier = Supplier::with('layups.layers')->findOrFail($id);

        return response()->json($supplier);
    }

    public function resolveConflict(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|string',
            'layup_name' => 'required|string',
            'layer_order' => 'required|integer',
            'action' => 'required|in:keep,accept'
        ]);

        $supplier = Supplier::where('name', $request->supplier_name)->firstOrFail();

        $layup = $supplier->layups()
            ->where('name', $request->layup_name)
            ->firstOrFail();

        $layer = $layup->layers()
            ->where('layer_order', $request->layer_order)
            ->firstOrFail();

        if ($request->action === 'accept') {
            $layer->update([
                'thickness' => $request->incoming['thickness'],
                'width' => $request->incoming['width'],
                'angle' => $request->incoming['angle'],
            ]);
        }

        return response()->json([
            'message' => 'Conflict resolved'
        ]);
    }
    public function detail(Supplier $supplier)
    {
        $supplier->load('layups.layers');

        return view('suppliers.detail', compact('supplier'));
    }
    public function storeLayup(Request $request, $supplierId)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $supplier = Supplier::findOrFail($supplierId);

        $supplier->layups()->create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Layup berhasil ditambahkan');
    }
}