<?php

namespace App\Models\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

trait HasSliderImages
{
    /**
     * Default fallback pool of valid images in public/assets/images.
     *
     * @return array<int, string>
     */
    public static function defaultFallbackImages(): array
    {
        return [
            'assets/images/sedan.jpg',
            'assets/images/suv.jpg',
            'assets/images/tempo-large.jpg',
            'assets/images/banners/slide-luxury-bus.jpg',
            'assets/images/banners/slide-tourist-coach.jpg',
        ];
    }

    /**
     * Get the normalized list of slider images for this card.
     *
     * @return array<int, string>
     */
    public function getSliderImagesAttribute(): array
    {
        $rawImages = $this->images;

        if (is_string($rawImages)) {
            $decoded = json_decode($rawImages, true);
            $rawImages = is_array($decoded) ? $decoded : [];
        }

        $images = [];
        if (is_array($rawImages)) {
            foreach ($rawImages as $img) {
                if (is_string($img) && trim($img) !== '') {
                    $images[] = trim($img);
                }
            }
        }

        if (empty($images) && ! empty($this->image)) {
            $images[] = trim((string) $this->image);
        }

        if (empty($images)) {
            return self::defaultFallbackImages();
        }

        return array_values($images);
    }

    /**
     * Store an uploaded image file in public/assets/images and return its relative path.
     */
    public static function storeUploadedSliderFile(UploadedFile $file): string
    {
        $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $filename = time().'_'.substr(md5(uniqid('', true)), 0, 6).'_'.$safeName;
        $file->move(public_path('assets/images'), $filename);

        return 'assets/images/'.$filename;
    }

    /**
     * Build the normalized slider images array and primary image from an admin request.
     *
     * @param  array<int, string>|null  $existingImages
     * @return array{image: ?string, images: array<int, string>}
     */
    public static function resolveImagesFromRequest(Request $request, ?string $primaryImageInput = null, ?array $existingImages = null): array
    {
        $uploadedPrimary = null;
        if ($request->hasFile('image_file')) {
            $uploadedPrimary = self::storeUploadedSliderFile($request->file('image_file'));
        }

        $primaryImage = $uploadedPrimary ?? ($primaryImageInput ? trim($primaryImageInput) : null);

        $hasSliderSubmission = $request->has('slider_images_submitted')
            || $request->has('slider_images')
            || $request->hasFile('replace_slider_files')
            || $request->hasFile('new_slider_files')
            || $request->has('new_slider_paths');

        if ($hasSliderSubmission) {
            $submittedPaths = $request->input('slider_images', []);
            $replaceFiles = $request->file('replace_slider_files', []);
            $finalImages = [];

            if (is_array($submittedPaths)) {
                foreach ($submittedPaths as $idx => $path) {
                    if (isset($replaceFiles[$idx]) && $replaceFiles[$idx] instanceof UploadedFile) {
                        $finalImages[] = self::storeUploadedSliderFile($replaceFiles[$idx]);
                    } elseif (is_string($path) && trim($path) !== '') {
                        $finalImages[] = trim($path);
                    }
                }
            }

            $newPaths = $request->input('new_slider_paths', []);
            if (is_array($newPaths)) {
                foreach ($newPaths as $newPath) {
                    if (is_string($newPath) && trim($newPath) !== '') {
                        $finalImages[] = trim($newPath);
                    }
                }
            }

            if ($request->hasFile('new_slider_files')) {
                $newFiles = $request->file('new_slider_files');
                if (is_array($newFiles)) {
                    foreach ($newFiles as $newFile) {
                        if ($newFile instanceof UploadedFile) {
                            $finalImages[] = self::storeUploadedSliderFile($newFile);
                        }
                    }
                }
            }

            if ($uploadedPrimary) {
                array_unshift($finalImages, $uploadedPrimary);
            }

            $finalImages = array_values(array_filter($finalImages, fn ($img) => is_string($img) && trim($img) !== ''));

            if (empty($finalImages) && $primaryImage) {
                $finalImages = [$primaryImage];
            }

            return [
                'image' => $finalImages[0] ?? $primaryImage,
                'images' => $finalImages,
            ];
        }

        // Non-slider form submission (e.g., standard single-image update or create)
        if (! empty($existingImages)) {
            $finalImages = array_values(array_filter($existingImages, fn ($img) => is_string($img) && trim($img) !== ''));
            if ($primaryImage) {
                $finalImages[0] = $primaryImage;
            }

            return [
                'image' => $finalImages[0] ?? $primaryImage,
                'images' => $finalImages,
            ];
        }

        // Brand new card without explicit slider_images array: ensure minimum 5 images
        $finalImages = [];
        if ($primaryImage) {
            $finalImages[] = $primaryImage;
        }
        foreach (self::defaultFallbackImages() as $fallback) {
            if (count($finalImages) >= 5) {
                break;
            }
            if (! in_array($fallback, $finalImages, true)) {
                $finalImages[] = $fallback;
            }
        }
        while (count($finalImages) < 5) {
            $finalImages[] = self::defaultFallbackImages()[count($finalImages) % 5];
        }

        return [
            'image' => $finalImages[0] ?? $primaryImage,
            'images' => array_values($finalImages),
        ];
    }
}
