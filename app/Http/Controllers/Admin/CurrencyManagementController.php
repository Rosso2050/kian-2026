<?php

namespace App\Http\Controllers\Admin;

use App\Entities\Currency;
use App\Entities\CurrencyExchangeRateHistory;
use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CurrencyManagementController extends Controller
{
    protected $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }

    /**
     * List all currencies with current exchange rates and status.
     */
    public function index()
    {
        $currencies = Currency::withCount(['countryGroups'])
            ->orderBy('id', 'asc')
            ->get();

        return view('system.currencies.index', compact('currencies'));
    }

    /**
     * Show form to create a new currency.
     */
    public function create()
    {
        return view('system.currencies.create');
    }

    /**
     * Store a new currency.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|size:3|unique:currencies,code',
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
            'symbol' => 'nullable|string|max:20',
            'symbol_position' => 'required|in:before,after',
            'decimal_places' => 'required|integer|min:0|max:4',
            'exchange_rate_to_egp' => 'required|numeric|min:0.000001',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->has('is_active');
        $data['is_base'] = ($data['code'] === 'EGP');
        $data['rate_updated_at'] = now();

        $currency = Currency::create($data);

        // Record initial exchange rate history
        CurrencyExchangeRateHistory::create([
            'currency_id' => $currency->id,
            'currency_code' => $currency->code,
            'rate_to_egp' => $currency->exchange_rate_to_egp,
            'recorded_by' => auth()->id(),
            'notes' => 'Initial creation',
            'effective_from' => now(),
        ]);

        $this->currencyService->clearCache();

        return redirect()->route('admin.currencies.index')
            ->with('flash_message', __('lang.saved_successfully'));
    }

    /**
     * Show form to edit an existing currency.
     */
    public function edit($id)
    {
        $currency = Currency::findOrFail($id);
        return view('system.currencies.edit', compact('currency'));
    }

    /**
     * Update currency properties.
     */
    public function update(Request $request, $id)
    {
        $currency = Currency::findOrFail($id);

        $data = $request->validate([
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
            'symbol' => 'nullable|string|max:20',
            'symbol_position' => 'required|in:before,after',
            'decimal_places' => 'required|integer|min:0|max:4',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');
        $currency->update($data);

        $this->currencyService->clearCache();

        return redirect()->route('admin.currencies.index')
            ->with('flash_message', __('lang.updated_successfully'));
    }

    /**
     * Update exchange rate for a currency.
     */
    public function updateRate(Request $request, $id)
    {
        $request->validate([
            'exchange_rate_to_egp' => 'required|numeric|min:0.000001',
            'notes' => 'nullable|string|max:500',
        ]);

        $currency = Currency::findOrFail($id);

        if ($currency->is_base) {
            return redirect()->back()->withErrors(['لا يمكن تعديل سعر صرف العملة الأساسية (الجنيه المصري = 1.0)']);
        }

        $this->currencyService->updateExchangeRate(
            $currency,
            (float) $request->exchange_rate_to_egp,
            $request->notes,
            auth()->id()
        );

        return redirect()->back()->with('flash_message', 'تم تحديث سعر الصرف وتسجيل الحركة في السجل المالي بنجاح.');
    }

    /**
     * View exchange rate change history for a currency.
     */
    public function rateHistory($id)
    {
        $currency = Currency::findOrFail($id);
        $history = CurrencyExchangeRateHistory::with('recordedBy')
            ->where('currency_id', $currency->id)
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('system.currencies.history', compact('currency', 'history'));
    }
}
