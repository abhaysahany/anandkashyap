<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $images = Gallery::latest('id')->paginate(10)->withQueryString();
        return view('admin.gallery.index', compact('images'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('image');
        $filename = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
        $file->move(public_path('gallery_images'), $filename);

        Gallery::create([
            'title' => $data['title'],
            'image_name' => $filename,
            'status' => 'Live',
        ]);

        return back()->with('success', 'Gallery image uploaded.');
    }

    public function toggleStatus(Gallery $gallery): RedirectResponse
    {
        $gallery->update([
            'status' => $gallery->status === 'Live' ? 'Not Live' : 'Live',
        ]);

        return back()->with('success', 'Gallery status updated.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->delete();
        return back()->with('success', 'Gallery image deleted.');
    }
}
