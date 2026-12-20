<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class DestinationController extends Controller
{
    public function index() {
        $destination = Destination::all();
        return view('admin.destination.index', compact('destination'));
    }
    public function create() {
        return view('admin.destination.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'region'      => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active'   => ['required', 'boolean'],
        ]);

        if($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('destinations', 'public');
        }

        Destination::create($validated);

        return redirect()->route('destination.index');
    }

    public function edit($id) {   
        $destination = Destination::findOrFail($id);
        return view('admin.destination.edit', compact('destination'));
    }

    public function update(Request $request, $id) {
        $destination = Destination::findOrFail($id);
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'region'      => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active'   => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }

            $validated['image'] = $request->file('image')->store('destinations', 'public');
        }

        $destination->update($validated);

        return redirect()->route('destination.index');
    }

    public function destroy($id) {
        $destination = Destination::findOrFail($id);

        if($destination->packages()->exists()) {
            return back()->with('error', 'Destinasi masih  digunakan oleh paket');  
        }

        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()->route('destination.index');
    }
}
