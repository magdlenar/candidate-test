<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CltLayup;

class LayupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(CltLayup $cltLayup)
    {
        $cltLayup->load('layers', 'supplier');

        return view('layups.show', [
            'layup' => $cltLayup
        ]);
    }

    public function update(Request $request, CltLayup $cltLayup)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $cltLayup->update([
            'name' => $request->name
        ]);

        return back();
    }

    public function destroy(CltLayup $cltLayup)
    {
        $cltLayup->delete();
        return back();
    }
}
