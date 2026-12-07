<?php

namespace App\Http\Controllers\Admin;

use App\Entities\Country;
use App\Entities\CountryGroup;
use App\Entities\Currency;
use App\Http\Controllers\Controller;
use App\Services\CountryGroupService;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryGroupManagementController extends Controller
{
    protected $countryGroupService;
    protected $currencyService;

    public function __construct(CountryGroupService $countryGroupService, CurrencyService $currencyService)
    {
        $this->countryGroupService = $countryGroupService;
        $this->currencyService = $currencyService;
    }

    /**
     * List all country groups with overview statistics.
     */
    public function index()
    {
        $groups = CountryGroup::with(['currency', 'walletCurrency', 'activeCommissionPlan'])
            ->withCount(['countries', 'users'])
            ->orderBy('sort_order', 'asc')
            ->get();

        $totalCountries = Country::count();
        $assignedCountries = Country::whereNotNull('country_group_id')->count();
        $totalUsers = DB::table('users')->count();

        return view('system.country_groups.index', compact('groups', 'totalCountries', 'assignedCountries', 'totalUsers'));
    }

    /**
     * Show form to create a new country group.
     */
    public function create()
    {
        $currencies = $this->currencyService->getActiveCurrencies();
        return view('system.country_groups.create', compact('currencies'));
    }

    /**
     * Store a new country group.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name_ar' => 'required|string|max:150',
            'name_en' => 'required|string|max:150',
            'code' => 'required|string|max:50|unique:country_groups,code',
            'currency_id' => 'required|exists:currencies,id',
            'wallet_currency_id' => 'nullable|exists:currencies,id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
            'registration_open' => 'nullable|boolean',
            'require_voice_recording' => 'nullable|boolean',
            'require_contract_upload' => 'nullable|boolean',
            'amount_decimal_places' => 'required|integer|min:0|max:4',
            'sort_order' => 'required|integer|min:0',
            'admin_notes' => 'nullable|string',
        ]);

        $currency = Currency::findOrFail($data['currency_id']);
        $data['currency_code'] = $currency->code;

        if (!empty($data['wallet_currency_id'])) {
            $walletCurrency = Currency::findOrFail($data['wallet_currency_id']);
            $data['wallet_currency_code'] = $walletCurrency->code;
        } else {
            $data['wallet_currency_id'] = $currency->id;
            $data['wallet_currency_code'] = $currency->code;
        }

        $data['is_active'] = $request->has('is_active');
        $data['registration_open'] = $request->has('registration_open');
        $data['require_voice_recording'] = $request->has('require_voice_recording');
        $data['require_contract_upload'] = $request->has('require_contract_upload');

        $group = $this->countryGroupService->createGroup($data, auth()->id());

        return redirect()->route('admin.country_groups.index')
            ->with('flash_message', __('lang.saved_successfully'));
    }

    /**
     * Show form to edit an existing country group.
     */
    public function edit($id)
    {
        $group = CountryGroup::with(['countries'])->findOrFail($id);
        $currencies = $this->currencyService->getActiveCurrencies();
        return view('system.country_groups.edit', compact('group', 'currencies'));
    }

    /**
     * Update an existing country group.
     */
    public function update(Request $request, $id)
    {
        $group = CountryGroup::findOrFail($id);

        $data = $request->validate([
            'name_ar' => 'required|string|max:150',
            'name_en' => 'required|string|max:150',
            'code' => 'required|string|max:50|unique:country_groups,code,' . $group->id,
            'currency_id' => 'required|exists:currencies,id',
            'wallet_currency_id' => 'nullable|exists:currencies,id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
            'registration_open' => 'nullable|boolean',
            'require_voice_recording' => 'nullable|boolean',
            'require_contract_upload' => 'nullable|boolean',
            'amount_decimal_places' => 'required|integer|min:0|max:4',
            'sort_order' => 'required|integer|min:0',
            'admin_notes' => 'nullable|string',
        ]);

        $currency = Currency::findOrFail($data['currency_id']);
        $data['currency_code'] = $currency->code;

        if (!empty($data['wallet_currency_id'])) {
            $walletCurrency = Currency::findOrFail($data['wallet_currency_id']);
            $data['wallet_currency_code'] = $walletCurrency->code;
        } else {
            $data['wallet_currency_id'] = $currency->id;
            $data['wallet_currency_code'] = $currency->code;
        }

        $data['is_active'] = $request->has('is_active');
        $data['registration_open'] = $request->has('registration_open');
        $data['require_voice_recording'] = $request->has('require_voice_recording');
        $data['require_contract_upload'] = $request->has('require_contract_upload');

        $this->countryGroupService->updateGroup($group, $data, auth()->id());

        return redirect()->route('admin.country_groups.index')
            ->with('flash_message', __('lang.updated_successfully'));
    }

    /**
     * Manage countries and their group assignment.
     */
    public function countries(Request $request)
    {
        $groups = $this->countryGroupService->getAllGroups();

        $query = Country::with(['countryGroup', 'localCurrency']);

        if ($request->filled('group_id')) {
            if ($request->group_id === 'none') {
                $query->whereNull('country_group_id');
            } else {
                $query->where('country_group_id', $request->group_id);
            }
        }

        if ($request->filled('search')) {
            $s = '%' . $request->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name_ar', 'like', $s)
                  ->orWhere('name_en', 'like', $s)
                  ->orWhere('code', 'like', $s)
                  ->orWhere('iso2', 'like', $s);
            });
        }

        $countries = $query->orderBy('sort_order', 'asc')->get();

        return view('system.country_groups.countries', compact('countries', 'groups'));
    }

    /**
     * Assign country to group and update market status.
     */
    public function updateCountry(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $request->validate([
            'country_group_id' => 'nullable|exists:country_groups,id',
            'iso2' => 'nullable|string|max:2',
            'iso3' => 'nullable|string|max:3',
            'phone_prefix' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:60',
            'sort_order' => 'nullable|integer',
        ]);

        $country->country_group_id = $request->country_group_id ?: null;
        if ($request->filled('iso2')) $country->iso2 = strtoupper($request->iso2);
        if ($request->filled('iso3')) $country->iso3 = strtoupper($request->iso3);
        if ($request->filled('phone_prefix')) $country->phone_prefix = $request->phone_prefix;
        if ($request->filled('timezone')) $country->timezone = $request->timezone;
        if ($request->has('sort_order')) $country->sort_order = (int)$request->sort_order;

        $country->is_market_active = $request->has('is_market_active');
        $country->registration_open = $request->has('registration_open');
        $country->save();

        $this->countryGroupService->clearCache();

        return redirect()->back()->with('flash_message', __('lang.updated_successfully'));
    }
}
