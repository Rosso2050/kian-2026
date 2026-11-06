<?php

namespace App\Http\Controllers\Admin;

use App\Entities\CommissionPlan;
use App\Entities\CountryGroup;
use App\Http\Controllers\Controller;
use App\Services\CommissionPlanService;
use App\Services\CountryGroupService;
use Illuminate\Http\Request;

class CommissionPlanManagementController extends Controller
{
    protected $commissionPlanService;
    protected $countryGroupService;

    public function __construct(CommissionPlanService $commissionPlanService, CountryGroupService $countryGroupService)
    {
        $this->commissionPlanService = $commissionPlanService;
        $this->countryGroupService = $countryGroupService;
    }

    /**
     * List all commission plans, optionally filtered by country group.
     */
    public function index(Request $request)
    {
        $groups = $this->countryGroupService->getAllGroups();

        $query = CommissionPlan::with('countryGroup');

        if ($request->filled('group_id')) {
            $query->where('country_group_id', $request->group_id);
        }

        $plans = $query->orderBy('country_group_id', 'asc')
            ->orderByRaw("FIELD(status, 'active', 'draft', 'archived')")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('system.commission_plans.index', compact('plans', 'groups'));
    }

    /**
     * Show form to create a new commission plan.
     */
    public function create(Request $request)
    {
        $groups = $this->countryGroupService->getAllGroups();
        $selectedGroupId = $request->get('group_id');
        $cloneFromId = $request->get('clone_from');

        $clonePlan = $cloneFromId ? CommissionPlan::find($cloneFromId) : null;

        return view('system.commission_plans.create', compact('groups', 'selectedGroupId', 'clonePlan'));
    }

    /**
     * Store a new commission plan.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'country_group_id' => 'required|exists:country_groups,id',
            'name' => 'required|string|max:150',
            'version_tag' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            // Direct commission
            'direct_commission_type' => 'required|in:fixed_amount,percentage',
            'direct_commission_fixed_amount' => 'required_if:direct_commission_type,fixed_amount|numeric|min:0',
            'direct_commission_percent' => 'required_if:direct_commission_type,percentage|numeric|min:0|max:100',
            'honour_product_cashback_override' => 'nullable|boolean',
            // Binary commission
            'bv_per_check' => 'required|integer|min:1',
            'binary_default_check_amount' => 'required|numeric|min:0',
            'binary_new_member_check_amount' => 'required|numeric|min:0',
            'binary_new_member_months' => 'required|integer|min:1|max:12',
            'binary_station_2_condition' => 'nullable|numeric|min:0',
            'binary_station_2_check_amount' => 'nullable|numeric|min:0',
            'binary_station_3_condition' => 'nullable|numeric|min:0',
            'binary_station_3_check_amount' => 'nullable|numeric|min:0',
            'binary_station_4_condition' => 'nullable|numeric|min:0',
            'binary_station_4_check_amount' => 'nullable|numeric|min:0',
            'binary_station_5_condition' => 'nullable|numeric|min:0',
            'binary_station_5_check_amount' => 'nullable|numeric|min:0',
            // Annual renewal
            'annual_renewal_fee_per_node' => 'required|numeric|min:0',
            'status' => 'required|in:draft,active',
        ]);

        // Convert percentage e.g. 50 -> 0.5 for internal decimal fraction storage
        if ($data['direct_commission_type'] === 'percentage') {
            $rawPercent = (float)$data['direct_commission_percent'];
            $data['direct_commission_percent'] = $rawPercent > 1 ? ($rawPercent / 100.0) : $rawPercent;
        } else {
            $data['direct_commission_percent'] = 0.5;
        }

        $data['honour_product_cashback_override'] = $request->has('honour_product_cashback_override');

        $statusToSet = $data['status'];
        $data['status'] = 'draft'; // Create first as draft

        $plan = $this->commissionPlanService->createPlan((int)$data['country_group_id'], $data, auth()->id());

        if ($statusToSet === 'active') {
            $this->commissionPlanService->activatePlan($plan->id, auth()->id());
        }

        return redirect()->route('admin.commission_plans.index', ['group_id' => $plan->country_group_id])
            ->with('flash_message', __('lang.saved_successfully'));
    }

    /**
     * Show form to edit an existing commission plan.
     */
    public function edit($id)
    {
        $plan = CommissionPlan::with('countryGroup')->findOrFail($id);
        $groups = $this->countryGroupService->getAllGroups();

        return view('system.commission_plans.edit', compact('plan', 'groups'));
    }

    /**
     * Update an existing commission plan.
     */
    public function update(Request $request, $id)
    {
        $plan = CommissionPlan::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'version_tag' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            // Direct commission
            'direct_commission_type' => 'required|in:fixed_amount,percentage',
            'direct_commission_fixed_amount' => 'required_if:direct_commission_type,fixed_amount|numeric|min:0',
            'direct_commission_percent' => 'required_if:direct_commission_type,percentage|numeric|min:0|max:100',
            'honour_product_cashback_override' => 'nullable|boolean',
            // Binary commission
            'bv_per_check' => 'required|integer|min:1',
            'binary_default_check_amount' => 'required|numeric|min:0',
            'binary_new_member_check_amount' => 'required|numeric|min:0',
            'binary_new_member_months' => 'required|integer|min:1|max:12',
            'binary_station_2_condition' => 'nullable|numeric|min:0',
            'binary_station_2_check_amount' => 'nullable|numeric|min:0',
            'binary_station_3_condition' => 'nullable|numeric|min:0',
            'binary_station_3_check_amount' => 'nullable|numeric|min:0',
            'binary_station_4_condition' => 'nullable|numeric|min:0',
            'binary_station_4_check_amount' => 'nullable|numeric|min:0',
            'binary_station_5_condition' => 'nullable|numeric|min:0',
            'binary_station_5_check_amount' => 'nullable|numeric|min:0',
            // Annual renewal
            'annual_renewal_fee_per_node' => 'required|numeric|min:0',
        ]);

        if ($data['direct_commission_type'] === 'percentage') {
            $rawPercent = (float)$data['direct_commission_percent'];
            $data['direct_commission_percent'] = $rawPercent > 1 ? ($rawPercent / 100.0) : $rawPercent;
        }

        $data['honour_product_cashback_override'] = $request->has('honour_product_cashback_override');

        $plan->update($data);

        return redirect()->route('admin.commission_plans.index', ['group_id' => $plan->country_group_id])
            ->with('flash_message', __('lang.updated_successfully'));
    }

    /**
     * Activate a plan for its country group.
     */
    public function activate($id)
    {
        $plan = $this->commissionPlanService->activatePlan($id, auth()->id());

        return redirect()->back()
            ->with('flash_message', "تم تفعيل خطة العمولات [{$plan->name}] لمجموعة [{$plan->countryGroup->name_ar}] بنجاح.");
    }
}
