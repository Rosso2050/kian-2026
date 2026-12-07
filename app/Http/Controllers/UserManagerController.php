<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;

use App\Entities\NodeBvHistory;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserNode;
use App\Entities\UserVoiceRecording;
use App\Events\NodeActivated;
use App\Repositories\NodeBvHistoryRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\UserNodeRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class UserManagerController extends Controller
{
    protected $user;
    protected $userNode;
    protected $bvHistory;
    protected $trans;

    public function __construct(
        UserRepository $userRepository,
        NodeBvHistoryRepository $nodeBvHistoryRepository,
        UserNodeRepository $userNodeRepository,
        TransactionRepository $transactionRepository
    )
    {
        $this->user = $userRepository;
        $this->userNode = $userNodeRepository;
        $this->bvHistory = $nodeBvHistoryRepository;
        $this->trans = $transactionRepository;
    }

    public function block($id, $block)
    {
        $user = User::findorfail($id);
        if (!in_array($block, [0, 1])) {
            return back()->withErrors([__('lang.error')]);
        }
        $user->update(['block' => $block]);
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();

    }

    public function index(Request $request)
    {


        if ($request->has('search') && $request->has('searchFields'))
            $users = $this->user->with(['nodes' => function ($q) {
                $q->where('active', '>', 0);
            }, 'old', 'primaryNode'])
                ->scopeQuery(function ($q) {
                    return $q->where(function ($qq) {
                        $qq->whereNull('block')->orWhere('block', '!=', 1);
                    });
                })
                ->orderBy('created_at', 'desc')->paginate(100);
        else // return empty set
        {
            $users = User::with('primaryNode')
                ->where(function ($q) {
                    $q->whereNull('block')->orWhere('block', '!=', 1);
                })
                ->orderBy('created_at', 'desc')->paginate(100);
        }


        $searchOptions = [
            'ref_id' => 'IR',
            'fullname' => 'Full Name',
            'mobile' => 'Mobile',
            'national_id' => 'National ID',
            'email' => 'E-mail'
        ];

        return view('system.user.index')
            ->with('searchOptions', $searchOptions)
            ->with('users', $users);
    }

    public function transferredUsers(Request $request)
    {
        $searchOptions = [
            'ref_id' => 'IR',
            'fullname' => 'Full Name',
            'mobile' => 'Mobile',
            'national_id' => 'National ID',
            'email' => 'E-mail'
        ];

        $query = User::query()
            ->with([
                'nodes',
                'old',
                'primaryNode',
                'voiceRecording',
                'team',
                'referrer',
                'userAlert',
            ])
            ->whereHas('primaryNode', function ($q) {
                $q->where('active', 6);
            })
            ->where(function ($q) {
                $q->whereNull('block')->orWhere('block', '!=', 1);
            });

        foreach (['fullname', 'ref_id', 'mobile', 'national_id'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, 'LIKE', '%' . trim($request->input($field)) . '%');
            }
        }

        if (
            $request->filled('join_month')
            && preg_match('/^\d{4}-\d{2}$/', $request->join_month)
        ) {
            list($year, $month) = explode('-', $request->join_month);
            $query->whereYear('timestamp', (int) $year)
                ->whereMonth('timestamp', (int) $month);
        }

        if (
            $request->filled('contract_status')
            && isset(UserContractStatus[$request->contract_status])
        ) {
            $contractStatus = (int) $request->contract_status;
            if ($contractStatus === 0) {
                $query->where(function ($q) {
                    $q->whereNull('contract_status')->orWhere('contract_status', 0);
                });
            } else {
                $query->where('contract_status', $contractStatus);
            }
        }

        if ($request->voice_status === 'recorded') {
            $query->whereHas('voiceRecording');
        } elseif ($request->voice_status === 'missing') {
            $query->doesntHave('voiceRecording');
        }

        $users = $query->orderBy('timestamp', 'desc')
            ->paginate(100)
            ->appends($request->query());

        return view('system.user.index', [
            'searchOptions' => $searchOptions,
            'users' => $users,
            'isFreeActivatedPage' => true,
            'pageTitle' => __('lang.transferred_users'),
        ]);
    }

    public function uploadTransferredVoice(Request $request, $userId)
    {
        $request->validate([
            'recording' => 'required|file|max:10240',
        ]);

        $user = User::query()
            ->whereHas('primaryNode', function ($q) {
                $q->where('active', 6);
            })
            ->findOrFail($userId);

        $file = $request->file('recording');
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = [
            'mp3', 'wav', 'ogg', 'oga', 'm4a', 'aac',
            'webm', 'mp4', 'mpeg', 'mpga', 'opus',
        ];

        if (!in_array($extension, $allowedExtensions, true)) {
            return back()->withErrors([
                'recording' => __('lang.transferred_voice_invalid_type'),
            ]);
        }

        $directory = public_path('uploads/voice_recordings');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        if ($user->voiceRecording) {
            $oldFile = $directory . DIRECTORY_SEPARATOR . $user->voiceRecording->file_path;
            if (File::exists($oldFile)) {
                File::delete($oldFile);
            }
            $user->voiceRecording->delete();
        }

        if ($user->archiveVoice) {
            $user->archiveVoice->delete();
        }

        $fileName = 'voice_' . $user->id . '_' . time() . '.' . $extension;
        $file->move($directory, $fileName);

        UserVoiceRecording::create([
            'user_id' => $user->id,
            'file_path' => $fileName,
            'duration' => null,
            'is_visible' => 0,
        ]);

        try {
            send_sms(1, [$user->mobile], 'تم توثيق حسابك فى شركة كيان بواسطة مكالمة هاتفية');
        } catch (\Exception $e) {
            // Recording upload should not fail when the SMS provider is unavailable.
        }

        return back()->with('flash_message', __('lang.transferred_voice_saved'));
    }

    public function blocked(Request $request)
    {
        $query = User::query()
            ->with(['team', 'referrer', 'primaryNode'])
            ->withCount(['activeNodes'])
            ->where('block', 1);

        if ($request->filled('ref_id')) {
            $query->where('ref_id', 'like', '%' . trim($request->ref_id) . '%');
        }
        if ($request->filled('fullname')) {
            $query->where('fullname', 'like', '%' . trim($request->fullname) . '%');
        }
        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . trim($request->mobile) . '%');
        }
        if ($request->filled('national_id')) {
            $query->where('national_id', 'like', '%' . trim($request->national_id) . '%');
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . trim($request->email) . '%');
        }

        $users = $query->orderByDesc('id')->paginate(50)->appends($request->query());

        return view('system.user.blocked', compact('users'));
    }

    public
    function fix_cv($id)
    {
        $user = User::find($id);

        $nodes = $user->nodes;
        foreach ($nodes as $node) {
            $node->recalculateBv();
        }
        \Session::flash('flash_message', __('lang.fixed'));
        return back();
    }

    public
    function draw_activate($id)
    {
        $user = User::findorfail($id);
        $tbody = '';

        $html = '<div class="modal-header">
                <h5 class="modal-title">' . __('lang.activate') . '</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body container">
            <form method="post" action="' . route('users_admin.activate.store') . '">
            ' . csrf_field() . '<input type="hidden" name="user_id" value="' . $id . '">
            <div class="row">
                <div class="col-2">' . __('lang.node') . '</div>
                <div class="col-10"><select name="node_count" class="form-control">
                <option value="1">-- 1 --</option>
                <option value="2">-- 2 --</option>
                <option value="3">-- 3 --</option>
                <option value="4">-- 4 --</option>
                <option value="5">-- 5 --</option>
                <option value="7">-- 7 --</option>
                <option value="8">--8--</option>
                <option value="9">-- 9 --</option>
                <option value="15">-- 15 --</option>
</select></div>
                <div class="col-12"><button type="submit">' . __('lang.submit') . '</button> </div>
            </div>
            </form>
            </div>';
        return json_encode($html);
    }

    public function activate(Request $request)
    {
         ini_set("memory_limit", "-1");
        ini_set('max_execution_time', 900);
        $this->validate($request, [
            'user_id' => 'required|numeric',
            'node_count' => 'required|numeric',
        ]);
        $user = User::findorfail($request->user_id);
        $activationEligibility = $user->checkActivationEligibility();
        if (!$activationEligibility['allowed']) {
            return back()->withErrors([$activationEligibility['reason']]);
        }
        $user_nodes = $user->nodes;
        $activation_id = $user->getTransactionIdByKey('activation');
        $activation = ['cost' => 0, 'package' => 6, 'activation_id' => $activation_id];
        if ($request->node_count == 3) {
            foreach ($user_nodes->where('active', 0)->whereIn('name', [1, 2, 3]) as $item) {
                $activation['node'] = $item;
                $this->node_activate($user, $activation);
            }

        } else {
            bulk_activate($user, $activation, $request->node_count, $user_nodes);
        }


        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }


    public function node_activate($user, $activation)
    {
        $activatedNode = DB::transaction(function () use ($user, $activation) {
            $node = $activation['node'];
            $package = $activation['package'];
            $cost = $activation['cost'];

            // Activate Node
            $node->activate($package);

            $activation_id = $user->getTransactionIdByKey('activation');

            // Deduct Activation Fees
            $this->trans
                ->addTransaction($user->id, 0, 0, $cost, $activation_id, $node->id);


            return $node;
        });
    }

    public function activateNode($user, $node_name, $parent)
    {

    }

    public function profile($id)
    {
        $user = User::findorfail($id);
        return view('system.user.profile', compact('user'));
    }

    public function profile_update(Request $request)
    {
        $this->validate($request, [
            'referrer_id' => 'required|exists:users,id',
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->id,
            'mobile' => 'required|min:9|max:15|unique:users,mobile,' . $request->id,
            'team_id' => 'required|required',
            'gender' => 'required',
            'national_id' => 'required|min:10|max:15|unique:users,national_id,' . $request->id,
            'address' => 'required|min:10|max:150',
            'heir_name' => 'required',
            'heir_relationship' => 'required',
            'photo' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_front' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_back' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
        ]);
        $user = User::find($request->id);
        if ($request->id == ADMINUID && Auth::id() != ADMINUID) {
            return back()->withErrors([__('lang.Access Denied')]);
        }
        if (User::where('ref_id', $request->ref_id)->where('id', '!=', $request->id)->count() > 0) {
            return back()->withErrors([__('lang.IR not Available')]);
        }
        $user->update($request->except(['password', 'pin_code', 'photo', 'nid_front', 'nid_back']));

        $valid = ['jpg', 'jpeg', 'png', 'gif'];
        if ($request->has('photo')) {
            if ($request->has('photo')) {
                $image = $request->file('photo');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_photo = (public_path() . '/users/' . $user->photo);
                    if (file_exists($file_photo)) {
                        \File::delete($file_photo);
                    }
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_photo);
                    $user->photo = $name_photo;
                    $user->save();
                }
            }
        }
        if ($request->has('nid_front')) {
            if ($request->has('nid_front')) {
                $image = $request->file('nid_front');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_nid_front = (public_path() . '/users/' . $user->nid_front);
                    if (file_exists($file_nid_front)) {
                        \File::delete($file_nid_front);
                    }
                    $name_nid_front = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_nid_front);
                    $user->nid_front = $name_nid_front;
                    $user->save();
                }
            }
        }
        if ($request->has('nid_back')) {
            if ($request->has('nid_back')) {
                $image = $request->file('nid_back');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_nid_back = (public_path() . '/users/' . $user->nid_back);
                    if (file_exists($file_nid_back)) {
                        \File::delete($file_nid_back);
                    }
                    $name_nid_back = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_nid_back);
                    $user->nid_back = $name_nid_back;
                    $user->save();
                }
            }
        }
        if (!is_null($request->password)) {
            $user->password = bcrypt($request->password);
        }
        if (!is_null($request->pin_code)) {
            $user->pin = bcrypt($request->pin_code);
        }


        $user->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

   public function show(Request $request, $ref_id = false)
    {
        ini_set('max_execution_time', 0);
        $url = $request->url();
        if (str_contains($url, "/admin/lang.php")) {
            $new_url = str_replace("/admin/lang.php", "/public/index.php", $url);
            return redirect()->to($new_url);
        }

        /** @var User $user */
        $user = $this->user
            ->with('primaryNode')
            ->findByField('ref_id', $ref_id)
            ->first();

        if (!$user)
            throw new \Exception('User not found.');

        $timeline = $this->user->timeline($user);
        $network_stats = collect();

        if ($user
            ->primaryNode) {
            $tree_query = $user
                ->primaryNode
                ->descendantsAndSelf();

            $tree = (clone $tree_query)
                ->limitDepth(5)
                ->get();

            $tree = $tree->each(function ($node) {
                $node->actual_bv = $node->bvLeftRight(false, false, null, true);
            })->toHierarchy();

            $network_stats->total_nodes = $tree_query
                ->count();

            $network_stats->total_users = (clone $tree_query)
                ->where('type', 1)
                ->count();

            $network_stats->total_users_active = (clone $tree_query)
                ->where('type', 1)
                ->where('active', '<>', 0)
                ->count();

            $network_stats->total_nodes_active = (clone $tree_query)
                ->where('active', '<>', 0)
                ->count();

        } else {
            $tree_query = null;
            $tree = collect();
        }

        $nodes_history = collect();

        $user_nodes = $user->nodes->each(function ($node) use ($nodes_history) {
            $node->actual_bv = $node->simulateBvCache();
        });

        $balances = collect();
        $balances->em = $this->trans->balance($user, 'ec');
        $balances->bv = $this->trans->balance($user, 'bv');
        $balances->pc = $this->trans->balance($user, 'pc');
        $balances->holding = Transaction::where('fromId', $user->id)
            ->where('toId', -3)
            ->where('type', 1)
            ->sum('cashAmount');


        $commissions = collect();

        $commissions->cash = $user
            ->checks()
            ->where('cashAmount', '>', 0)
            ->addSelect(['affecting', 'timestamp'])
            ->addSelect(DB::raw('COUNT(1) as check_count'))
            ->addSelect(DB::raw('SUM(cashAmount) as total_value'))
            ->addSelect(DB::raw('DATE(timestamp) as date'))
            ->groupBy(['timestamp', 'affecting'])
            ->take(300)
            ->orderBy('timestamp', 'desc')
            ->get();

        $total_comm = $user
            ->checks()
            ->where('cashAmount', '>', 0)
            ->addSelect(['affecting', 'timestamp'])
            ->addSelect(DB::raw('COUNT(1) as check_count'))
            ->addSelect(DB::raw('SUM(cashAmount) as total_value'))
            ->addSelect(DB::raw('DATE(timestamp) as date'))
            ->sum('cashAmount');


        $commissions->cycle = $user
            ->checks()
            ->where('cashAmount', '=', 0)
            ->addSelect(['affecting', 'timestamp'])
            ->addSelect(DB::raw('COUNT(1) as check_count'))
            ->addSelect(DB::raw('DATE(timestamp) as date'))
            ->groupBy(['timestamp', 'affecting'])
            ->take(100)
            ->orderBy('timestamp', 'desc')
            ->get();

        $commissions->direct = $user
            ->dcIn()->latest('timestamp')->take(100)->get();
        $commissions->bonus = $user
            ->bonuses()->latest('timestamp')->take(100)->get();

        $transactions = collect();

        $transactions->dtIn = $user->dtIn()
            ->latest('timestamp')
            ->take(600)
            ->get();

        $transactions->dtOut = $user->dtOut()
            ->latest('timestamp')
            ->take(600)
            ->get();

        $transactions->purchases = $user->orders()
            ->latest('timestamp')
            ->take(10)
            ->get();
        $transactions->data_buyes = $user->data_buy()
            ->get();


        $userRank = $user->userRanks()
            ->current()
            ->first();
        $rankItems = [
            // [
            //     'title' => 'Current Rank',
            //     'value' => $user->rank ? $user->rank->name . ' (' . $user->rank->id . ')' : 'N\A',
            //     'actions' => [
            //         ['name' => 'clear cache', 'route' => route('users_admin.rank.clear_cache', ['userId' => $user->id])]
            //     ]
            // ],
            // [
            //     'title' => 'Rank Date',
            //     'value' => $userRank->created_at->format(DATE_FORMAT)
            // ],
            // [
            //     'title' => 'Rank Expire',
            //     'value' => $userRank->rank_expiry
            // ],
            // [
            //     'title' => 'Qualified (Persisted)',
            //     'value' => $user->is_qualified == 1 ? 'Yes' : 'No'
            // ],
            // [
            //     'title' => 'Qualified',
            //     'value' => $user->isQualified() ? 'Yes' : 'No',
            //     'actions' => [
            //         ['name' => 'refresh', 'route' => route('users_admin.rank.refresh_qualified', ['userId' => $user->id])]
            //     ]
            // ],
            // [
            //     'title' => 'Triple',
            //     'value' => $user->isTriple() ? 'Yes' : 'No',
            //     'actions' => [
            //         ['name' => 'refresh', 'route' => route('users_admin.rank.refresh_triple', ['userId' => $user->id])]
            //     ]
            // ],
            // [
            //     'title' => 'Can Upgrade',
            //     'value' => $userRank->canUpgrade() ? 'Yes' : 'No',
            //     'actions' => $userRank->canUpgrade() ? [
            //         ['name' => 'upgrade', 'route' => route('users_admin.rank.upgrade', ['userId' => $user->id])]
            //     ] : []
            // ],
            // [
            //     'title' => 'Qualified Directs',
            //     'value' => $user->directs()
            //         ->where('is_qualified', 1)
            //         ->binaryActiveAfter(4, $userRank->created_at)
            //         ->get()
            //         ->count(),
            //     'actions' => [
            //         ['name' => 'clear cache', 'route' => route('users_admin.rank.refresh_qualified_directs', ['userId' => $user->id])]
            //     ]
            // ]

        ];

        return view('system.user.show')
            ->with('user', $user)
            ->with('nodes', $user_nodes)
            ->with('network_stats', $network_stats)
            ->with('nodes_history', $nodes_history)
            ->with('balances', $balances)
            ->with('commission', $commissions)
            ->with('transactions', $transactions)
            ->with('timeline', $timeline)
            ->with('rankItems', $rankItems)
            ->with('tree', $tree)
            ->with('total_comm', $total_comm);
    }

    public function tab($ref_id, $tab)
    {

    }

    public function network()
    {

    }

    public function nodes()
    {

    }

    public function transactions()
    {

    }

    public function rankClearCache(Request $request, $userId)
    {
        $user = $this->user->find($userId);
        $userRank = $user->userRank;
        $userRank->updateCaches();

        return redirect()->back()
            ->withAlertSuccess('Cache refreshed!');
    }

    public function rankRefreshQualified(Request $request, $userId)
    {
        $user = $this->user->find($userId);
        $user->isQualified(true);

        return redirect()->back()
            ->withAlertSuccess('Qualified refreshed!');
    }

    public function rankRefreshTriple(Request $request, $userId)
    {
        $user = $this->user->find($userId);
        $user->isTriple(true);

        return redirect()->back()
            ->withAlertSuccess('Triple refreshed!');
    }

    public function referrals($userId)
    {
        $user = $this->user->find($userId);

        $referrals = $user->directs()->withCount(['directs'])
            ->get();

        return view('system.user.referrals')
            ->with('user', $user)
            ->with('referrals', $referrals);

    }

    public function rankUpgrade(Request $request, $userId)
    {
        $user = $this->user->find($userId);
        $userRank = $user->userRank;
        $userRank->upgradeRank();

        return redirect()->back()
            ->withAlertSuccess('Rank Upgraded!');
    }

    public function rankRefreshQualifiedDirects(Request $request, $userId)
    {
        $user = $this->user->find($userId);
        $userRank = $user->userRank;

        $qualified = $user->directs()
            ->where('timestamp', '>=', $userRank->created_at)->get()
            ->each(function ($direct) {
                $direct->isQualified(true);
            });

        $userRank = $user->userRank;
        $userRank->updateCaches(true);
        return redirect()->back()
            ->withAlertSuccess('Cache cleared Upgraded!');
    }

    public function updateConditions($user)
    {
//        try {


        $userRank = $user->userRank;
//        if(!$userRank)


        $rank = $userRank->rank;

        if (!$userRank || !$rank || !$rank->next)
            return;

        $conditions = $userRank->conditions;

        if (!$conditions)
            return;

        $userRank->updateCaches();

        if ($userRank->upgradeRank()) {
            $user->fresh()->userRank->updateCaches();
        }

//        } catch (\Exception $e) {
//
//        }
    }

    private function checkIfProperUrl(Request $request)
    {
        $url = $request->url();
        if (str_contains($url, "/admin/lang.php")) {
            $new_url = str_replace("/admin/lang.php", "/public/index.php", $url);
            return redirect()->to($new_url);
        }

    }
}