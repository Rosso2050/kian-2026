<?php

namespace App\Repositories;

use App\Entities\Order;
use App\Entities\UserNode;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\NodeBvHistoryRepository;
use App\Entities\NodeBvHistory;
use App\Validators\NodeBvHistoryValidator;

/**
 * Class NodeBvHistoryRepositoryEloquent
 * @package namespace App\Repositories;
 */
class NodeBvHistoryRepositoryEloquent extends BaseRepository implements NodeBvHistoryRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return NodeBvHistory::class;
    }

    public function history($node, $type = 1, $limit = null)
    {
        $history = collect();
        $model = $this->model();

        $history_raw = $model::where([
            ['nodes', 'LIKE', "%\"node_id\":$node->id,%"],
            ['network_id', '=', $type]
        ])->latest()
            ->take($limit)
            ->get();

        $history_raw->each(function ($item) use ($history, $node) {
            $nodes = collect(json_decode($item->nodes));
            $status = 1; //accepted

            $record = [];

            // Check new format
            if ($nodes->has('accepted') && $nodes->has('rejected')) {
                // Check accepted first
                $accepted = collect($nodes->get('accepted'))
                    ->where('node_id', '=', $node->id);

                if ($accepted->count() > 0) {
                    $record = $accepted;
                } else {
                    $status = 0;
                    $record = collect($nodes->get('rejected'))
                        ->where('node_id', '=', $node->id);
                }
            } else {
                $record = $nodes->where('node_id', '=', $node->id);
            }
			
            // Check if record retrieved successfully or throw error.
            if ($record->count() >= 1) {
                $position = $record->first()->position;
				
                $history->push($this->parseHistoryItem($item, $position, $status));
				
            } else {
                throw new \Exception('Error Retrieving history item. Number of records not equal one.');
            }
        });

        return $history;
    }

    /*
         * Object Id
         * 1 - Normal purchase
         * 2 - Update nodes
         * 3 - Purchased before being added to network
         * 4 - Decrease from network (Move)
         * 5 - Add to network (Move)
         * */

    public function parseHistoryItem($item, $position, $status = 0)
    {
//        $nodeRepository = app(UserNodeRepository::class);

        $result = collect();
        $model = $item->nodeModel();

        $result->id = $item->id;
        $result->put('type', $item->object_type);
        $result->put('amount', $item->amount);
        $result->put('name', $item->history_type_name);
        $result->put('currency', 'bv');
        $result->put('position', $position);

        $node = $model::find($item->node_id);
        $result->put('node', $node);

        if (in_array($item->object_type, [2, 3])) {
            $user = $node->user;
            $result->put('user', $user);
        } else {
            $order = Order::find($item->object_id);
            $result->put('order', $order);
        }

        $result->put('status', $status);

        $result->put('created_at', $item->created_at);

        return $result;

    }


    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
//        $this->pushCriteria(app(RequestCriteria::class));
    }
}
