<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Category;
use App\Entities\EventLog;
use App\Entities\FeaturedVariation;
use App\Entities\Image;
use App\Entities\PackagePc;
use App\Entities\PackageProduct;
use App\Entities\Product;
use App\Entities\ProductAttribute;
use App\Entities\ProductFeature;
use App\Entities\ProductImage;
use App\Entities\ProductVariation;
use App\Entities\ProductVariationStock;
use App\Entities\Shop;
use App\Entities\UserNode;
use App\Repositories\ProductRepository;
use App\Repositories\ShopRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class ProductController extends Controller
{

    protected $product;
    protected $shop;

    public function __construct(
//        ProductRepository $productRepository,
//        ShopRepository $shopRepository
    )
    {
//        $this->product = $productRepository;
//        $this->shop = $shopRepository;
    }

    public function index(Request $request)
    {
        $allimages = getAllImagesInGallery(0);
        $cat = $request->input('cat') ?? Category::where('id', '>', 0)->first()->id;
        $category = Category::find($cat);

        // Defaults: in stock = yes, status = show (hide=0)
        $hasStock = $request->has('has_stock') ? (string) $request->input('has_stock') : '1';
        $status = $request->has('status') ? (string) $request->input('status') : 'show';
        if (!in_array($hasStock, ['0', '1'], true)) {
            $hasStock = '1';
        }
        if (!in_array($status, ['show', 'hide'], true)) {
            $status = 'show';
        }

        $query = Product::query()
            ->where('product_cat', $cat)
            ->with(['variations', 'images'])
            ->orderBy('updated_at', 'desc');

        if ($status === 'show') {
            $query->where('hide', 0);
        } else {
            $query->where('hide', 1);
        }

        $products = $query->get();

        if ($hasStock === '1') {
            $products = $products->filter(function ($product) {
                return getRemainingOfProduct($product->variations) > 0;
            })->values();
        } else {
            $products = $products->filter(function ($product) {
                return getRemainingOfProduct($product->variations) <= 0;
            })->values();
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 250;
        $items = new \Illuminate\Pagination\LengthAwarePaginator(
            $products->forPage($page, $perPage)->values(),
            $products->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('system.shop.products.index', compact(
            'items',
            'allimages',
            'category',
            'hasStock',
            'status',
            'cat'
        ));
    }

    public function updatePrice(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required|integer|exists:products,id',
            'product_price' => 'required|numeric|min:0',
        ]);

        $product = Product::query()->findOrFail((int) $request->product_id);
        $product->product_price = $request->product_price;
        $product->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'product_id' => $product->id,
                'product_price' => (float) $product->product_price,
                'message' => __('lang.data_has_been_saved'),
            ]);
        }

        return redirect()
            ->route('admin.products.index', ['cat' => $product->product_cat])
            ->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function updateNew(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required|integer|exists:products,id',
            'new' => 'required|in:0,1',
        ]);

        $product = Product::query()->findOrFail((int) $request->product_id);
        $product->new = (int) $request->input('new') === 1 ? 1 : 0;
        $product->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'product_id' => $product->id,
                'new' => (int) $product->new,
                'message' => __('lang.data_has_been_saved'),
            ]);
        }

        return redirect()
            ->route('admin.products.index', ['cat' => $product->product_cat])
            ->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function create()
    {
        return view('system.shop.products.add');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'product_name' => 'required|unique:products',
            'product_desc' => 'required',
            'product_code' => 'required|unique:products',
            'product_bv' => 'required|numeric|max:210',
        ]);

        if ($request->product_type == 1) {
            if (is_null($request->pc_dist_holder) || $request->pc_dist_holder == "[]") {
                return back()->withErrors([__('lang.fill_missing_data')]);
            }
        }
        if ($request->product_type == 2) {
            if (is_null($request->product_dist_holder) || $request->product_dist_holder == "[]") {
                return back()->withErrors([__('lang.fill_missing_data')]);
            }
        }
        $has_medical_card = ($request->has_medical_card == 1 && $request->product_type != 0) ? 1 : 0;
        $has_course = $request->has_course ;
        $product = Product::create(array_merge($request->only(['product_price', 'product_cashback', 'product_price_discounted', 'product_cost', 'product_code', 'product_cat', 'product_type', 'product_bv','number_of_selective_recorded_courses']),
            [
                'product_name' => json_encode($request->product_name),
                'product_desc' => json_encode($request->product_desc),
                'basic_price' => $request->product_price,
                'basic_cashback' => $request->input('product_cashback', 0),
                'has_medical_card' => $has_medical_card,
                'has_course' => $has_course,
                'sale' => $request->sale == 1 ? 1 : 0,
                'new' => $request->new == 1 ? 1 : 0,
                'hide' => $request->hide == 1 ? 1 : 0
            ]
        ));
        if ($request->product_type == 1) {
            if (!is_null($request->pc_dist_holder) && $request->pc_dist_holder != "[]") {
                foreach (json_decode($request->pc_dist_holder, true) as $item) {
                    PackagePc::create(['package_id' => $product->id, 'category_id' => $item['category_id'], 'pc_amount' => $item['amount']]);
                }
            }
        } elseif ($request->product_type == 2) {
            if (!is_null($request->product_dist_holder) && $request->product_dist_holder != "[]") {
                foreach (json_decode($request->product_dist_holder, true) as $item) {
                    PackageProduct::create(['package_id' => $product->id, 'product_id' => $item['product_id'], 'product_amount' => $item['amount']]);
                }
            }
        }
        if (in_array((int)$request->product_type,[1,2]) && is_array($request->package_recorded_courses ?? null)) {
            foreach ($request->package_recorded_courses as $rcId) {
                \App\Entities\PackageRecordedCourse::updateOrCreate([
                    'package_id' => $product->id,
                    'recorded_course_id' => $rcId
                ],[]);
            }
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return redirect(route('admin.products.index',['cat'=>$product->product_cat]));
    }

    public
    function edit($id)
    {
        $product = Product::findOrFail($id);
        $pc_dist = null;
        if ($product->package_pc->count() > 0) {
            $pc_dist = [];
            foreach ($product->package_pc as $p_pc) {
                array_push($pc_dist, ['category_name' => ($p_pc->category_id == 0) ? __('lang.all') : getDataOfLang($p_pc->Category->name), 'category_id' => $p_pc->category_id, 'amount' => $p_pc->pc_amount]);
            }
        }
        $pc_dist = $pc_dist;

        return view('system.shop.products.edit', compact('product', 'pc_dist'));
    }

    public
    function update(Request $request)
    {
        $this->validate($request, [
            'product_name' => 'required|unique:products,product_name,' . $request->id,
            'product_desc' => 'required',
            'product_code' => 'required|unique:products,product_code,' . $request->id,
            'product_bv' => 'required|numeric|max:210',
        ]);
        $product = Product::updateOrCreate(['id' => $request->id], array_merge($request->only(['product_price', 'product_cashback', 'product_price_discounted', 'product_cost', 'product_code', 'product_cat', 'product_type', 'product_bv','number_of_selective_recorded_courses']),
            [
                'product_name' => json_encode($request->product_name),
                'product_desc' => json_encode($request->product_desc),
                'basic_price' => $request->product_price,
                'basic_cashback' => $request->input('product_cashback', 0),
                'sale' => $request->sale == 1 ? 1 : 0,
                'new' => $request->new == 1 ? 1 : 0,
                'hide' => $request->hide == 1 ? 1 : 0
            ]
        ));

        PackagePc::where('package_id', $request->id)->delete();
        if ($request->product_type == 1) {
            if (!is_null($request->pc_dist_holder) && $request->pc_dist_holder != "[]") {
                foreach (json_decode($request->pc_dist_holder, true) as $item) {
                    PackagePc::create(['package_id' => $product->id, 'category_id' => $item['category_id'], 'pc_amount' => $item['amount']]);
                }
            }
        } elseif ($request->product_type == 2) {
            if (!is_null($request->product_dist_holder) && $request->product_dist_holder != "[]") {
                foreach (json_decode($request->product_dist_holder, true) as $item) {
                    PackageProduct::create(['package_id' => $product->id, 'product_id' => $item['product_id'], 'product_amount' => $item['amount']]);
                }
            }
        }
        \App\Entities\PackageRecordedCourse::where('package_id', $request->id)->delete();
        if (in_array((int)$request->product_type,[1,2]) && is_array($request->package_recorded_courses ?? null)) {
            foreach ($request->package_recorded_courses as $rcId) {
                \App\Entities\PackageRecordedCourse::create([
                    'package_id' => $product->id,
                    'recorded_course_id' => $rcId
                ]);
            }
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return redirect(route('admin.products.index',['cat'=>$product->product_cat]));
    }

    public
    function copy($product_id)
    {
        $product = $this->product->find($product_id);
        $shop = $product->shop;
        $shops = $this->shop
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->all();

        return view('backend.shop.products.copy')
            ->with('product', $product)
            ->with('shops', $shops)
            ->with('menu', $this->shopMenu($shop->id))
            ->with('title', 'Copy: ' . $product->product_name);
    }


    public
    function duplicate(Request $request, $product_id)
    {
        $shopIds = $request->to_shops;

        if (!$shopIds)
            return redirect()
                ->back()
                ->withAlertWarning('You need to select at least one shop.');

        $product = Product::findOrFail($product_id);
        $shops = Shop::whereIn('id', $shopIds)
            ->get();

        $shops->each(function ($shop) use ($product) {
            $this->duplicateProduct($product, $shop->id);
        });

        return redirect()
            ->back()
            ->withAlertSuccess('Product copied to ' . $shops->implode('name', ', ') . ' successfully!');
    }

    public
    function categories_index()
    {
        $items = Category::orderBy('updated_at', 'desc')->get();
        return view('system.shop.categories.index', compact('items'));
    }

    public
    function categories_edit($id)
    {
        $item = Category::findorfail($id);

        return view('system.shop.categories.edit', compact('item'));
    }

    public
    function categories_update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);
        $item = Category::findorfail($request->id);
        $item->update(['name' => json_encode($request['name']), 'status' => $request['status'] == 1 ? $request['status'] : 0]);

        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return redirect(route('admin.categories.index'));
    }

    public
    function categories_status($id)
    {
        $cat = Category::findorfail($id);
        $cat->status = $cat->status == 1 ? 0 : 1;
        $cat->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public
    function categories_store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'type' => 'required'
        ]);
        Category::create(['name' => json_encode($request['name']), 'status' => $request['status'] == 1 ? $request['status'] : 0, 'type' => $request['type']]);
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    private
    function duplicateProduct($product, $shopId)
    {
        # Start Duplicating
        $new_product = $product->replicate();
        $new_product->shop_id = $shopId;
        $new_product->push();

//        dump('Copying Product: Done');

        $product->load(['variations', 'coupons']);

//        dump('Copying Variations', $product->variations->count());

        foreach ($product->variations as $variation) {
            $new_variation = $new_product->variations()->create([]);

            # Create Variation associations
            $variation->items->each(function ($item) use ($new_variation) {
                $item->product_id = $new_variation->product_id;
                $new_variation->items()->create(
                    $item
                        ->toArray()
                );
            });

            $variation->images->each(function ($item) use ($new_variation) {
                $new_variation->images()->attach(
                    $item, ['product_id' => $new_variation->product_id]
                );
            });

            $new_variation->stock()->create([
                'stock_in' => 0
            ]);
        }

//        dump('Copying Variations: Done');

        if ($product->coupons->count() > 0) {
//            dump('Copying Coupons', $product->coupons->count());

            $new_product->coupons()->createMany($product->coupons->toArray());

//            dump('Copying Coupons: Done');
        }

        if ($product->has_meta) {
//            dump('Copying Metadata', $product->metaProperties->count());

            $new_product->metaProperties()->createMany($product->metaProperties->toArray());

//            dump('Copying Metadata: Done');
        }
    }

# API
    public
    function getVariations(Request $request)
    {
        $product = $this->product->find($request->product_id);
        $variations = $product->variations;

        return $variations->map(function ($variation) {
            return [
                'id' => $variation->id,
                'name' => stringifyVariations($variation->items),
                'stock' => $variation->getRemaining()
            ];
        });

    }

    private
    function types($id)
    {
        $product_types = [
            1 => "products",
            2 => "pc_package",
            3 => "product_package"
        ];

        return $product_types[$id] or false;

    }


    public
    function variation_feature($product_id, $variation_id)
    {
        $variation = ProductVariation::findorfail($variation_id);

        FeaturedVariation::updateOrCreate(['product_id' => $product_id], ['variation_id' => $variation_id]);

        return json_encode(1);
    }

    public
    function draw_variations($p_id)
    {
        $product = Product::findorfail($p_id);
        $tbody = '';
        foreach ($product->variations as $index => $variation) {
            $images_str = '';
            $images = $variation->images->pluck('url')->toArray();
            foreach (array_chunk($images, 3) as $image_2) {
                foreach ($image_2 as $image) {
                    $images_str .= '<img src="' . url('uploads/thumbs/xs_thumb_' . $image) . '" class="admin_variation_icon">';
                }
                $images_str .= '<br>';
            }
            $attrs = getVariationAttributes($variation->id);

            $tbody .= '<tr>
        <td>' . ($index + 1) . '</td>
        <td>' . $attrs['color']->value . '</td>
        <td>' . $attrs['size']->value . '</td>
        <td>' . getVariationAllStock($variation->id) . '</td>
        <td>' . getVariationRemaining($variation->id) . '</td>
        <td>' . $images_str . '</td>
        <td>
        <a href="javascript:void(0)" class="btn btn-dark btn-block text-center text-white" onclick="add_stock_draw(' . $variation->id . ')">' . __('lang.add_stock') . '</a>
        <a href="javascript:void(0)" class="btn btn-primary btn-block text-center text-white"  onclick="variation_orders()">' . __('lang.orders') . '</a>
        <a href="' . route('admin.variations.edit', $variation->id) . '" target="_blank" class="btn btn-danger btn-block text-center text-white"  >' . __('lang.edit') . '</a>
        <a href="javascript:void(0)" class="btn btn-warning btn-block text-center text-white"  ' . ($variation->featured ? 'disabled' : 'onclick="variation_feature(' . $product->id . ',' . $variation->id . ')') . ' ">' . __('lang.feature') . '</a>
         </td>
</tr>';

        }
        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.variations') . '</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <table class="table" id="example">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>' . __('lang.color') . '</th>
                        <th>' . __('lang.size') . '</th>
                        <th>' . __('lang.stock') . '</th>
                        <th>' . __('lang.remaining') . '</th>
                        <th>' . __('lang.photos') . '</th>
                        <th>' . __('lang.actions') . '</th>
                    </tr>
                    </thead>
                    <tbody>
                    ' . $tbody . '
                    </tbody>
            </table>
            </div>';
        return json_encode($html);
    }

    public
    function add_stock_store(Request $request)
    {
        $variation = ProductVariation::find($request->variation_id);
        ProductVariationStock::create(['product_id' => $variation->product_id, 'variation_id' => $request->variation_id, 'stock_in' => $request->stock_in, 'stock_out' => 0]);
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public
    function add_stock_draw($variation_id)
    {
        $variation = ProductVariation::findorfail($variation_id);
        $attrs = getVariationAttributes($variation->id);
        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.add_stock') . ' [  ' . getDataOfLang($variation->product->product_name) . ' # ' . $attrs['color']->value . ' # ' . $attrs['size']->value . ']</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <form method="post" action="' . route('admin.products.add_stock_store') . '" enctype="multipart/form-data">
            ' . csrf_field() . '
            <input type="hidden" name="variation_id" value="' . $variation_id . '">
            <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                <label >' . __('lang.stock') . '</label>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                <input class="form-control" required name="stock_in" type="number">
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                <button type="submit" class="btn btn-success btn-block text-white">' . __('lang.save') . '</button>
            </div>
</div>
</form>
            </div>';
        return json_encode($html);
    }

    public
    function variations_store(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required|numeric',
            'description' => 'required|array',
            'product_attrs' => 'required|array',
            'p_images' => 'required|array',
        ]);
//        dd(json_encode($request->description));
        $product = Product::findorfail($request->product_id);

        foreach ($request->product_attrs as $attr) {
            $new_var = ProductVariation::create(['product_id' => $request->product_id, 'description' => json_encode($request->description)]);
            ProductVariationStock::create(['product_id' => $request->product_id, 'variation_id' => $new_var->id, 'stock_in' => $attr['var_stock'], 'stock_out' => 0]);
            foreach ($request->p_images as $p_image) {
                ProductImage::create(['product_id' => $request->product_id, 'variation_id' => $new_var->id, 'image_id' => $p_image]);
            }
            $attrData = array(
                "color" => $request->variation_color,
                "size" => $attr['size']
            );
            foreach ($attrData as $id => $p_attr) {
                ProductAttribute::create(['product_id' => $request->product_id, 'variation_id' => $new_var->id, 'name' => $id, 'value' => $p_attr]);
            }
            //Todo make default $product->featured_variation();
            if (is_null($product->featured_variation())) {
                FeaturedVariation::updateOrCreate(['product_id' => $product->id], ['variation_id' => $new_var->id]);
            }
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }
}
