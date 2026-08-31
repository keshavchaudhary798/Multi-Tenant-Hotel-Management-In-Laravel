<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Public: stream a gallery image for the current tenant.
     * Guests see the photo; admin controls live separately.
     */
    public function show(string $filename)
    {
        $path = 'galleries/'.tenant('id').'/'.$filename;

        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Admin-only: upload a new photo to the landing-page gallery.
     */
    public function store(Request $request)
    {
        $request->validate([
            'photo'   => 'required|image|max:5120',
            'caption' => 'nullable|string|max:255',
        ]);

        $path = $request->file('photo')->store('galleries/'.tenant('id'), 'local');
        $filename = basename($path);

        GalleryImage::create([
            'photo'   => $filename,
            'caption' => $request->caption,
        ]);

        return back()->with('success', 'Photo added to gallery.');
    }

    /**
     * Admin-only: delete a gallery photo (file + DB row).
     */
    public function destroy(GalleryImage $image)
    {
        Storage::disk('local')->delete('galleries/'.tenant('id').'/'.$image->photo);
        $image->delete();

        return back()->with('success', 'Photo removed from gallery.');
    }
}
