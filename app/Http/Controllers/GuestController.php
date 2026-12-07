<?php

namespace App\Http\Controllers;

use App\Entities\Category;
use App\Entities\City;
use App\Entities\Country;
use App\Entities\Follower;
use App\Entities\Govern;
use App\Entities\State;
use App\Entities\Product;
use App\Entities\ProductAttribute;
use App\Entities\ProductVariation;
use App\Entities\Question;
use App\Entities\Rank;
use App\Entities\SiteContent;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserNode;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use SmsMisr;

class GuestController extends Controller
{
	public function privacy_policy(){
return view('site.privacy_policy');
    }
    public function index()
    {
        $curr_user=Auth::user();
        if(Auth::check()){
            //check_balance_for_annual_renew($curr_user);
        }

        $users = User::whereDoesnthave('userRanks')->whereHas('PrimaryNode')->get();
        foreach ($users as $user) {
            $baseRank = Rank::find(1);

            $user->addRank($baseRank, true);
            $user->isQualified();
            $user->isTriple();
        }
        $content = SiteContent::find(1);

//        foreach (UserNode::whereDoesNtHave('bv')->get() as $item){
//            $item->bv()->create([
//                'bv_left' => 0,
//                'bv_right' => 0,
//                'total_bv_left' => 0,
//                'total_bv_right' => 0
//            ]);
//        }
        $categories = \App\Entities\Category::where('status', 1)->whereHas('variations')->get(['id', 'name']);
        foreach ($categories as $cat_i => $category) {
            $variations = available_variations($category->variations);
            if (count($variations) > 0) {
                $vars = collect();
                foreach ($variations->groupBy('product_id') as $prod_id => $var) {
                    $vars->push($var->first());
                }
                $category->setAttribute('available_variations', $vars);
            } else {
                $categories->forget($cat_i);
            }

        }


        $featuredProducts = Product::where('hide', 0)
            ->where('product_cat', '!=', 8)
            ->whereHas('variations')
            ->with(['variations.images', 'images'])
            ->orderByDesc('new')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        $packageCategory = Category::find(8);
        $packageProducts = $packageCategory ? $packageCategory->products()->where('hide', 0)->take(4)->get() : collect();

        $currentGroup = function_exists('current_country_group') ? current_country_group() : null;
        $currentGroupId = $currentGroup ? (int)$currentGroup->id : 1;
        $featuredPromos = \App\Entities\PromoCode::with('countryGroup')
            ->featured()
            ->forCountryGroup($currentGroupId)
            ->get();

        return view('site.welcome', compact('categories', 'content', 'featuredProducts', 'packageProducts', 'featuredPromos'));

    }

    public function general_lookup()
    {
        $query = Input::get('searchTerm');
//        if(strtolower($query)=='kian'){
//            return false;
//        }
        return DB::table('users')->where('ref_id', $query)
            ->selectRaw('id,CONCAT(ref_id," [",fullname,"]") as text')->get();
    }

    public function about()
    {
        $content = SiteContent::find(1);

        return view('site.about', compact('content'));
    }

    public function contact()
    {
        $content = SiteContent::find(1);
        return view('site.contact.contact', compact('content'));
    }

    public function product_show($product_id)
    {
        $product = Product::findorfail($product_id);

        $variations = available_variations($product->variations);
        if ($variations->count() < 1) {
            return back()->withErrors(['المنتج غير متاح Product Not Available']);
        }
        $first_featured = $variations->where('id', $product->featured_variation()->id)->first();
        $first_variation = !is_null($first_featured) ? $variations->first() : $variations->first();
        $variation_id = isset($_GET['variation_id']) ? $_GET['variation_id'] : $first_variation->id;
        $curr_variation = ProductVariation::find($variation_id);

        $curr_variation_id = $variation_id;
        $common_colors = product_attrs($product, $variations);
        $curr_attribute = ProductAttribute::where('variation_id', $curr_variation_id)->where('name', 'color')->first();
        $curr_color = !is_null($curr_attribute) ? $curr_attribute->value : '';
        $category = $product->category;
        $other_products = $category->products->where('id', '!=', $product->id);
        foreach ($other_products as $i => $product_item) {
            if (getRemainingOfProduct($product->variations) < 1) {
                $other_products->forget($i);
            }
        }
//        $other_products = $other_products->chunk(3);

        return view('site.products.show', compact('product', 'variations', 'curr_variation', 'common_colors', 'curr_color', 'other_products'));
    }

    public function shop_index(Request $request)
    {
        $categories = Category::where('status', 1)->whereHas('variations')->withCount('variations')->get();
        if (!auth()->check()) {
            $categories = $categories->where('id', '!=', 8);
        }

        $query = Product::query()
            ->where('hide', 0)
            ->with(['variations.images', 'images'])
            ->orderByDesc('new')
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        if ($request->filled('q')) {
            $searchTerm = trim($request->q);
            $query->where(function ($q) use ($searchTerm) {
                $q->where('product_name', 'like', "%{$searchTerm}%")
                  ->orWhere('product_code', 'like', "%{$searchTerm}%")
                  ->orWhere('product_desc', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('cat')) {
            $query->where('product_cat', (int)$request->cat);
        }

        // Optimize catalog query limit to ensure lightning-fast response
        $allProducts = $query->take(48)->get();
        $products = collect();

        foreach ($allProducts as $product) {
            $variations = available_variations($product->variations)->first();
            if (!is_null($variations)) {
                $product->setAttribute('available_variations', $variations);
                $products->push($product);
            }
        }

        $category = (object) [
            'id' => 0,
            'name' => ['ar' => 'جميع المنتجات', 'en' => 'All Products'],
        ];

        return view('site.products.category', compact('category', 'products', 'categories'));
    }

    public function category_show($category_id)
    {
        $category = Category::findorfail($category_id);

        $products = collect();
        $categories = Category::where('status', 1)->whereHas('variations')->withCount('variations')->get();
        if (!auth()->check()) {
            $categories = $categories->where('id', '!=', 8);
        }

        $categoryProducts = Product::query()
            ->where('product_cat', $category->id)
            ->where('hide', 0)
            ->with(['variations.images', 'images'])
            ->orderByDesc('new')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        foreach ($categoryProducts as $product) {
            $variations = available_variations($product->variations)->first();
            if (!is_null($variations)) {
                $product->setAttribute('available_variations', $variations);
                $products->push($product);
            }
        }

        return view('site.products.category', compact('category', 'products', 'categories'));
    }

    public function setCountryGroup($id)
    {
        $group = \App\Entities\CountryGroup::where('is_active', 1)->find($id);
        if ($group) {
            session(['guest_country_group_id' => $group->id]);
            if (auth()->check()) {
                auth()->user()->update(['country_group_id' => $group->id]);
            }
        }
        return back();
    }

    public function contact_store(Request $request)
    {
        $this->validate($request, [
            'category_id' => 'required|numeric',
            'message' => 'required|string|min:7|max:1000'
        ]);

        $specail = "#[\\~\\<\\>\\<\\/\\~\\`\\!\\#\\$\\%\\^\\&\\*\\{\\}\\[\\]\\|\\:\\;\\/\\\\\\\\]+#";
        if (preg_match($specail, $request->message)) {
            return back()->withErrors(['لا يمكن كتابة الرموز فى رسالتك']);
        }
        if (!isset(QuestionCategories[$request->category_id])) {
            return back()->withErrors(['برجاء التأكد من المدخلات']);
        }
        if (!is_null($request->file('photo'))) {
            $image = $request->file('photo');
            if (!in_array(strtolower($image->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                return back()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }
        }

        $new_question = new Question();
        if (Auth::check()) {
            $new_question->user_id = Auth::id();
        } else {
            $new_question->guest_name = $request->guest_name;
            $new_question->guest_mobile = $request->guest_mobile;
        }
        $new_question->category_id = $request->category_id;
        $new_question->message = $request->message;
        if ($request->has('photo')) {
            $image = $request->file('photo');
            $name = uniqid() . time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/cust_service');
            $image->move($destinationPath, $name);
            $new_question->photo = $name;
        }
        $new_question->save();

        \Session::flash('flash_message', __('lang.message has been sent'));
        return redirect()->back();
    }

    public function follower_create()
    {
        $countries = Country::with(['states', 'cities'])->orderBy('name_' . app()->getLocale(), 'asc')->get();
        $states = State::where('country_id', 59)->orderBy('id', 'asc')->get();
        $cities = City::where('country_id', 59)->get();
        $content = SiteContent::find(1);

        return view('site.follower', compact('countries', 'states', 'cities', 'content'));
    }

    public function follower_store(Request $request)
    {
        $validation = $this->validate($request, [
            'fullname' => 'required|string|max:200',
            'age' => 'required|numeric|min:16|max:60',
            'country_id' => 'required|numeric',
            'governorate_id' => 'nullable|numeric',
            'city_id' => 'nullable|numeric',
            'mobile' => 'required|string|min:11|max:20',
            'fb' => 'nullable|url'
        ]);

        $specail_for_fullname = "#[\\~\\`\\!\\@\\#\\$\\%\\^\\&\\*\\(\\)\\_\\-\\+\\=\\{\\}\\[\\]\\|\\:\\;\\.\\?\\/\\\\\\\\]+#";
        $specail_for_mobile = "#[\\~\\`\\!\\@\\#\\$\\%\\^\\&\\*\\_\\=\\{\\}\\[\\]\\(\\)\\|\\:\\;\\.\\?\\/\\\\\\\\]+#";

        if (preg_match($specail_for_fullname, $request->fullname)) {
            return back()->withErrors(['برجاء التأكد من المدخلات (الاسم)']);
        }

        if (!is_null($request->fb)) {
            if (strpos($request->fb, 'https://www.facebook.com/') === false) {
                return back()->withErrors(['برجاء التأكد من رابط الفيس بوك']);
            }
        }

        if (preg_match($specail_for_mobile, $request->mobile)) {
            return back()->withErrors(['برجاء التأكد من المدخلات (الموبايل)']);
        }

        $country = Country::find($request->country_id);
        if (!$country) {
            return back()->withErrors(['برجاء اختيار دولة صحيحة']);
        }

        $governorateId = $request->governorate_id;
        $cityId = $request->city_id;

        // For non-Egypt countries, ensure single state and single city exist
        if ((int)$request->country_id !== 59) {
            $state = State::where('country_id', $request->country_id)->first();
            if (!$state) {
                $state = State::create([
                    'country_id' => $country->id,
                    'name' => $country->name_ar ?: ($country->name_en ?: 'دولة'),
                    'name_en' => $country->name_en ?: ($country->name_ar ?: 'Country'),
                ]);
            }
            $governorateId = $state->id;

            $city = City::where('country_id', $request->country_id)->first();
            if (!$city) {
                $city = City::create([
                    'country_id' => $country->id,
                    'state_id' => $state->id,
                    'name_ar' => $country->name_ar ?: ($country->name_en ?: 'دولة'),
                    'name_en' => $country->name_en ?: ($country->name_ar ?: 'Country'),
                ]);
            }
            $cityId = $city->id;
        } else {
            // For Egypt, ensure governorate and city are set
            if (!$governorateId && $cityId) {
                $cityObj = City::find($cityId);
                $governorateId = $cityObj ? ($cityObj->state_id ?: 1) : 1;
            } elseif ($governorateId && !$cityId) {
                $cityObj = City::where('country_id', 59)->where('state_id', $governorateId)->first();
                $cityId = $cityObj ? $cityObj->id : 3934;
            }
        }

        if (Follower::where('mobile', $request->mobile)->exists()) {
            return back()->withErrors(['لا يمكن تسجيل الموبايل اكثر من مرة']);
        }

        Follower::create([
            'fullname' => $request->fullname,
            'mobile' => $request->mobile,
            'age' => $request->age,
            'fb' => $request->fb,
            'country_id' => $request->country_id,
            'governorate_id' => $governorateId,
            'city_id' => $cityId,
            'buyed' => 0,
        ]);

        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return redirect()->back();
    }
}
