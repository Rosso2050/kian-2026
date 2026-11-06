<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Criteria\ShopVariationsCriteria;
use App\Criteria\VariationsLowOnStockCriteria;
use App\Entities\ProductImage;
use App\Entities\ProductVariation;
use App\Entities\Shop;
use App\Entities\UserNode;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductVariationRepository;
use App\Repositories\ShopRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class VariationController extends Controller
{


    protected $variation;
    protected $category;

    protected $adminBreadcrumbs = [
        [
            'title' => '',
            'url' => ''
        ]
    ];

    public function __construct(
        ProductVariationRepository $productVariationRepository,
        ShopRepository $shopRepository,
        CategoryRepository $categoryRepository
    )
    {
        $this->variation = $productVariationRepository;
        $this->category = $categoryRepository;
    }

    public function index(Request $request)
    {


        if ($request->has('minimum'))
            $minimum = $request->minimum;
        else
            $minimum = false;

        if ($request->has('category_id'))
            $category_id = $request->category_id;
        else
            $category_id = false;

        if ($request->has('featured_only'))
            $featured_only = true;
        else
            $featured_only = false;

        $this->variation->setSearchable([
            'product.product_code',
            'product.product_name' => 'LIKE'
        ]);

        $this->variation->pushCriteria(app('Prettus\Repository\Criteria\RequestCriteria'));
        $this->variation->pushCriteria(new ShopVariationsCriteria($shop, $category_id, $featured_only));
        $this->variation->pushCriteria(new VariationsLowOnStockCriteria($minimum));

        $variations = $this->variation
            ->orderBy('remaining', 'asc')
            ->paginate();

        $breadcrumbs = [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ]
        ];

        $categories = $this->shop->getCategoriesList($shop, true);

        return view('system.shop.variations.index')
            ->with('title', 'Variations Manager')
            ->with('breadcrumbs', $breadcrumbs)
            ->with('categories', $categories)
            ->with('variations', $variations)
            ->with('menu', $this->shopMenu($shop->id))
            ->with('shop', $shop);
        }

    public function edit($variation_id)
    {
        $variation = ProductVariation::findOrFail($variation_id);
        $product = $variation->product;
        $allimages = getAllImagesInGallery(0);
        $orderItems = $variation
            ->orderItems()
            ->orderBy('id', 'desc')
            ->paginate();

        return view('system.shop.variations.edit',compact('variation','orderItems','allimages'));
    }

    public function add_images(Request $request){
        $new_var=ProductVariation::findorfail($request->variation_id);
        foreach ($request->p_images as $p_image) {
            ProductImage::create(['product_id' => $new_var->product_id, 'variation_id' => $new_var->id, 'image_id' => $p_image]);
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));

        return back();
    }
    public function edit_desc(Request $request)
    {
        $variation = ProductVariation::findOrFail($request->variation_id);
        $variation->description=json_encode($request->description);
        $variation->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));

        return back();
    }
    public function categoryChildren(Request $request, $shop_id)
    {
        $shop = $this->shop->find($shop_id);
        $categories = $shop
            ->categories()
            ->subCategories()
            ->where('parent', $request->parent_id)
            ->get();

        return $categories;
    }

    private function breadcrumbs($shop, $product)
    {
        return [
            [
                'title' => 'Shop: ' . $shop->name,
                'url' => route('shop_admin.index', ['shop_id' => $shop->id])
            ],
            [
                'title' => 'Products',
                'url' => route('shop_admin.products', ['shop_id' => $shop->id])
            ],
            [
                'title' => $product->product_name,
                'url' => route('shop_admin.product.show', ['shop_id' => $shop->id, 'id' => $product->id])
            ],
            [
                'title' => 'Variations',
                'url' => route('shop_admin.product.variations', ['shop_id' => $shop->id, 'product_id' => $product->id])
            ],
        ];
    }
}