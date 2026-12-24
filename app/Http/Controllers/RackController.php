<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use App\Models\Shelf;
use Illuminate\Http\Request;

class RackController extends Controller
{
    public function index()
    {
        $racks = Rack::withCount('shelves')->orderBy('id', 'desc')->get();

        return view('pages.product.rack.index', compact('racks'));
    }

    public function create()
    {
        return view('pages.product.rack.rack_add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|max:255',
            'status' => 'required|in:0,1',
        ]);

        Rack::create([
            'name'   => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->route('rack.index')->with([
            'message' => 'Rack added successfully!',
            'alert-type' => 'success',
        ]);
    }

    public function edit($id)
    {
        $rack = Rack::findOrFail($id);
        return view('pages.product.rack.rack_edit', compact('rack'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|max:255',
            'status' => 'required|in:0,1',
        ]);

        $rack = Rack::findOrFail($id);

        $rack->update([
            'name'   => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->route('rack.index')->with([
            'message' => 'Rack updated successfully!',
            'alert-type' => 'success',
        ]);
    }
}
