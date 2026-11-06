<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Category;
use App\Entities\Product;
use Illuminate\Support\Facades\View;

class ApiController extends Controller
{
    public function __construct()
    {
        View::share('menu', $this->adminMenu());
    }

    public function products()
    {
//        $all_products = Product::whereHas('category', function ($q){
//            $q->where('parent',85);
//        })->where('hide', 0)->with('stock')->get();
        $all_products = Product::whereIn('product_cat', [86,87,88,89,90,91,92,92,93,94,95,96])->where('hide', 0)->with('stock')->get();
        $products_has_stock = [];
        foreach ($all_products as $product) {
            $out=($product->stock->sum('stock_out')+$product->sales->sum('quantity'));
            if (($product->stock->sum('stock_in') - $out) > 0) {
                $products_has_stock[] = ['id' => $product->id,'product_price_discounted'=>$product->product_price_discounted,'price' => $product->product_price, 'name' => $product->product_name, 'image' => thumbnail($product->defaultImage()->url, 'lg')];
            }
        }
        return json_encode($products_has_stock);
    }
  public function productsByCat($cat_id)
    {
        $all_products = Product::where('product_cat', $cat_id)->where('hide', 0)->with('stock')->get();
        $products_has_stock = [];
        foreach ($all_products as $product) {
            $out=($product->stock->sum('stock_out')+$product->sales->sum('quantity'));
            if (($product->stock->sum('stock_in') - $out) > 0) {
                $products_has_stock[] = ['id' => $product->id,'product_price_discounted'=>$product->product_price_discounted,'price' => $product->product_price, 'name' => $product->product_name, 'image' => thumbnail($product->defaultImage()->url, 'lg')];
            }
        }
        return json_encode($products_has_stock);
    }

    public function category($cat_id)
    {
        $category=Category::find($cat_id);
        return json_encode($category);
    }
    public function categories()
    {
        $all_cats=Category::whereIn('id',[86,87,88,89,90,91,92,92,93,94,95,96])->with('products')->get();
        return json_encode($all_cats);
    }

}