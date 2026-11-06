<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 11/19/18
 * Time: 5:46 PM
 */

namespace App\Traits\Node;


use App\Entities\NodeBvHistory;
use App\Entities\User;
use App\Entities\UserNode;
use App\Exceptions\NetworkException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

trait hasBv
{

    protected $template = [
        1 => 0,
        2 => 0
    ];

    public function bv()
    {
        return $this->hasOne($this->bvClass, 'node_id');
    }

    public function getEarn()
    {
        $balance = collect([
            1 => $this->bv->bv_left,
            2 => $this->bv->bv_right,
        ]);

        if ($balance[1] == $balance[2])
            return null;
        else if ($balance[1] > $balance[2])
            return 2;
        else
            return 1;
    }

    /**
     * @param bool $all
     * @param bool $with_spent
     * @param null $dates
     * @param bool $withBvMorphs
     * @return Collection
     */
    public function bvLeftRight($all = false, $with_spent = true, $dates = null, $withBvMorphs = false)
    {
        $node = $this->getModel();

        $bv = collect($this->template);

        $spent_bv = collect();
        $morphed_bv = null;

        $child_nodes = $node
            ->children()
            ->with('activation')
            ->get();

        foreach ($child_nodes as $child) {
            //todo add tc
            $tc_bv = 0;
//            $tc = $child->descendants()->where('type', 3)->count();
//            if ($tc > 0) {
//                $tcNodes = $child->descendants()->with('lastActivation')
//                    ->where('type', 3)
//                    ->get();
//                $tc_bv = $tcNodes->sum(function (UserNode $node) {
//                    return $node->lastActivation->BvAmount;
//                });
//            }
//
//            if ($child->type == 3) {
//                $tc_bv += $child->lastActivation->BvAmount;
//            }

            $bv->put($child->position, $child->bvTotal($all, $dates) + $tc_bv);

            if ($with_spent && $node->type == 1) {
                $spent_bv->put(
                    $child->position,
                    $child->activation->count() > 0 ? $child->activation->sum('BvAmount') : 0
                );
            }

            if ($withBvMorphs) {
                $morphed_bv = $node->getBvMorphs($dates);
            }

        }

        return $bv->map(function ($item, $key) use ($spent_bv, $morphed_bv) {
            $total_bv = $spent_bv->has($key) ? $item + $spent_bv->get($key) : $item;

            if ($morphed_bv)
                $total_bv = $morphed_bv->has($key) ? $total_bv + $morphed_bv->get($key) : $total_bv;

            return $total_bv;
        });

    }

    /**
     * Recalculates Node BV Cache And Persists
     * @return mixed
     */
    public function recalculateBv()
    {
        $node = $this->getModel();

        $actual_bv = $node->simulateBvCache();
        $bv = $node->bv;

        $bv->bv_left = $actual_bv['bv_left'];
        $bv->bv_right = $actual_bv['bv_right'];
        $bv->total_bv_left = $actual_bv['total_bv_left'];
        $bv->total_bv_right = $actual_bv['total_bv_right'];

        return $bv->save();
    }

    /**
     * @param bool $all
     * @param null $dates
     * @return float|int
     */
    public function bvTotal($all = false, $dates = null)
    {
        $node = $this->getModel();

        if (!$all)
            $activation_date = $node->parent->active > 0
                ? $node->parent->activationWeekStart() : Carbon::now();
        elseif ($dates) {
            $activation_date = $dates;
        } else
            $activation_date = null;

        $query = $this->networkTransactions($node, $activation_date, $this->bv_transaction_types, true);

        return abs($query->sum('BvAmount'));
    }

    public function getBvMorphs($dates = null)
    {
        $node = $this->getModel();
        $bv = collect($this->template);

        if (!$dates) {
            $morphs = $node->morphed_bv;
            if ($morphs) {
                $bv->put(1, $morphs->bv_left);
                $bv->put(2, $morphs->bv_right);
            }
            return $bv;
        }

        $morphs = $node->bvMorphs()
            ->whereBetween('created_at', [$dates[0], $dates[1]])
            ->select(raw("SUM(bv_left) as bv_left, SUM(bv_right) as bv_right"))
            ->first();

        if ($morphs) {
            $bv->put(1, $morphs->bv_left);
            $bv->put(2, $morphs->bv_right);

            return $bv;
        }

        return $bv;
    }

    public
    function activationWeek($to_timezone = TIMEZONE)
    {
        $node = $this->getModel();

        $activation = $node->activation
            ->first();


    }

    /**
     * @param string $to_timezone
     * @return null|string
     */
    public
    function activationWeekStart($to_timezone = TIMEZONE)
    {
        $node = $this->getModel();

        $activation = $node->activation
            ->first();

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
     * Recalculate Cashed BV
     * @param null|array|Collection $actualBv
     * @param bool $withMorphs
     * @return Collection
     */
    public function simulateBvCache($actualBv = null, $withMorphs = true)
    {
        $node = $this->getModel();

        if (!$actualBv)
            $actualBv = $this->bvLeftRight(false, true, null, $withMorphs);

        $bv_balance = $node->bv_balance;
        $complimentaryChecks = $node->complimentaryChecks()->count();

//        $morphed_bv = null;
//        $morphed_bv = $node->getBvMorphs();
        if ($node->plan_id == 1) {
            $changeDate = Carbon::create(2019, 6, 20, 0, 0, 0);
            $oldBvBalance = 10;
            $oldChecks = $node->checks()->where('timestamp', '<', $changeDate)
                ->count();

            $oldBv = $oldBvBalance * $oldChecks;

            $newChecks = $node->checks()->where('timestamp', '>', $changeDate)
                ->count();

            $newBv = $newChecks * $bv_balance;

            $total_bv_left = $actualBv[1] + ($complimentaryChecks * 10);
            $total_bv_right = $actualBv[2] + ($complimentaryChecks * 10);

            $bv_to_deduct = $oldBv + $newBv;
        } else {
            $pastPaychecks = $node->checks()->count();

            $total_bv_left = $actualBv[1];
            $total_bv_right = $actualBv[2];
            $bv_to_deduct = $pastPaychecks * $bv_balance;
        }
        //TODO FIX Morphed Bv =======================
//        $total_bv_left = $total_bv_left + $morphed_bv->get(1);
//        $total_bv_right = $total_bv_right + $morphed_bv->get(2);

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
     * Recalculate Actual BV
     * @param bool $all
     * @param null $dates
     * @param bool $withSpent
     * @param bool $withMorphs
     * @return Collection
     */
    public function simulateBv($all = true, $dates = null, $withSpent = true, $withMorphs = true)
    {
        $node = $this->getModel();

        $actualBv = $this->bvLeftRight($all, $withSpent, $dates, $withMorphs);

        return collect([
            'node_id' => $node->id,
            'total_bv_left' => $actualBv[1],
            'total_bv_right' => $actualBv[2],
            'created_at' => Carbon::now()
        ]);
    }

    /**
     * Add Triple's internal BV on Node
     * @return Collection
     */

    public
    function bvSpent()
    {
        $node = $this->getModel();

        $spent_bv = collect();

        $node->children->each(function ($item) use ($spent_bv) {
            $spent_bv->put($item->position, $item->activation->sum('BvAmount'));
        });

        return $spent_bv;
    }

    # Network

    /**
     * @param $node
     * @param null|array $dates
     * @param null|array $types
     * @param bool $query_only
     * @return Builder|Collection
     */
    public function networkTransactions($node, $dates = null, $types = null, $query_only = false)
    {
        $table = $this->getTable();

        $query = $node
            ->descendantsAndSelf()
            ->join('transactions', $table . '.uid', 'fromId')
            ->whereIN('transactions.type', $types)
            // Primary Node Only -- Secondary Nodes don't buy till now.
            ->where($table . '.type', 1);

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


    /**
     * Position under node is empty
     * @param $position
     * @return bool
     */
    public function positionIsEmpty($position)
    {
        return $this->children()
            ->where('position', $position)
            ->first() ? false : true;
    }


    /**
     * @param $bv
     * @param $object_id
     * @param $object_type
     * @return bool
     * @throws NetworkException
     */
    public function updateParentsBV($bv, $object_id, $object_type)
    {

        /*
         * Object Id
         * 1 - Normal purchase (With order)
         * 2 - Update nodes (With user)
         * 3 - Purchased before being added to network (With User)
         * 4 - Confirm Update (With Order)
         * 5 - Add to network
         * 6 - Special Operations
         * 7 - Add Tracking Center
         * */

        $node = $this->getModel();


        $user = $node->user;

        $primary_node = $node;

        if ($primary_node->isRoot())
            return false;

        // Has dual BV
        if (is_array($bv)) {
            $dual_bv = $bv[1];
            $bv = $bv[0];
        }

        if ($bv === null)
            return false;

        $parents = $primary_node
            ->ancestorsAndSelf()
            ->with(['parent', 'bv', 'user'])
            ->get()
            ->reverse();


        $affected_nodes = collect();
        $rejected_nodes = collect();
        $exceptions = collect();
        //-----------------------------------------------------

        //-----------------------------------------------------


        // UserId with rules
        $triggers = $exceptions->keys()
            ->toArray();

        // Excluded Users (Single Exclusion in Tree)
        // todo Allow Multiple Exceptions in a single "Ancestors" call OR Merge Exceptions or something.
        $excepted_users = [];
        $tc_excepted_users = [];

        $differentPlanNodes = [];
        // If Dual BV mode ON.
        if (isset($dual_bv) && $dual_bv !== null) {
            $differentPlanNodes = $primary_node
                ->ancestorsAndSelf()
                ->ofUserType(1)
                ->pluck('uid')
                ->toArray();
        }

        //TODO Not To Duplicate BVs
        $to_be_expetion = [];

        if (in_array($object_type, [6, 7])) {
            $parents = $node
                ->ancestors()
                ->where('uid', $node->uid)
                ->with(['parent', 'bv', 'user'])
                ->get()
                ->reverse();
            foreach ($parents as $parent) {
                // Add Other BV to node
                $this->addBvToNode($parent, $node->position, $bv);
                // Morph
                $parent->bvMorphs()
                    ->create([
                        'type' => 2,
                        'bv_left' => $node->position == 1 ? $bv : 0,
                        'bv_right' => $node->position == 2 ? $bv : 0
                    ]);
                // Log accepted nodes
                $affected_nodes->push([
                    'node_id' => $parent->id,
                    'position' => $node->position
                ]);
            }
        } else {
            foreach ($parents as $node) {
                if ($node->parent) {
                    $parent = $node->parent;

                    //TODO if put tc under one of descendants all parent of him will get bv (magical Exception)
                    // Trigger exceptions


                    // If in the rejected list
                    if (in_array($parent->uid, $tc_excepted_users) && !app()->runningUnitTests()) {
//                    if ($parent->is_active) {
                        // Morph all BV
                        $parent->bvMorphs()
                            ->create([
                                'type' => 3,
                                'bv_left' => $node->position == 1 ? $bv * -1 : 0,
                                'bv_right' => $node->position == 2 ? $bv * -1 : 0
                            ]);

                        // Log rejected nodes.
                        $rejected_nodes->push([
                            'node_id' => $parent->id,
                            'position' => $node->position
                        ]);
//                    }
                        // If Accepted && is Active
                    } else if (in_array($parent->uid, $tc_excepted_users)) {
//                    if ($parent->is_active) {
                        $parent->bvMorphs()
                            ->create([
                                'type' => 3,
                                'bv_left' => $node->position == 1 ? $bv * -1 : 0,
                                'bv_right' => $node->position == 2 ? $bv * -1 : 0
                            ]);

                        // Log rejected nodes.
                        $rejected_nodes->push([
                            'node_id' => $parent->id,
                            'position' => $node->position
                        ]);
//                    }
                    } else if ((int) $parent->active > 0 && $parent->userIsAnnualExpired()) {
                        $parent->bvMorphs()
                            ->create([
                                'type' => 3,
                                'bv_left' => $node->position == 1 ? $bv * -1 : 0,
                                'bv_right' => $node->position == 2 ? $bv * -1 : 0
                            ]);

                        $rejected_nodes->push([
                            'node_id' => $parent->id,
                            'position' => $node->position
                        ]);
                    } else if ($parent->is_active) {
                        // If in a different plan use the other BV plan
                        if (isset($dual_bv) && in_array($parent->uid, $differentPlanNodes)) {
                            $diff = $dual_bv - $bv;
                            // Add Other BV to node
                            $this->addBvToNode($parent, $node->position, $dual_bv);
                            // Morph
                            $parent->bvMorphs()
                                ->create([
                                    'type' => 2,
                                    'bv_left' => $node->position == 1 ? $diff : 0,
                                    'bv_right' => $node->position == 2 ? $diff : 0
                                ]);

                        } else {
                            // Normal Operation
                            $this->addBvToNode($parent, $node->position, $bv);
                        }
                        // Log accepted nodes
                        $affected_nodes->push([
                            'node_id' => $parent->id,
                            'position' => $node->position
                        ]);
                    }
                }
            }

        }


        $log_payload = collect();
        $log_payload->put('accepted', $affected_nodes);
        $log_payload->put('rejected', $rejected_nodes);

        NodeBvHistory::create(['network_id' => $user->type,
            'node_id' => $primary_node->id,
            'object_id' => $object_id,
            'object_type' => $object_type,
            'amount' => $bv,
            'nodes' => $log_payload->toJson()]);

        return true;
    }

    public
    function addBvToNode($node, $position, $bv)
    {
        if (!$node->is_active) {
            return false;
        }

        $node_bv = $node->bv;
        if (is_null($node_bv)) {
            $node_bv = $node->bv()->create([
                'bv_left' => 0,
                'bv_right' => 0,
                'total_bv_left' => 0,
                'total_bv_right' => 0
            ]);

        }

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

        $save = $node_bv
            ->save();

        return $save;
    }
}
