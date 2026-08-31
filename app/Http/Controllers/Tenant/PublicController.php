<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use App\Models\RoomType;

class PublicController extends Controller
{
    public function index()
    {
        $hotel_name    = tenant('hotel_name');
        $roomTypes     = RoomType::all();
        $galleryImages = GalleryImage::latest()->get();

        return view('tenant.welcome', compact('hotel_name', 'roomTypes', 'galleryImages'));
    }
}
