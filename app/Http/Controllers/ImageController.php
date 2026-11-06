<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Image;
use App\Entities\ProductImage;
use App\Entities\ProductVariation;
use App\Entities\Shop;
use App\Entities\UserNode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

//require_once 'vendor/autoload.php';
//use \DantSu\PHPImageEditor\Image as $DImage;

//use Intervention\Image\Facades\Image as MyImage;


class ImageController extends Controller
{

    protected $rules = [
        'file' => 'image|max:5000',
    ];
    protected $size1 = [100, 140];
    protected $size2 = [300 * 2, 400 * 2];
    protected $size3 = [550 * 2, 800 * 2];
    protected $size4 = [1024, 704];

    public function __construct()
    {
//        require_once public_path('../vendor/calcinai/php-imagick/src/Imagick.php');

    }

    public function variation_image_delete($variation_id,$image_id){
        $img=Image::findorfail($image_id);
        $variation=ProductVariation::findorfail($variation_id);
        ProductImage::where('variation_id',$variation_id)->where('image_id',$image_id)->delete();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }
    public function index($gallery_id)
    {
        $gallery = GalleryTypes[$gallery_id];
        if (is_null($gallery)) return back()->withErrors([__('lang.error')]);


        $items = Image::where('gallery_id', $gallery_id)->orderBy('updated_at', 'desc')->paginate(10);

        return view('system.shop.images.index', compact('items', 'gallery_id'));
    }

    public function show($id)
    {
        $image = Image::findOrFail($id);
        $variations = $image->variations;

        return view("system.image.show", compact('image', 'variations'));
    }

    public function delete($image_id)
    {
        $image = Image::findorfail($image_id);
        $path = public_path('uploads/sources/' . $image->url);
        if (file_exists($path)) {
            File::delete($path);
        }

        $thumb_lg = public_path('uploads/thumbs/lg_thumb_' . $image->url);
        if (file_exists($thumb_lg)) {
            File::delete($thumb_lg);
        }

        $thumb_md = public_path('uploads/thumbs/md_thumb_' . $image->url);
        if (file_exists($thumb_md)) {
            File::delete($thumb_md);
        }

        $thumb_xs = public_path('uploads/thumbs/xs_thumb_' . $image->url);
        if (file_exists($thumb_xs)) {
            File::delete($thumb_xs);
        }
        $image->delete();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function upload(Request $request, $gallery_id, $store = true)
    {


        if (!array_key_exists($gallery_id, GalleryTypes)) {
            return back()->withErrors(['Error .... ']);
        }

        $input = $request->all();

        $validation = Validator::make($input, $this->rules);

        if ($validation->fails()) {
            $messages = $validation->errors();
            return response()->json($messages->first('file'), 400);
        }
        foreach ($request->images as $file) {
            $extension = $file->extension();
            $directory = public_path('uploads/sources');
            $filename = sha1(time() . time()) . "_" . generateRandomString(5) . ".{$extension}";

            $upload_success = $file->move($directory, $filename);

            if (!$upload_success)
                return response()->json('error in uploading.', 400);

            $this->createThumbnails($this->size1, $directory, $filename, "xs_thumb_");
            $this->createThumbnails($this->size2, $directory, $filename, "md_thumb_");

            if ($gallery_id != 1)
                $this->createThumbnails($this->size3, $directory, $filename, "lg_thumb_");
            else
                $this->createThumbnails($this->size4, $directory, $filename, "lg_thumb_");

            if ($store)
                $this->storeFileInDb($filename, $gallery_id);
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }


    public function replace(Request $request, $image_id)
    {
        $image = Image::findOrFail($image_id);

        $input = $request->all();

        $validation = Validator::make($input, $this->rules);

        if ($validation->fails()) {
            $messages = $validation->errors();
            return redirect()->back()->withAlertDanger($messages->first('file'));
        }

        $file = $request->file('file');
        $extension = $file->extension();
        $directory = public_path('uploads/sources');
        $filename = sha1(time() . time()) . "_" . generateRandomString(5) . ".{$extension}";

        $upload_success = $file->move($directory, $filename);

        if (!$upload_success)
            return redirect()->back()->withAlertDanger('Error Uploading.');

        $this->createThumbnails($this->size1, $directory, $filename, "xs_thumb_");
        $this->createThumbnails($this->size2, $directory, $filename, "md_thumb_");

        if ($image->gallery_id != 1)
            $this->createThumbnails($this->size3, $directory, $filename, "lg_thumb_");
        else
            $this->createThumbnails($this->size4, $directory, $filename, "lg_thumb_");


        $image->url = $filename;
        $image->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));

        return redirect()->back();
    }

    private function storeFileInDb($file, $gallery_id)
    {

        $image = new Image([
            'url' => $file,
            'gallery_id' => $gallery_id
        ]);

        return $image->save();

    }

    private function createThumbnails($size, $uploads_dir, $imagePath, $prefix)
    {
        \DantSu\PHPImageEditor\Image::fromPath($uploads_dir . '/' . $imagePath)
//            ->downscaleAndCrop($size[0], $size[1], \DantSu\PHPImageEditor\Image::ALIGN_CENTER, \DantSu\PHPImageEditor\Image::ALIGN_BOTTOM)
//            ->resize($size[0], $size[1])
            ->resize($size[0], $size[1], 'outside')
            ->crop($size[0], $size[1], \DantSu\PHPImageEditor\Image::ALIGN_CENTER, \DantSu\PHPImageEditor\Image::ALIGN_MIDDLE)
            ->saveJPG($uploads_dir . '/../thumbs/' . $prefix . $imagePath, 80);

        ##ORIGINAL
//        $image = new \Imagick($uploads_dir . '/' . $imagePath);
//
//        $image->cropImage(190, 300, 350, 565);
////        $image->resizeImage(256, 350, \Imagick::FILTER_CATROM, 0);
//
////        header("Content-Type: image/png");
//        file_put_contents ("test_1.jpg", $im);
//        $image->writeImage($uploads_dir . '/thumbs/' . $prefix . $imagePath) ;
//        dd(4) ;


//##ORIGINAL
//        $imagick = new \Imagick($uploads_dir . '/' . $imagePath);
//        $imagick->setbackgroundcolor('rgb(64, 64, 64)');
//        $imagick->thumbnailImage($size[0], $size[1], true, true);
//        $imagick->setCompressionQuality(80);
//        $imagick->writeImageFile($uploads_dir . '/../thumbs/' . $prefix . $imagePath);


//
//        $thumb = new \Imagick();
//        $thumb->readImage($uploads_dir . '/' . $imagePath);
//        $thumb->resizeImage(320,240,\Imagick::FILTER_LANCZOS,1);
//        $thumb->writeImage($uploads_dir . '/../thumbs/' . $prefix . $imagePath);
//        $thumb->clear();
//        $thumb->destroy();
    }


}