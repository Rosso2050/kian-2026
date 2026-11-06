<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/13/18
 * Time: 1:55 AM
 */

namespace App\Http\Controllers\Web;


use App\Entities\NodeBvHistory;
use App\Entities\User;
use App\Entities\UserNode;
use App\Events\AddedToNetwork;
use App\Events\AddedTrackingCenter;
use App\Events\NodeActivated;
use App\Exceptions\NetworkException;
use App\Http\Controllers\Controller;
use App\Models\OldSystem;
use App\Repositories\SiteOptionRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\UserNodeRepository;
use App\Repositories\UserRepository;
use App\Traits\Performance\MeasureTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class NetworkController extends Controller
{
    use MeasureTime;

    protected $oldSystem;
    protected $siteOption;

    protected $user;
    protected $userNode;
    protected $transaction;

    public function __construct(
        OldSystem $oldSystem,
        SiteOptionRepository $siteOptionRepository,
        UserRepository $userRepository,
        UserNodeRepository $userNodeRepository,
        TransactionRepository $transactionRepository
    )
    {
        $this->oldSystem = $oldSystem;
        $this->siteOption = $siteOptionRepository;

        $this->user = $userRepository;
        $this->userNode = $userNodeRepository;
        $this->transaction = $transactionRepository;
    }

    public function index()
    {

    }

    public function auto_activateNode(Request $request)
    {
		ini_set('max_execution_time', 0);
        $user = Auth::user();
        $bv_balance=getTotalBV($user->id);
        if($bv_balance<90){
            return back()->withErrors([__('lang.error')]);
        }
        $node_count=$bv_balance/30;

        $user_nodes = $user->nodes;
        $activation_id = $user->getTransactionIdByKey('activation');
        $activation = ['cost' => 30, 'package' => 4, 'activation_id' => $activation_id];
        if ($node_count == 3) {
            foreach ($user_nodes->where('active', 0)->whereIn('name', [1, 2, 3]) as $item) {
                $activation['node'] = $item;
                node_activate($user, $activation);

            }

        } else {
            bulk_activate($user, $activation, $node_count, $user_nodes);
        }


        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function tree(Request $request)
    {
        // UserID shouldn't see these => [UserIDs]
        $rejectionRules = collect([

        ]);

        $user = Auth::user();
        $primaryNode = $user->primaryNode;


        $rejectedNodes = [];

        if ($rejectionRules->has($user->id))
            $rejectedNodes = $rejectionRules->get($user->id);

        if (!$request->has('user_id')) {
            $tree_user = $user;
        } else {
            $tree_user = $this->user->find($request->get('user_id'));

            if (!$tree_user->primaryNode->isDescendantOf($primaryNode))
                return "<script> window.location.href='/public/index.php/network/tree'</script>";
        }
        // todo exclude whole trees (from trees)
        $tree = $tree_user
            ->primaryNode
            ->descendantsAndSelf()
            ->limitDepth(7)
            ->get();

        $tree = $tree->each(function ($node) use ($primaryNode) {
            $with_spent = $primaryNode->id == $node->id;
            $node->actual_bv = $node->bvLeftRight(false, $with_spent, null, true);
        })
            ->toHierarchy();

        return view('frontend.network.tree')
            ->with('user', $user)
            ->with('tree_user', $tree_user)
            ->with('primaryNode', $primaryNode)
            ->with('rejectedNodes', $rejectedNodes)
            ->with('tree', $tree);
    }

    # API

    public function descendants()
    {
        $user = Auth::user();
        $primaryNode = $user->primaryNode;
        $query = $_GET['searchTerm'];

        if (strlen(trim($query)) < 3)
            return [];

        $results = $primaryNode
            ->descendantsAndSelf()
            ->primary()
            ->with('user')
            ->whereHas('user', function ($q) use ($query) {
                $q->where('ref_id', 'LIKE', "%$query%");

            })
            ->get();


        $response = [];

        foreach ($results as $result) {

            $response[] = [
                'id' => $result['uid'],
                'text' => $result->user->ref_id . " (" . $result->user->fullname . ")"
            ];
        }


        return $response;
    }

    public function accounts(Request $request)
    {
        $user = User::findOrFail($request->uid);

        return $user
            ->nodes()
            ->secondary()
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'active']);
    }

# Actions

    /*
     * Request Structure
     * - Pincode: Pin code to authorize action.
     * - User: Stack of users to add to network.
     * -- Key: Node to add
     * --- Node: Parent UserId (LOL)
     * --- PNode: Parent Node
     * --- Pos: Position (1=> Left, 2=> Right)
     * */

    public function addToNetwork(Request $request)
    {

        ini_set('memory_limit', '-1');
//        $this->startMeasure('add2network');


        $user = Auth::user();

        // Validate Request todo validate that he has position (In proper structure)
        $validator = Validator::make($request->all(), [
            'pinCode' => 'required|min:6',
            'user' => 'required',
        ]);


        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $nodes = collect($request->user);

        $pin = $request->pinCode;

        // Check Pin
        if (!$this->user->verifyPin($user, $pin)) {
            return redirect()
                ->back()
                ->withErrors(__('lang.Wrong Pin, please try again.'));
        }

        // Start Sanity Check
        if ($nodes->count() < 1) {
            return redirect()
                ->back()
                ->withErrors(__('lang.No Nodes Selected!'));

        }

        $fee = $this->siteOption->getOption('reg_fee');

        // If Registration fees, make sure user has enough credit.
        if ($fee->value > 0 && $user->id != ADMINUID) {
            $balance = $this->transaction->balance($user, 'ec');
            $total_fees = $fee->value * $nodes->count();

            if ($balance < $total_fees) {

                return redirect()
                    ->back()
                    ->withErrors(__('lang.No Nodes Selected!'));
            }
        }

        // Prepare nodes
        list($refs, $errors) = $this->prepareReferrals($nodes, $user->networkClass());

        $messages = collect();

        foreach ($refs as $referral) {
            // Start Transaction
//        try {
            $userAdded = DB::transaction(function () use ($user, $referral, $fee) {
                $childNode = $referral['child'];
                $childUser = $childNode->user;

                $parent = $referral['parent'];
                $position = $referral['position'];

                $this->startMeasure('add2network.make_child');
                $childNode->addToNetwork($parent, $position);
                $this->stopMeasuring('add2network.make_child');

                // Check if user has orders
                $orders = $childUser->orders()
                    ->with('transactionTo')
                    ->get();

                // Propagate BV to parents
                if ($orders->count() > 0)
                    $orders->each(function ($order) use ($childUser) {
                        event(new AddedToNetwork($order, $childUser->fresh(), 1));
                    });


                $add_to_network_id = $user->getTransactionIdByKey('added_to_network');

                // Add Transaction
                $this->transaction
                    ->addTransaction($user->id, $childUser->id, $fee->value, 0, $add_to_network_id, $childNode->id);

                return $childUser;
            });

            if ($userAdded) {
                $messages->push(sprintf('User %s added to network successfully.', $userAdded->ref_id));
            }
//        } catch (\Exception $e) {
//            return redirect()
//                ->back()
//                ->withErrors('Failed.');
//        }
        }

        $response = redirect()
            ->back();

        if ($errors->count() > 0) {
            return back()->withErrors($errors);

        }

        if ($messages->count() > 0) {
            \Session::flash('flash_message', __('lang.data_has_been_saved'));
            return back();
        }

        $this->stopMeasuring('add2network', null, ['type' => $user->type_name]);

        return $response;
    }

    /*
     * Request Structure
     * - activate: Stack of users to add to network.
     * -- Key: Node ID to activate
     * --- package: package Id
     * */
    public function activateNode(Request $request)
    {
        $user = Auth::user();

        $this->validate($request, [
            'activate' => 'required'
        ]);


        $nodes = collect($request->activate);

        if ($nodes->count() < 1) {
            return back()->withErrors([__('lang.No nodes selected!')]);
        }

        list($activations, $errors) = $this->prepareNodes($nodes, $user);

        if ($activations->count() < 1) {
            return back()->withErrors([__('lang.Can\'t activate nodes!')]);
        }

        $bvBalance = $this->transaction->balance($user, 'bv');
        $totalCost = $activations->sum('cost');

        if ($totalCost > $bvBalance && !App::runningUnitTests()) {

            return back()
                ->withErrors('Not Enough BV for operation.')->withInput();
        }

        $messages = collect();

        foreach ($activations as $activation) {
            $activatedNode = DB::transaction(function () use ($user, $activation) {
                $node = $activation['node'];
                $package = $activation['package'];
                $cost = $activation['cost'];
                if ($node->active < $package['id']) {
            // Activate Node
                    $node->activate($package['id']);

                    $activation_id = $user->getTransactionIdByKey('activation');

                    // Deduct Activation Fees
                    $this->transaction
                        ->addTransaction($user->id, 0, 0, $cost, $activation_id, $node->id);

                    // Recalculate Node BV
                    $node->recalculateBv();

                    // If 002 or 003 update parent bv and LOG
                    if ($node->type != 1) {
                        $parent = $node->parent;
                        $affected_nodes = collect();

                        $update_node = $this->userNode
                            ->addBvToNode($parent, $node->position, $cost);

                        if ($update_node) {
                            $affected_nodes->push([
                                'node_id' => $node->parent->id,
                                'position' => $node->position
                            ]);
                        }

                        NodeBvHistory::create([
                            'network_id' => $user->type,
                            'node_id' => $node->id,
                            'object_id' => $user->id,
                            'object_type' => 2,
                            'amount' => $cost,
                            'nodes' => $affected_nodes->toJson()
                        ]);
                    }

                    // Fire Node Activated event.
                    NodeActivated::dispatch($node, $package['id']);
                    return $node;
                }
            });

            if ($activatedNode)
                \Session::flash('flash_message', sprintf('Node 00%s activated successfully.', $activatedNode->name));
        }

        if ($errors->count() > 0) {
//            foreach ($errors as $error)
//                $flashMessages->sticky($error, null, $flashMessages::ERROR);
//            $response->withErrors($errors);
            return back()->withErrors($errors);
        }

        \Session::flash('flash_message', sprintf('Node 00%s activated successfully.', $activatedNode->name));


        return back();
    }

    public function addTrackingCenter(Request $request)
    {
        ini_set('memory_limit', '-1');
        $user = Auth::user();

        $this->validate($request, [
            'package' => 'required',
            'node_id' => 'required',
            'position' => 'required'
        ]);


        $packages = collect(getBvClasses(false, $user->type));
        $package = $packages->where('id', $request->package)
            ->first();

        if (!$package) {
            $error = "Package doesn't exist.";

            return back()->withErrors([__('lang.Package doesn\'t exist.')]);
        }

        $cost = $package['bv'];
        $balance = $user->balance('bv');

        if ($cost > $balance) {

            return back()->withErrors([__('lang.Not Enough CV!')]);

        }

//    try {
        $parentNode = $this->userNode->find($request->node_id);

        if (!$parentNode->positionIsEmpty($request->position)) {
            return back()->withErrors([__('lang.Position is not empty! ')]);

        }
        if ($user->nodes()->count() > 14) {
            return back()->withErrors([__('lang.you have exceed number of nodes ')]);

        }

        DB::transaction(function () use ($user, $parentNode, $package, $request, $cost) {
            $nodeName = $user->nodes()->count() + 1;

            $node = UserNode::create([
                'uid' => $user->id,
                'type' => 3,
                'active' => $package['id'],
                'position' => $request->position,
                'name' => $nodeName
            ]);

            $node->bv()->create([
                'bv_left' => 0,
                'bv_right' => 0,
                'total_bv_left' => 0,
                'total_bv_right' => 0
            ]);

            $activation_id = $user->getTransactionIdByKey('activation');

            // Deduct Activation Fees
            $this->transaction
                ->addTransaction($user->id, 0, 0, $cost, $activation_id, $node->id);

            $node->makeChildOf($parentNode);

            event(new AddedTrackingCenter($cost, $node, $package));

        });
//    } catch (\Exception $exception) {
//        Log::error($exception);
//
//        return back()->withErrors([__('lang.general error')]);
//
//    }

        $response = redirect()
            ->back();
        \Session::flash('flash_message', __('lang.Tracking Center Added!'));

        return back();
//        dd($cost, $request->toArray());
    }

    /*
     * Prepare referrals for Adding to Network.
     * */
    private
    function prepareReferrals($nodes, $model)
    {
        $result = collect();
        $errors = collect();

        $nodes->each(function ($value, $key) use ($result, $errors, $model) {
            try {
                $child = $model::find($key);
                $parent = $model::find($value['pnode']);
                $position = $value['pos'];

                if (!$child->isRoot())
                    throw new NetworkException(
                        sprintf('User %s is already in a network.', $child->user->ref_id)
                    );

                if (!in_array($position, [1, 2]))
                    throw new NetworkException('Position is not valid.');

                if (!$parent->positionIsEmpty($position))
                    throw new NetworkException(
                        sprintf('Position under %s:00%s:%s is not Empty!',
                            $parent->user->ref_id,
                            $parent->name,
                            $position == 1 ? 'Left' : 'Right'
                        ));

                $result->push([
                    'parent' => $parent,
                    'child' => $child,
                    'position' => $position
                ]);

            } catch (\Exception $exception) {
                Log::error($exception);
                if ($exception instanceof NetworkException)
                    $errors->push($exception->getMessage());
                else
                    $errors->push('Something went wrong.');
            }

        });

        return [
            $result,
            $errors
        ];
    }

    /*
     * Prepare Nodes for Activation.
     * */
    private
    function prepareNodes($nodes, $user)
    {
        $result = collect();
        $errors = collect();

        $model = $user->networkClass();

        $packages = collect(getBvClasses(false, $user->type));

        $nodes->each(function ($item, $key) use ($model, $result, $errors, $packages) {

            if (empty($item['package']))
                return;

            try {
                $node = $model::find($key);

                if ($node->active > 0)
                    throw  new NetworkException('Node is active.');

                $package = $packages->where('id', $item['package'])->first();

                if (!$package)
                    throw new NetworkException('Package is not valid.');

                $result->push([
                    'node' => $node,
                    'package' => $package,
                    'cost' => $package['bv']
                ]);

            } catch (\Exception $exception) {
                Log::error($exception);
                if ($exception instanceof NetworkException)
                    $errors->push($exception->getMessage());
                else
                    $errors->push('Something went wrong.');
            }
        });

        return [
            $result,
            $errors
        ];
    }
}