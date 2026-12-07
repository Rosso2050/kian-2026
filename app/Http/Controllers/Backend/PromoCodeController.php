<?php

namespace App\Http\Controllers\Backend;

use App\Entities\Category;
use App\Entities\CountryGroup;
use App\Entities\PromoCode;
use App\Entities\PromoCodeUsage;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PromoCodeController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    /**
     * Display a listing of promo codes.
     */
    public function index(Request $request)
    {
        $query = PromoCode::query()->with(['countryGroup'])->withCount('usages')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->filled('country_group_id')) {
            if ($request->country_group_id === 'global') {
                $query->whereNull('country_group_id');
            } else {
                $query->where('country_group_id', (int)$request->country_group_id);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', (int)$request->status);
        }

        if ($request->filled('is_featured')) {
            $query->where('is_featured', (int)$request->is_featured);
        }

        if ($request->filled('discount_type')) {
            $query->where('discount_type', $request->discount_type);
        }

        $promoCodes = $query->paginate(20)->appends($request->query());

        $countryGroups = CountryGroup::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        $stats = [
            'total' => PromoCode::count(),
            'active' => PromoCode::where('status', 1)->count(),
            'featured' => PromoCode::where('status', 1)->where('is_featured', 1)->count(),
            'expired' => PromoCode::where('end_date', '<', Carbon::now())->count(),
            'total_usages' => PromoCodeUsage::count(),
            'total_discount' => (float)PromoCodeUsage::sum('discount_amount'),
        ];

        return view('system.promo_codes.index', compact('promoCodes', 'stats', 'countryGroups'));
    }

    /**
     * Show form for creating a new promo code.
     */
    public function create()
    {
        $categories = Category::all();
        $countryGroups = CountryGroup::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $paymentMethods = [
            'all' => 'جميع طرق الدفع',
            'ec' => 'رصيد المحفظة الإلكترونية (EC)',
            'pc' => 'رصيد المشتريات (PC)',
            'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
            'coupon' => 'كوبونات المتجر',
        ];

        return view('system.promo_codes.create', compact('categories', 'paymentMethods', 'countryGroups'));
    }

    /**
     * Store a newly created promo code.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|string|max:50|unique:promo_codes,code',
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'country_group_id' => 'nullable|exists:country_groups,id',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'max_discount' => 'nullable|numeric|min:0',
            'min_order_total' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'payment_methods' => 'nullable|array',
            'category_scope' => 'required|in:all,specific',
            'category_ids' => 'nullable|array',
            'is_featured' => 'nullable|boolean',
            'featured_badge' => 'nullable|string|max:100',
            'status' => 'nullable|boolean',
        ]);

        $code = strtoupper(trim(preg_replace('/\s+/', '', $request->code)));

        $paymentMethods = $request->input('payment_methods', ['all']);
        if (empty($paymentMethods) || in_array('all', $paymentMethods, true)) {
            $paymentMethods = ['all'];
        }

        $categoryScope = $request->input('category_scope', 'all');
        $categoryIds = null;
        if ($categoryScope === 'specific') {
            $categoryIds = array_map('intval', (array)$request->input('category_ids', []));
            if (empty($categoryIds)) {
                $categoryScope = 'all';
                $categoryIds = null;
            }
        }

        $countryGroupId = $request->filled('country_group_id') ? (int)$request->country_group_id : null;

        $promo = PromoCode::create([
            'code' => $code,
            'title' => $request->title,
            'description' => $request->description,
            'country_group_id' => $countryGroupId,
            'discount_type' => $request->discount_type,
            'discount_value' => (float)$request->discount_value,
            'max_discount' => $request->filled('max_discount') ? (float)$request->max_discount : null,
            'min_order_total' => $request->filled('min_order_total') ? (float)$request->min_order_total : 0,
            'start_date' => $request->filled('start_date') ? Carbon::parse($request->start_date) : null,
            'end_date' => $request->filled('end_date') ? Carbon::parse($request->end_date) : null,
            'usage_limit' => $request->filled('usage_limit') ? (int)$request->usage_limit : null,
            'usage_limit_per_user' => $request->filled('usage_limit_per_user') ? (int)$request->usage_limit_per_user : 1,
            'payment_methods' => $paymentMethods,
            'category_scope' => $categoryScope,
            'category_ids' => $categoryIds,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
            'featured_badge' => $request->featured_badge ?: ($request->has('is_featured') ? 'عرض خاص ومميز' : null),
            'status' => $request->has('status') ? 1 : ($request->status === '0' ? 0 : 1),
            'created_by' => Auth::id(),
        ]);

        Session::flash('flash_message', 'تم إنشاء كود الخصم (' . $promo->code . ') بنجاح!');
        return redirect()->route('admin.promo_codes.index');
    }

    /**
     * Show form for editing the promo code.
     */
    public function edit($id)
    {
        $promo = PromoCode::findOrFail($id);
        $categories = Category::all();
        $countryGroups = CountryGroup::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $paymentMethods = [
            'all' => 'جميع طرق الدفع',
            'ec' => 'رصيد المحفظة الإلكترونية (EC)',
            'pc' => 'رصيد المشتريات (PC)',
            'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
            'coupon' => 'كوبونات المتجر',
        ];

        return view('system.promo_codes.edit', compact('promo', 'categories', 'paymentMethods', 'countryGroups'));
    }

    /**
     * Update the promo code.
     */
    public function update(Request $request, $id)
    {
        $promo = PromoCode::findOrFail($id);

        $this->validate($request, [
            'code' => 'required|string|max:50|unique:promo_codes,code,' . $promo->id,
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'country_group_id' => 'nullable|exists:country_groups,id',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'max_discount' => 'nullable|numeric|min:0',
            'min_order_total' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'payment_methods' => 'nullable|array',
            'category_scope' => 'required|in:all,specific',
            'category_ids' => 'nullable|array',
            'is_featured' => 'nullable|boolean',
            'featured_badge' => 'nullable|string|max:100',
            'status' => 'nullable|boolean',
        ]);

        $code = strtoupper(trim(preg_replace('/\s+/', '', $request->code)));

        $paymentMethods = $request->input('payment_methods', ['all']);
        if (empty($paymentMethods) || in_array('all', $paymentMethods, true)) {
            $paymentMethods = ['all'];
        }

        $categoryScope = $request->input('category_scope', 'all');
        $categoryIds = null;
        if ($categoryScope === 'specific') {
            $categoryIds = array_map('intval', (array)$request->input('category_ids', []));
            if (empty($categoryIds)) {
                $categoryScope = 'all';
                $categoryIds = null;
            }
        }

        $countryGroupId = $request->filled('country_group_id') ? (int)$request->country_group_id : null;

        $promo->update([
            'code' => $code,
            'title' => $request->title,
            'description' => $request->description,
            'country_group_id' => $countryGroupId,
            'discount_type' => $request->discount_type,
            'discount_value' => (float)$request->discount_value,
            'max_discount' => $request->filled('max_discount') ? (float)$request->max_discount : null,
            'min_order_total' => $request->filled('min_order_total') ? (float)$request->min_order_total : 0,
            'start_date' => $request->filled('start_date') ? Carbon::parse($request->start_date) : null,
            'end_date' => $request->filled('end_date') ? Carbon::parse($request->end_date) : null,
            'usage_limit' => $request->filled('usage_limit') ? (int)$request->usage_limit : null,
            'usage_limit_per_user' => $request->filled('usage_limit_per_user') ? (int)$request->usage_limit_per_user : 1,
            'payment_methods' => $paymentMethods,
            'category_scope' => $categoryScope,
            'category_ids' => $categoryIds,
            'is_featured' => $request->has('is_featured') ? 1 : 0,
            'featured_badge' => $request->featured_badge ?: ($request->has('is_featured') ? 'عرض خاص ومميز' : null),
            'status' => $request->has('status') ? 1 : 0,
        ]);

        Session::flash('flash_message', 'تم تحديث بيانات كود الخصم (' . $promo->code . ') بنجاح!');
        return redirect()->route('admin.promo_codes.index');
    }

    /**
     * Soft delete a promo code.
     */
    public function destroy($id)
    {
        $promo = PromoCode::findOrFail($id);
        $code = $promo->code;
        $promo->delete();

        Session::flash('flash_message', 'تم حذف كود الخصم (' . $code . ') بنجاح!');
        return back();
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus($id)
    {
        $promo = PromoCode::findOrFail($id);
        $promo->status = $promo->status ? 0 : 1;
        $promo->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $promo->status,
                'message' => $promo->status ? 'تم تفعيل كود الخصم بنجاح' : 'تم تعطيل كود الخصم بنجاح'
            ]);
        }

        Session::flash('flash_message', $promo->status ? 'تم تفعيل كود الخصم بنجاح' : 'تم تعطيل كود الخصم بنجاح');
        return back();
    }

    /**
     * Toggle featured banner status on homepage.
     */
    public function toggleFeatured($id)
    {
        $promo = PromoCode::findOrFail($id);
        $promo->is_featured = $promo->is_featured ? 0 : 1;
        $promo->save();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_featured' => $promo->is_featured,
                'message' => $promo->is_featured ? 'تم تمييز كود الخصم ونشره في الصفحة الرئيسية' : 'تم إزالة التمييز من الصفحة الرئيسية'
            ]);
        }

        Session::flash('flash_message', $promo->is_featured ? 'تم تمييز كود الخصم ونشره في الصفحة الرئيسية' : 'تم إزالة التمييز من الصفحة الرئيسية');
        return back();
    }

    /**
     * Comprehensive report of all promo codes and all their usages.
     */
    public function report(Request $request)
    {
        $query = PromoCodeUsage::query()
            ->with(['promoCode', 'countryGroup', 'order', 'user'])
            ->latest();

        // Filter by country group
        if ($request->filled('country_group_id')) {
            $query->where('country_group_id', (int)$request->country_group_id);
        }

        // Filter by specific promo code
        if ($request->filled('promo_code_id')) {
            $query->where('promo_code_id', (int)$request->promo_code_id);
        }

        // Filter by promo code text
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . trim($request->code) . '%');
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by user or order
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('ref_id', 'like', "%{$search}%")
                         ->orWhere('fullname', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%");
                  })
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('public_id', 'like', "%{$search}%")
                         ->orWhere('id', $search);
                  });
            });
        }

        // Clone query for totals
        $totalsQuery = clone $query;
        $totalDiscountSum = (float)$totalsQuery->sum('discount_amount');
        $totalOrdersSum = (float)$totalsQuery->sum('order_total_before');
        $totalAfterSum = (float)$totalsQuery->sum('order_total_after');
        $totalCount = $totalsQuery->count();

        $usages = $query->paginate(25)->appends($request->query());

        $allPromoCodes = PromoCode::withTrashed()->orderBy('code')->get(['id', 'code', 'title']);
        $countryGroups = CountryGroup::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        $paymentMethods = [
            'ec' => 'رصيد المحفظة الإلكترونية (EC)',
            'pc' => 'رصيد المشتريات (PC)',
            'fawaterk' => 'الدفع الإلكتروني (فواتيرك)',
            'coupon' => 'كوبونات المتجر',
        ];

        return view('system.promo_codes.report', compact(
            'usages',
            'allPromoCodes',
            'countryGroups',
            'paymentMethods',
            'totalDiscountSum',
            'totalOrdersSum',
            'totalAfterSum',
            'totalCount'
        ));
    }

    /**
     * Export usages report to CSV.
     */
    public function exportReport(Request $request)
    {
        $query = PromoCodeUsage::query()
            ->with(['promoCode', 'countryGroup', 'order', 'user'])
            ->latest();

        if ($request->filled('country_group_id')) {
            $query->where('country_group_id', (int)$request->country_group_id);
        }
        if ($request->filled('promo_code_id')) {
            $query->where('promo_code_id', (int)$request->promo_code_id);
        }
        if ($request->filled('code')) {
            $query->where('code', 'like', '%' . trim($request->code) . '%');
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('ref_id', 'like', "%{$search}%")
                         ->orWhere('fullname', 'like', "%{$search}%")
                         ->orWhere('mobile', 'like', "%{$search}%");
                  })
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('public_id', 'like', "%{$search}%")
                         ->orWhere('id', $search);
                  });
            });
        }

        $usages = $query->get();

        $filename = 'promo_codes_report_' . date('Y-m-d_H-i') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($usages) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM for proper Arabic Excel display
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                '#',
                'كود الخصم',
                'عنوان العرض',
                'مجموعة الدول',
                'رقم الأوردر',
                'كود العضو',
                'اسم العضو',
                'رقم الهاتف',
                'طريقة الدفع',
                'إجمالي الأوردر قبل الخصم',
                'قيمة الخصم',
                'الإجمالي بعد الخصم',
                'تاريخ وساعة الاستخدام',
            ]);

            foreach ($usages as $usage) {
                $groupName = $usage->countryGroup ? $usage->countryGroup->name_ar : ($usage->promoCode && $usage->promoCode->countryGroup ? $usage->promoCode->countryGroup->name_ar : 'عام');
                fputcsv($file, [
                    $usage->id,
                    $usage->code,
                    $usage->promoCode ? $usage->promoCode->title : '-',
                    $groupName,
                    $usage->order ? ($usage->order->public_id ?: $usage->order->id) : '-',
                    $usage->user ? $usage->user->ref_id : '-',
                    $usage->user ? $usage->user->fullname : '-',
                    $usage->user ? $usage->user->mobile : '-',
                    $usage->payment_method_label,
                    number_format($usage->order_total_before, 2),
                    number_format($usage->discount_amount, 2),
                    number_format($usage->order_total_after, 2),
                    $usage->created_at ? $usage->created_at->format('Y-m-d H:i') : '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
