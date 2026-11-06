<?php

namespace App\Http\Controllers\Admin;

use App\Entities\CountryGroup;
use App\Entities\User;
use App\Entities\UserCountryGroupHistory;
use App\Http\Controllers\Controller;
use App\Services\CountryGroupService;
use Illuminate\Http\Request;

class UserGroupTransferManagementController extends Controller
{
    protected $countryGroupService;

    public function __construct(CountryGroupService $countryGroupService)
    {
        $this->countryGroupService = $countryGroupService;
    }

    /**
     * Search and view user country group context and transfer history.
     */
    public function index(Request $request)
    {
        $groups = $this->countryGroupService->getAllGroups();
        $selectedUser = null;
        $history = collect();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $selectedUser = User::with(['countryGroup', 'country'])
                ->where('id', $s)
                ->orWhere('ref_id', $s)
                ->orWhere('email', $s)
                ->orWhere('mobile', $s)
                ->orWhere('national_id', $s)
                ->first();

            if ($selectedUser) {
                $history = UserCountryGroupHistory::with(['oldCountryGroup', 'newCountryGroup', 'admin'])
                    ->where('user_id', $selectedUser->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            }
        }

        // Recent transfers list
        $recentTransfers = UserCountryGroupHistory::with(['user', 'oldCountryGroup', 'newCountryGroup', 'admin'])
            ->orderBy('created_at', 'desc')
            ->limit(15)
            ->get();

        return view('system.country_groups.transfers', compact('groups', 'selectedUser', 'history', 'recentTransfers'));
    }

    /**
     * Transfer a user to a new country group.
     */
    public function transfer(Request $request, $userId)
    {
        $request->validate([
            'new_country_group_id' => 'required|exists:country_groups,id',
            'reason' => 'required|string|min:5|max:500',
        ]);

        $user = User::findOrFail($userId);
        $newGroup = CountryGroup::findOrFail($request->new_country_group_id);

        if ($user->country_group_id == $newGroup->id) {
            return redirect()->back()->withErrors(['المستخدم ينتمي بالفعل إلى هذه المجموعة.']);
        }

        $this->countryGroupService->transferUserToGroup(
            $user,
            $newGroup,
            $request->reason,
            'admin',
            auth()->id()
        );

        return redirect()->route('admin.user_transfers.index', ['search' => $user->id])
            ->with('flash_message', "تم نقل العضو [{$user->fullname}] إلى [{$newGroup->name_ar}] وتسجيل العملية في سجل التدقيق بنجاح.");
    }
}
