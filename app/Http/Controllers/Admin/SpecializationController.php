<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Specialization;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    public function index()
    {
        $specializations = Specialization::orderBy('sort_order', 'asc')->get();

        return view('admin.specializations.index', compact('specializations'));
    }

    public function create()
    {
        return view('admin.specializations.form', ['specialization' => new Specialization]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'bengali_subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:5120',
            'slider_images' => 'nullable|array',
            'slider_images.*' => 'nullable|string|max:255',
            'replace_slider_files' => 'nullable|array',
            'replace_slider_files.*' => 'nullable|image|max:5120',
            'new_slider_paths' => 'nullable|array',
            'new_slider_paths.*' => 'nullable|string|max:255',
            'new_slider_files' => 'nullable|array',
            'new_slider_files.*' => 'nullable|image|max:5120',
            'btn_text' => 'nullable|string|max:100',
            'btn_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $resolved = Specialization::resolveImagesFromRequest($request, $validated['image'] ?? null, null);
        $validated['image'] = $resolved['image'] ?: 'assets/images/sedan.jpg';
        $validated['images'] = $resolved['images'];

        unset(
            $validated['image_file'],
            $validated['slider_images'],
            $validated['replace_slider_files'],
            $validated['new_slider_paths'],
            $validated['new_slider_files']
        );

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Specialization::create($validated);

        return redirect()->route('admin.specializations.index')->with('success', 'Travel category / specialization created successfully!');
    }

    public function edit(Specialization $specialization)
    {
        return view('admin.specializations.form', compact('specialization'));
    }

    public function update(Request $request, Specialization $specialization)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'bengali_subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|max:5120',
            'slider_images' => 'nullable|array',
            'slider_images.*' => 'nullable|string|max:255',
            'replace_slider_files' => 'nullable|array',
            'replace_slider_files.*' => 'nullable|image|max:5120',
            'new_slider_paths' => 'nullable|array',
            'new_slider_paths.*' => 'nullable|string|max:255',
            'new_slider_files' => 'nullable|array',
            'new_slider_files.*' => 'nullable|image|max:5120',
            'btn_text' => 'nullable|string|max:100',
            'btn_link' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $resolved = Specialization::resolveImagesFromRequest($request, $validated['image'] ?? $specialization->image, $specialization->slider_images);
        $validated['image'] = $resolved['image'] ?: 'assets/images/sedan.jpg';
        $validated['images'] = $resolved['images'];

        unset(
            $validated['image_file'],
            $validated['slider_images'],
            $validated['replace_slider_files'],
            $validated['new_slider_paths'],
            $validated['new_slider_files']
        );

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $specialization->update($validated);

        return redirect()->route('admin.specializations.index')->with('success', 'Travel category / specialization updated successfully!');
    }

    public function destroy(Specialization $specialization)
    {
        $specialization->delete();

        return redirect()->route('admin.specializations.index')->with('success', 'Travel category / specialization deleted successfully!');
    }
}
