<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('destination')->latest()->get();

        return view('admin.package.index', compact('packages'));
    }

    public function create()
    {
        $destinations = Destination::orderBy('name')->get();

        return view('admin.package.create', compact('destinations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'name'           => ['required', 'string', 'max:255'],
            'slug'           => ['nullable', 'string', 'max:255', 'unique:packages,slug'],
            'price'          => ['required', 'integer', 'min:0'],
            'duration'       => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'facilities'     => ['required', 'string'],
            'itinerary'      => ['required', 'string'],
            'image'          => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active'      => ['required', 'boolean'],
        ]);

        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        $validated['image'] = $request->file('image')->store('packages', 'public');

        Package::create($validated);

        return redirect()->route('package.index');
    }

    public function show(Package $package)
    {
        $package->load('destination');

        return view('admin.package.show', compact('package'));
    }

    public function edit(Package $package)
    {
        $destinations = Destination::orderBy('name')->get();

        return view('admin.package.edit', compact('package', 'destinations'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'name'           => ['required', 'string', 'max:255'],
            'slug'           => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('packages', 'slug')->ignore($package->id),
            ],
            'price'          => ['required', 'integer', 'min:0'],
            'duration'       => ['required', 'string', 'max:255'],
            'description'    => ['required', 'string'],
            'facilities'     => ['required', 'string'],
            'itinerary'      => ['required', 'string'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
            'is_active'      => ['required', 'boolean'],
        ]);

        $validated['slug'] = filled($validated['slug'] ?? null)
            ? Str::slug($validated['slug'])
            : Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }

            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        $package->update($validated);

        return redirect()->route('package.index');
    }

    public function destroy(Package $package)
    {
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }

        $package->delete();

        return redirect()->route('package.index');
    }
}