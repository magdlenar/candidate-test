<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CltLayer;

class LayerController extends Controller
{
    /**
     * Store new layer
     */
    public function store(Request $request)
    {
        $request->validate([
            'layup_id' => 'required|exists:clt_layups,id',
            'thickness' => 'required|numeric',
            'width' => 'required|numeric',
            'angle' => 'required|numeric',
        ]);

        \App\Models\CltLayer::create([
            'layup_id' => $request->layup_id,
            'thickness' => $request->thickness,
            'width' => $request->width,
            'angle' => $request->angle,
            'layer_order' => \App\Models\CltLayer::where('layup_id', $request->layup_id)->count() + 1,
        ]);
        
        return back();
    }

    /**
     * Update layer
     */
    public function update(Request $request, CltLayer $layer)
    {
        $request->validate([
            'thickness' => 'required|numeric',
            'width' => 'required|numeric',
            'angle' => 'required|numeric',
        ]);

        $layer->update([
            'thickness' => $request->thickness,
            'width' => $request->width,
            'angle' => $request->angle,
        ]);

        return back();
    }

    /**
     * Delete layer
     */
    public function destroy(CltLayer $layer)
    {
        $layer->delete();

        return back();
    }
}