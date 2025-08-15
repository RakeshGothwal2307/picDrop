<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Traits\{Sluggable, ImageTrait};

class ServiceController extends Controller
{
    use Sluggable, ImageTrait;
    
    public function index()
    {
        $services = Service::latest()->get();
        return view('admin.service.index', compact('services'));
    }
    
    public function store(Request $request)
    {
        $slug = $this->generateSlug($request->name, Service::class);

        if ($file = $request->file('image')) {
            $imageName = $this->saveImage($file, 'service/');
        }

        $service = Service::create([
            'name' => $request->name,
            'slug' => $slug,
            'image' => $imageName ?? '',
            'description' => $request->description,
            'min_weight' => $request->min_weight,
            'max_weight' => $request->max_weight,
            'status' => $request->status,
        ]);

        return $service
            ? back()->with('success', 'Service Created Successfully!')
            : back()->with('error', 'Oops! Something went wrong.');
    }

    public function update(Request $request)
    {
        $id = $request->s_id;
        $service = Service::findOrFail($id);

        $slug = ($service->name !== $request->name) ? $this->generateSlug($request->name, Service::class, $id) : $service->slug;

        // Handle image update
        if ($file = $request->file('image')) {
            $imageName = $this->updateImage($file, $service->image, 'service/');
        } else {
            $imageName = $service->image;
        }

        $service->update([
            'name' => $request->name,
            'slug' => $slug,
            'image' => $imageName,
            'description' => $request->description,
            'min_weight' => $request->min_weight,
            'max_weight' => $request->max_weight,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Service Updated Successfully!');
    }

    public function destroy($id)
    {
        $service = Service::find($id);

        if (!$service) {
            return back()->with('error', 'Service Not Found.');
        }

        if ($service->image) {
            $this->removeImage($service->image, 'service');
        }

        $service->delete();

        return back()->with('success', 'Service Deleted Successfully!');
    }

    public function checkService(Request $request)
    {
        $exists = Service::where('name', $request->service)->exists();

        return response()->json(['exists' => $exists]);
    }
}
