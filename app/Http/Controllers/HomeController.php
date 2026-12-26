<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        
        $defaultImage = asset('images/default_image.png');

        // Fetch active gallery images
        $galleryImages = DB::table('galleries')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($image) use ($defaultImage) {

                $imagePath = $image->image_path;

                // Check whether image exists
                if (
                    $imagePath &&
                    Storage::disk('public')->exists($imagePath)
                ) {
                    $image->image_url = Storage::disk('public')
                        ->url($imagePath);
                } else {
                    $image->image_url = $defaultImage;
                }

                return $image;
            });

        return view('Web.landing', compact(
            'galleryImages',
            'defaultImage'
        ));
    }

}
