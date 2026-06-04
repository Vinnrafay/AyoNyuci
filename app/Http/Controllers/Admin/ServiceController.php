<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|in:kiloan,satuan',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|max:20',
            'icon_type'    => 'required|in:fa,image',
            'icon_fa'      => 'nullable|string|max:50',
            'icon_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $iconType  = $request->icon_type;
        $iconValue = null;

        if ($iconType === 'fa') {
            $iconValue = $request->icon_fa ?: 'fa-soap';
        } elseif ($iconType === 'image' && $request->hasFile('icon_image')) {
            $iconValue = $request->file('icon_image')->store('service_icons', 'public');
        }

        Service::create([
            'service_name' => $request->service_name,
            'price'        => $request->price,
            'unit'         => $request->unit,
            'icon_type'    => $iconType,
            'icon_value'   => $iconValue,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|in:kiloan,satuan',
            'price'        => 'required|numeric|min:0',
            'unit'         => 'required|max:20',
            'icon_type'    => 'required|in:fa,image',
            'icon_fa'      => 'nullable|string|max:50',
            'icon_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        $iconType  = $request->icon_type;
        $iconValue = $service->icon_value; // keep old by default

        if ($iconType === 'fa') {
            // Delete old image if previously was image type
            if ($service->icon_type === 'image' && $service->icon_value) {
                Storage::disk('public')->delete($service->icon_value);
            }
            $iconValue = $request->icon_fa ?: 'fa-soap';

        } elseif ($iconType === 'image' && $request->hasFile('icon_image')) {
            // Delete old image if it was an image
            if ($service->icon_type === 'image' && $service->icon_value) {
                Storage::disk('public')->delete($service->icon_value);
            }
            $iconValue = $request->file('icon_image')->store('service_icons', 'public');

        } elseif ($iconType === 'image' && !$request->hasFile('icon_image')) {
            // Switching to image tab but no new file — keep old image if was image, else null
            if ($service->icon_type !== 'image') {
                $iconValue = null;
            }
        }

        $service->update([
            'service_name' => $request->service_name,
            'price'        => $request->price,
            'unit'         => $request->unit,
            'icon_type'    => $iconType,
            'icon_value'   => $iconValue,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->transactions()->count() > 0) {
            return back()->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai di transaksi.');
        }

        // Delete icon image if exists
        if ($service->icon_type === 'image' && $service->icon_value) {
            Storage::disk('public')->delete($service->icon_value);
        }

        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}