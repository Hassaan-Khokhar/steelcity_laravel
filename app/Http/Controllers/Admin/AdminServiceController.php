<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('service_id', 'desc')->paginate(12);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_title' => 'required|string|max:255',
            'service_description' => 'required|string',
            'service_image' => 'nullable|image|max:10240',
        ]);

        $imageData = null;
        if ($request->hasFile('service_image')) {
            $imageData = file_get_contents($request->file('service_image')->getRealPath());
        }

        Service::create([
            'title' => $request->service_title,
            'description' => $request->service_description,
            'service_image' => $imageData,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Service Added Successfully!');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_title' => 'required|string|max:255',
            'service_description' => 'required|string',
            'service_image' => 'nullable|image|max:10240',
        ]);

        $service = Service::findOrFail($id);

        $data = [
            'title' => $request->service_title,
            'description' => $request->service_description,
        ];

        if ($request->hasFile('service_image')) {
            $data['service_image'] = file_get_contents($request->file('service_image')->getRealPath());
        }

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service Updated Successfully!');
    }

    public function destroy($id)
    {
        Service::destroy($id);
        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully!');
    }
}
