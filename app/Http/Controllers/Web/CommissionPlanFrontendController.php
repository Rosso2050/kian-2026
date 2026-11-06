<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CommissionPlanService;
use App\Services\CountryGroupService;
use Illuminate\Support\Facades\Auth;

class CommissionPlanFrontendController extends Controller
{
    protected $commissionPlanService;
    protected $countryGroupService;

    public function __construct(CommissionPlanService $commissionPlanService, CountryGroupService $countryGroupService)
    {
        $this->commissionPlanService = $commissionPlanService;
        $this->countryGroupService = $countryGroupService;
    }

    /**
     * Display member's active commission plan details.
     */
    public function show()
    {
        $user = Auth::user();
        $group = $this->countryGroupService->getUserCountryGroup($user);
        $plan = $this->commissionPlanService->getActivePlanForUser($user);
        $binaryDetails = $this->commissionPlanService->getBinaryCheckDetails($user);
        $annualFee = $this->commissionPlanService->getAnnualRenewalFee($user);

        return view('site.commission_plan.show', compact('user', 'group', 'plan', 'binaryDetails', 'annualFee'));
    }
}
