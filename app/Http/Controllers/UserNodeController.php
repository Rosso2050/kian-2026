<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\FwUserNode;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserNode;
use App\Http\Requests\Request;
use App\Repositories\FwUserNodeRepository;
use App\Repositories\NodeBvHistoryRepository;
use App\Repositories\UserNodeRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;

class UserNodeController extends Controller
{
    protected $user;
    protected $userNode;
    protected $nodeHistory;
    protected $fwUserNode;

    public function __construct(
        UserRepository          $userRepository,
        UserNodeRepository      $userNodeRepository,
        FwUserNodeRepository    $fwUserNodeRepository,
        NodeBvHistoryRepository $nodeBvHistoryRepository
    )
    {
        $this->user = $userRepository;
        $this->userNode = $userNodeRepository;
        $this->fwUserNode = $fwUserNodeRepository;
        $this->nodeHistory = $nodeBvHistoryRepository;
    }

    public function index($ref_id = false)
    {
    }

    public function history_old($type, $node_id)
    {
        $node = $this->userNode
            ->find($node_id);

        $history = $this
            ->nodeHistory
            ->history($node, $type, 1000);

//        $node_real_history = $this->userNode->networkTransactions($node->children->last(),null,[3,6]);
//        dump($node_real_history->sum('BvAmount'));
//        dd($node_real_history->sortBy('timestamp')->toArray());

        return view('system.userNode.node_history')
            ->with('node', $node)
            ->with('history', $history);
    }

    public function history($type, $node_id)
    {
        $position = intval(Input::get("position")) ?? 1;

        $node = $this->userNode
            ->find($node_id);
        $first_child = $this->userNode
            ->where('pid', $node_id)
            ->where('type', 1)
            ->where('position', $position)
            ->first();

        $user = $node->user;

        $history = $first_child
            ->descendantsAndself()
            ->where('type', 1)
            ->with(['parent', 'bv', 'user:id,fullname,ref_id', 'user.orderTransactions'])
            ->get()
            ->filter(function ($item) use ($user) {
                return $item->user->orderTransactions->isNotEmpty();
            })
            ->sortByDesc(function ($item) {
                return $item->user->orderTransactions->first()->timestamp;
            });

//        $history = $node->descendants()
//            ->where('type', 1)
//            ->with('user:id,fullname,ref_id', 'user.orderTransactions')
//            ->get()
//        ->filter(function ($item) use ($user) {
//            return $item->user->orderTransactions->isNotEmpty();
//        })
//            ->sortByDesc(function ($item) {
//                return $item->user->orderTransactions->first()->timestamp;
//            });
//        dd($history->first());
//        $node_real_history = $this->userNode->networkTransactions($node->children->last(),null,[3,6]);
//        dump($node_real_history->sum('BvAmount'));
//        dd($node_real_history->sortBy('timestamp')->toArray());

        return view('system.userNode.node_history')
            ->with('position', $position)
            ->with('node', $node)
            ->with('user', $user)
            ->with('history', $history);
    }

    public function bvHistory($id)
    {

        $history = $this->nodeHistory->find($id);
        $model = $history->nodeModel();
        $node = $history->node;
        $user = $node->user;

        $affected_nodes_raw = json_decode($history->nodes);

        if (isset($affected_nodes_raw->accepted))
            $affected_nodes = collect($affected_nodes_raw->accepted);
        else
            $affected_nodes = collect($affected_nodes_raw);

        $affected_nodes = $affected_nodes->each(function ($item) use ($model) {
            $item->node = $model::findOrFail($item->node_id);
            $item->node->actual_bv = $item->node->simulateBvCache();
        });

        return view('backend.userNode.history')
            ->with('user', $user)
            ->with('node', $node)
            ->with('history_item', $history)
            ->with('nodes', $affected_nodes);

    }
}
