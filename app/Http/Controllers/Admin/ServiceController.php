<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('display_order')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|max:100|unique:services,name',
            'image'             => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'required|max:500',
            'description'       => 'required',
            'starting_price'    => 'required|numeric|min:0',
            'icon'              => 'nullable|max:50',
            'display_order'     => 'nullable|integer|min:0',
        ]);

        $image = $request->file('image')->store('services', 'public');

        Service::create([
            'name'              => $request->name,
            'slug'              => Str::slug($request->name),
            'image'             => $image,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'starting_price'    => $request->starting_price,
            'icon'              => $request->icon,
            'display_order'     => $request->display_order ?? 0,
            'is_active'         => $request->has('is_active'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name'              => 'required|max:100|unique:services,name,' . $service->id,
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'required|max:500',
            'description'       => 'required',
            'starting_price'    => 'required|numeric|min:0',
            'icon'              => 'nullable|max:50',
            'display_order'     => 'nullable|integer|min:0',
        ]);

        $image = $service->image;

        if ($request->hasFile('image')) {

            if ($service->image && !Str::startsWith($service->image, 'service')) {
                Storage::disk('public')->delete($service->image);
            }

            $image = $request->file('image')->store('services', 'public');
        }

        $service->update([
            'name'              => $request->name,
            'slug'              => Str::slug($request->name),
            'image'             => $image,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'starting_price'    => $request->starting_price,
            'icon'              => $request->icon,
            'display_order'     => $request->display_order ?? 0,
            'is_active'         => $request->has('is_active'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->image && !Str::startsWith($service->image, 'service')) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}