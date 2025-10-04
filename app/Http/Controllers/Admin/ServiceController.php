<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Service;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ServiceController extends Controller
{
    public function index(Request $request)
        {

            $query = Service::query();
            if ($request->filled('keyword')) {
                $query->where('title', 'title', '%' . $request->keyword . '%');
            }

            $services = $query->latest('id')->paginate(20);

            return view('admin.service.list', compact('services'));
        }


    public function create()
            {
                return view('admin.service.create');
            }

     public function store(Request $request)
        {

            $request->validate([
                'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
                'title' => 'required|string',
                'subtitle' => 'required|string',
                'category' => 'required|string',
                'status' => 'required|string|in:draft,publish',
            ]);

            $service = new Service();
            $service->title = $request->title;
            $service->subtitle = $request->subtitle;
            $service->category = $request->category;
            $service->status = $request->status;
            $service->user_id = auth()->id();

            if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $fileExtension = $image->extension();
                    $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                    $this->GenerateImage($image, $fileName);
                    $service->image = $fileName;
                }

            $service->save();

            return redirect()->route('service.list')->with('status', 'service has been added successfully.');
        }

        public function edit($id)
            {

                $service = Service::findOrFail($id);
                return view('admin.service.edit', compact('service'));

            }


         public function update(Request $request, $id)
            {

                $request->validate([
                    'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                    'title' => 'required|string',
                    'subtitle' => 'required|string',
                    'category' => 'required|string',
                    'status' => 'required|string|in:draft,publish',
                ]);

                // Create a new Advertisement instance
                $service = service::findOrFail($id);

                $service->title = $request->title;
                $service->subtitle = $request->subtitle;
                $service->category = $request->category;
                $service->status = $request->status;


                if ($request->hasFile('image')) {
                $oldPath = public_path('admin-assets/uploads/service/' . $service->image);

               if (File::exists($oldPath)) {
                  File::delete($oldPath);
                 }

                $image = $request->file('image');
                $fileExtension = $image->extension();
                $fileName = Carbon::now()->timestamp . '.' . $fileExtension;
                $this->GenerateImage($image, $fileName);
                $service->image = $fileName;
            }


                $service->save();

                return redirect()->route('service.list')->with('status', 'service has been added successfully.');
            }


         public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/service');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [500, 333];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }

        public function updateStatus($id)
        {
            $service = service::find($id);

            if ($service) {

                $service->status = 'draft';
                $service->save();

                return response()->json(['status' => true, 'message' => 'Service has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'service is not found']);
        }
}
