<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Gallery;
use App\Entities\Image;
use App\Entities\Shop;
use App\Entities\UserNode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class GalleryController extends Controller
{
    public function __construct()
    {

    }

    public function index()
    {

        return 'index';
    }

    public function show($gallery_id)
    {
        $gallery = Gallery::findOrFail($gallery_id);

        $gallery_images = $gallery->images()
            ->orderBy('id', 'desc')
            ->paginate();

        return view('backend.gallery.list')
            ->with('title', $gallery->name)
            ->with('images', $gallery_images)
            ->with('gallery', $gallery)
            ->with('menu', $this->adminMenu());
    }


}