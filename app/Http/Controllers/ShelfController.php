<?php

namespace App\Http\Controllers;

use App\Models\Rack;
use App\Models\Shelf;
use Illuminate\Http\Request;

class ShelfController extends Controller
{
    public function index()
    {
        $shelves = Shelf::with('rack')->orderBy('id', 'desc')->get();
        return view('pages.product.shelf.index', compact('shelves'));
    }

    public function create()
    {
        $racks = Rack::pluck('name', 'id');
        return view('pages.product.shelf.shelf_add', compact('racks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rack_id' => 'required|exists:racks,id',
            'name'    => 'required|max:255',
            'status'  => 'required|in:0,1',
        ]);

        Shelf::create([
            'rack_id' => $request->rack_id,
            'name'    => $request->name,
            'status'  => $request->status,
        ]);

        return redirect()->route('shelf.index')->with([
            'message' => 'Shelf added successfully!',
            'alert-type' => 'success',
        ]);
    }

    public function edit($id)
    {
        $shelf = Shelf::findOrFail($id);

        // dd($shelf);

        $racks = Rack::pluck('name', 'id');

        return view('pages.product.shelf.shelf_edit', compact('shelf', 'racks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rack_id' => 'required|exists:racks,id',
            'name'    => 'required|max:255',
            'status'  => 'required|in:0,1',
        ]);

        $shelf = Shelf::findOrFail($id);

        $shelf->update([
            'rack_id' => $request->rack_id,
            'name'    => $request->name,
            'status'  => $request->status,
        ]);

        return redirect()->route('shelf.index')->with([
            'message' => 'Shelf updated successfully!',
            'alert-type' => 'success',
        ]);
    }

    public function destroy($id)
    {
        Shelf::findOrFail($id)->delete();

        return redirect()->route('shelf.index')->with([
            'message' => 'Shelf deleted successfully!',
            'alert-type' => 'success',
        ]);
    }
}
