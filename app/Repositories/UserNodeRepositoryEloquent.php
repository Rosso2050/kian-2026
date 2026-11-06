<?php

namespace App\Repositories;

use App\Entities\NodeBvHistory;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserNodeRepository;
use App\Entities\UserNode;
use App\Validators\UserNodeValidator;

/**
 * Class UserNodeRepositoryEloquent
 * @package namespace App\Repositories;
 */
class UserNodeRepositoryEloquent extends BaseRepository implements UserNodeRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return UserNode::class;
    }

    protected $bv_transaction_types = [3, 6];

    protected $template = [
        1 => 0,
        2 => 0
    ];

    /**
     * @param int|UserNode $node
     * @param bool $all
     * @param bool $with_spent
     * @return Collection
     */
    public function bvLeftRight($node, $all = false, $with_spent = true)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        $bv = collect($this->template);

        $spent_bv = collect();

        $child_nodes = $node
            ->children()
            ->with('activation')
            ->get();

        foreach ($child_nodes as $child) {
            $bv->put($child->position, $this->bvTotal($child, $all));

            if ($with_spent && $node->type == 1) {
                $spent_bv->put(
                    $child->position,
                    $child->activation->count() > 0 ? $child->activation->sum('BvAmount') : 0
                );
            }
        }

        return $bv->map(function ($item, $key) use ($spent_bv) {
            return $spent_bv->has($key) ? $item + $spent_bv->get($key) : $item;
        });

    }

    /**
     * @param int|UserNode $node
     * @param bool $all
     * @return float|int
     */
    public function bvTotal($node, $all = false)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        if (!$all)
            $activation_date = $node->parent->active > 0
                ? $this->activationWeekStart($node->parent) : Carbon::now();
        else
            $activation_date = null;

        $query = $this->networkTransactions($node, $activation_date, $this->bv_transaction_types, true);

        return abs($query->sum('BvAmount'));
    }


    /**
     * @param int|UserNode $node
     * @param string $to_timezone
     * @return null|string
     */
    public
    function activationWeekStart($node, $to_timezone = TIMEZONE)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        $activation = $node->activation->first();

        if (!$activation)
            return null;

        $activation_date = Carbon::parse($activation->timestamp);

        if ($to_timezone)
            $activation_date->setTimezone($to_timezone);

        # check if not Tuesday
        if ($activation_date->dayOfWeek != 2)
            $activation_date->previous(2);

        # Reset Time
        $activation_date->setTime(0, 0, 0);

        return $activation_date;
    }

    /**
     * @param int|UserNode $node
     * @param null|array|Collection $actualBv
     * @return Collection
     */
    public function simulateBvCache($node, $actualBv = null)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        if (!$actualBv)
            $actualBv = $this->bvLeftRight($node);

        $bv_balance = $node->bv_balance;

        $complimentaryChecks = $node->complimentaryChecks()->count();
        $pastPaychecks = $node->checks()->count();

        $total_bv_left = $actualBv[1] + ($complimentaryChecks * $bv_balance);
        $total_bv_right = $actualBv[2] + ($complimentaryChecks * $bv_balance);

        $bv_to_deduct = $pastPaychecks * $bv_balance;

        $current_bv_left = $total_bv_left - $bv_to_deduct;
        $current_bv_right = $total_bv_right - $bv_to_deduct;

        return collect([
            'node_id' => $node->id,
            'bv_left' => $current_bv_left,
            'bv_right' => $current_bv_right,
            'total_bv_left' => $total_bv_left,
            'total_bv_right' => $total_bv_right,
            'created_at' => Carbon::now()
        ]);

    }

    /**
     * @param int|UserNode $node
     * @return Collection
     */

    public
    function bvSpent($node)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        $spent_bv = collect();

        $node->children->each(function ($item) use ($spent_bv) {
            $spent_bv->put($item->position, $item->activation->sum('BvAmount'));
        });

        return $spent_bv;
    }

    # Network

    /**
     * @param int|UserNode $node
     * @param null|array $dates
     * @param null|array $types
     * @param bool $query_only
     * @return Builder|Collection
     */
    public function networkTransactions($node, $dates = null, $types = null, $query_only = false)
    {
        if (!get_class($node) == $this->model())
            $node = $this->find($node);

        $query = $node
            ->descendantsAndSelf()
            ->join('transactions', 'tree.uid', 'fromId')
            ->whereIN('transactions.type', $types)
            // Primary Node Only -- Secondary Nodes don't buy till now.
            ->where('tree.type', 1);

        if ($dates) {
            if (is_array($dates))
                $query = $query->whereBetween('transactions.timestamp', $dates);
            else
                $query = $query->where('transactions.timestamp', '>=', $dates);
        }

        if ($query_only)
            return $query;

        return $query->get();
    }


    public function positionIsEmpty($node, $position)
    {
        return $node->children()
            ->where('position', $position)
            ->first() ? false : true;
    }


    public function updateParentsBV($user_id, $bv, $object_id, $object_type)
    {
        /*
         * Object Id
         * 1 - Normal purchase (With order)
         * 2 - Update nodes (With user)
         * 3 - Purchased before being added to network (With User)
         * 4 - Confirm Update (With Order)
         * 5 - Add to network
         * */

        $user = User::find($user_id);
        $primary_node = $user
            ->nodes()
            ->primary()
            ->first();

        if ($primary_node->isRoot())
            return false;

        if ($bv == 0)
            return false;


        $parents = $primary_node
            ->ancestorsAndSelf()
            ->with(['parent', 'bv', 'user'])
            ->get()
            ->reverse();

        $affected_nodes = collect();
        $rejected_nodes = collect();
        $excepted_nodes = [];


        //TODO If BV from Plan2 or children don't give dox2017 and parents
        $expectFromUser = 27362;
        $ex_user = User::find($expectFromUser);
        $ExFromprimary_node = $ex_user
            ->nodes()
            ->primary()
            ->first();
        $ex_userAndChild = $ExFromprimary_node
            ->getSiblingsAndSelf()
            ->pluck('uid')->toArray();



        foreach ($parents as $node) {
            if ($node->parent) {
                if (in_array($node->parent->uid, $excepted_nodes)) {
                    $rejected_nodes->push([
                        'node_id' => $node->parent->id,
                        'position' => $node->position
                    ]);
                } else {
                    $update_node = $this->addBvToNode($node->parent, $node->position, $bv);
                    if ($update_node) {
                        $affected_nodes->push([
                            'node_id' => $node->parent->id,
                            'position' => $node->position
                        ]);
                    }
                }

            }
        }

        $log_payload = collect();
        $log_payload->put('accepted', $affected_nodes);
        $log_payload->put('rejected', $rejected_nodes);

        NodeBvHistory::create([
            'network_id' => $user->type,
            'node_id' => $primary_node->id,
            'object_id' => $object_id,
            'object_type' => $object_type,
            'amount' => $bv,
            'nodes' => $log_payload->toJson()
        ]);


        return true;
    }

    public function updateTCParentsBV($user_id, $bv, $object_id, $object_type)
    {
        /*
         * Object Id
         * 1 - Normal purchase (With order)
         * 2 - Update nodes (With user)
         * 3 - Purchased before being added to network (With User)
         * 4 - Confirm Update (With Order)
         * 5 - Add to network
         * */

        $user = User::find($user_id);


        if ($bv == 0)
            return false;

        $parents = $user->nodes()->get();

        $affected_nodes = collect();
        $rejected_nodes = collect();

        $excepted_nodes = [];

        foreach ($parents as $node) {
            if ($node->parent) {
                if (in_array($node->parent->uid, $excepted_nodes)) {
                    $rejected_nodes->push([
                        'node_id' => $node->parent->id,
                        'position' => $node->position
                    ]);
                } else {
                    $update_node = $this->addBvToNode($node->parent, $node->position, $bv);
                    if ($update_node) {
                        $affected_nodes->push([
                            'node_id' => $node->parent->id,
                            'position' => $node->position
                        ]);
                    }
                }

            }
        }

        $log_payload = collect();
        $log_payload->put('accepted', $affected_nodes);
        $log_payload->put('rejected', $rejected_nodes);

        NodeBvHistory::create([
            'network_id' => $user->type,
            'node_id' => $user->nodes()->primary()->first()->id,
            'object_id' => $object_id,
            'object_type' => $object_type,
            'amount' => $bv,
            'nodes' => $log_payload->toJson()
        ]);

        return true;
    }

    public
    function addBvToNode($node, $position, $bv)
    {
        if (!$node->is_active) {
            return false;
        }

        $node_bv = $node->bv;

        if ($position == 1) {
            $total_bv = $node_bv->total_bv_left + $bv;
            $bv = $node_bv->bv_left + $bv;

            $node_bv->bv_left = $bv;
            $node_bv->total_bv_left = $total_bv;

        } else if ($position == 2) {
            $total_bv = $node_bv->total_bv_right + $bv;
            $bv = $node_bv->bv_right + $bv;

            $node_bv->bv_right = $bv;
            $node_bv->total_bv_right = $total_bv;
        }

        $save = $node_bv->save();

        return $save;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public
    function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
}
