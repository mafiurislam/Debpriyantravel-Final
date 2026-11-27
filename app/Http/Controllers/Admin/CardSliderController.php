<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Specialization;
use App\Models\TourPackage;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class CardSliderController extends Controller
{
    /**
     * Display the central Card Image Sliders CRUD dashboard.
     */
    public function index(Request $request): View
    {
        $services = Service::orderBy('sort_order', 'asc')->get();
        $specializations = Specialization::orderBy('sort_order', 'asc')->get();
        $vehicles = Vehicle::orderBy('sort_order', 'asc')->get();
        $packages = TourPackage::orderBy('sort_order', 'asc')->get();

        $availableImages = $this->getAvailableLibraryImages();
        $activeSection = $request->query('type', 'all');
        $focusId = $request->query('id');

        return view('admin.card-sliders.index', compact(
            'services',
            'specializations',
            'vehicles',
            'packages',
            'availableImages',
            'activeSection',
            'focusId'
        ));
    }

    /**
     * Add one or more new slider images to a specific card (CREATE).
     */
    public function storeImage(Request $request, string $type, int $id): RedirectResponse
    {
        $card = $this->resolveCardModel($type, $id);

        $request->validate([
            'image_file' => 'nullable|image|max:5120',
            'image_files.*' => 'nullable|image|max:5120',
            'image_path' => 'nullable|string|max:255',
        ]);

        $images = $card->slider_images;
        $addedCount = 0;

        if ($request->hasFile('image_file')) {
            $images[] = Service::storeUploadedSliderFile($request->file('image_file'));
            $addedCount++;
        }

        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                if ($file instanceof UploadedFile) {
                    $images[] = Service::storeUploadedSliderFile($file);
                    $addedCount++;
                }
            }
        }

        $imagePath = trim((string) $request->input('image_path', ''));
        if ($imagePath !== '') {
            $images[] = $imagePath;
            $addedCount++;
        }

        if ($addedCount === 0) {
            return redirect()->back()->with('error', 'Please select an image file to upload or enter an image path.');
        }

        $images = array_values($images);
        $card->update([
            'images' => $images,
            'image' => $images[0] ?? $card->image,
        ]);

        return redirect()->back()->with('success', "Added {$addedCount} new sliding image(s) to card successfully!");
    }

    /**
     * Update / replace or reorder a specific slider image inside a card (UPDATE).
     */
    public function updateImage(Request $request, string $type, int $id, int $index): RedirectResponse
    {
        $card = $this->resolveCardModel($type, $id);

        $request->validate([
            'image_file' => 'nullable|image|max:5120',
            'image_path' => 'nullable|string|max:255',
            'move' => 'nullable|string|in:up,down,first',
        ]);

        $images = $card->slider_images;

        if (! array_key_exists($index, $images)) {
            return redirect()->back()->with('error', 'Selected slide image index was not found.');
        }

        if ($request->hasFile('image_file')) {
            $images[$index] = Service::storeUploadedSliderFile($request->file('image_file'));
        } elseif ($request->filled('image_path')) {
            $images[$index] = trim((string) $request->input('image_path'));
        }

        $move = $request->input('move');
        if ($move === 'up' && $index > 0) {
            $temp = $images[$index - 1];
            $images[$index - 1] = $images[$index];
            $images[$index] = $temp;
        } elseif ($move === 'down' && $index < count($images) - 1) {
            $temp = $images[$index + 1];
            $images[$index + 1] = $images[$index];
            $images[$index] = $temp;
        } elseif ($move === 'first' && $index > 0) {
            $item = $images[$index];
            unset($images[$index]);
            array_unshift($images, $item);
        }

        $images = array_values($images);
        $card->update([
            'images' => $images,
            'image' => $images[0] ?? $card->image,
        ]);

        return redirect()->back()->with('success', 'Card slide image updated successfully!');
    }

    /**
     * Delete a specific slider image from a card (DELETE).
     */
    public function destroyImage(string $type, int $id, int $index): RedirectResponse
    {
        $card = $this->resolveCardModel($type, $id);
        $images = $card->slider_images;

        if (! array_key_exists($index, $images)) {
            return redirect()->back()->with('error', 'Slide image not found.');
        }

        if (count($images) <= 1) {
            return redirect()->back()->with('error', 'Each card must keep at least 1 image. Please add or replace the image instead.');
        }

        unset($images[$index]);
        $images = array_values($images);

        $card->update([
            'images' => $images,
            'image' => $images[0] ?? $card->image,
        ]);

        return redirect()->back()->with('success', 'Slide image deleted from card successfully!');
    }

    /**
     * Resolve the target card Eloquent model by section type and ID.
     */
    protected function resolveCardModel(string $type, int $id): Model
    {
        return match ($type) {
            'service', 'services' => Service::findOrFail($id),
            'specialization', 'specializations' => Specialization::findOrFail($id),
            'vehicle', 'vehicles' => Vehicle::findOrFail($id),
            'package', 'packages' => TourPackage::findOrFail($id),
            default => abort(404, 'Unknown card section type.'),
        };
    }

    /**
     * Scan public/assets/images for available image assets for quick selection.
     *
     * @return array<int, string>
     */
    protected function getAvailableLibraryImages(): array
    {
        $dir = public_path('assets/images');
        if (! File::isDirectory($dir)) {
            return Service::defaultFallbackImages();
        }

        $files = File::allFiles($dir);
        $paths = [];
        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                $relative = str_replace('\\', '/', $file->getRelativePathname());
                if (! str_contains($relative, 'logo')) {
                    $paths[] = 'assets/images/'.$relative;
                }
            }
        }

        sort($paths);

        return $paths;
    }
}
