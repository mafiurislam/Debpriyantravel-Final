<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

abstract class Controller
{
    /**
     * Default fallback image pool to ensure cards can have at least 5 images.
     *
     * @return array<int, string>
     */
    protected function defaultCardImagePool(): array
    {
        return [
            'assets/images/sedan.jpg',
            'assets/images/suv.jpg',
            'assets/images/tempo-large.jpg',
            'assets/images/bus-banner.webp',
            'assets/images/banners/slide-luxury-bus.jpg',
            'assets/images/fleet/tempo-16-seater.webp',
            'assets/images/pkg-digha.jpg',
            'assets/images/pkg-sundarban.jpg',
        ];
    }

    /**
     * Upload an image file to public/assets/images and sync to assets/images.
     */
    protected function uploadCardImageFile(UploadedFile $file): string
    {
        $safeOriginal = preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
        $filename = time().'_'.uniqid().'_'.$safeOriginal;

        $publicDir = public_path('assets/images');
        if (! is_dir($publicDir)) {
            mkdir($publicDir, 0775, true);
        }

        $file->move($publicDir, $filename);

        $rootAssetsDir = base_path('assets/images');
        if (is_dir($rootAssetsDir)) {
            @copy($publicDir.DIRECTORY_SEPARATOR.$filename, $rootAssetsDir.DIRECTORY_SEPARATOR.$filename);
        }

        return 'assets/images/'.$filename;
    }

    /**
     * Resolve the slider images array and primary image for a card create/update request.
     *
     * @return array{image: string, images: array<int, string>}
     */
    protected function resolveCardSliderImages(Request $request, ?Model $model = null, string $defaultPrimary = 'assets/images/sedan.jpg'): array
    {
        $hasMultiImageSubmission = $request->has('image_list_submitted')
            || $request->has('existing_images')
            || $request->hasFile('slider_image_files')
            || $request->hasFile('replace_image_files')
            || $request->has('new_image_paths');

        $images = [];

        if ($hasMultiImageSubmission) {
            $removedIndices = array_map('strval', (array) $request->input('remove_images', []));
            $existingImages = (array) $request->input('existing_images', []);

            foreach ($existingImages as $index => $path) {
                if (in_array((string) $index, $removedIndices, true)) {
                    continue;
                }

                if ($request->hasFile("replace_image_files.$index")) {
                    $uploadedFile = $request->file("replace_image_files.$index");
                    if ($uploadedFile instanceof UploadedFile) {
                        $images[] = $this->uploadCardImageFile($uploadedFile);

                        continue;
                    }
                }

                $trimmed = trim((string) $path);
                if ($trimmed !== '') {
                    $images[] = $trimmed;
                }
            }

            if ($request->hasFile('image_file')) {
                $primaryUploaded = $this->uploadCardImageFile($request->file('image_file'));
                if (empty($images)) {
                    $images[] = $primaryUploaded;
                } else {
                    $images[0] = $primaryUploaded;
                }
            } elseif ($request->filled('image') && empty($images)) {
                $images[] = trim((string) $request->input('image'));
            }

            if ($request->hasFile('slider_image_files')) {
                foreach ((array) $request->file('slider_image_files') as $file) {
                    if ($file instanceof UploadedFile) {
                        $images[] = $this->uploadCardImageFile($file);
                    }
                }
            }

            if ($request->has('new_image_paths')) {
                foreach ((array) $request->input('new_image_paths', []) as $newPath) {
                    $trimmed = trim((string) $newPath);
                    if ($trimmed !== '') {
                        $images[] = $trimmed;
                    }
                }
            }
        } else {
            $images = ($model && $model->exists) ? $model->slider_images : [];

            if ($request->hasFile('image_file')) {
                $primaryUploaded = $this->uploadCardImageFile($request->file('image_file'));
                if (empty($images)) {
                    $images[] = $primaryUploaded;
                } else {
                    $images[0] = $primaryUploaded;
                }
            } elseif ($request->filled('image')) {
                $primaryPath = trim((string) $request->input('image'));
                if (empty($images)) {
                    $images[] = $primaryPath;
                } elseif (! $model || ! $model->exists || $primaryPath !== $model->image) {
                    $images[0] = $primaryPath;
                }
            }
        }

        if ((! $model || ! $model->exists) && count($images) < 5 && ! $request->boolean('exact_images_only')) {
            foreach ($this->defaultCardImagePool() as $poolImg) {
                if (count($images) >= 5) {
                    break;
                }
                if (! in_array($poolImg, $images, true)) {
                    $images[] = $poolImg;
                }
            }
        }

        $images = array_values(array_filter($images));

        if (empty($images)) {
            $fallback = ($model && $model->image) ? $model->image : $defaultPrimary;
            $images = [$fallback];
        }

        return [
            'image' => $images[0],
            'images' => $images,
        ];
    }
}
