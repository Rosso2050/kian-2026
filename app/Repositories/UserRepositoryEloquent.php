<?php

namespace App\Repositories;

use App\Entities\Order;
use App\Entities\Team;
use App\Entities\UserNode;
use Carbon\Carbon;
use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Repositories\UserRepository;
use App\Entities\User;
use App\Validators\UserValidator;

/**
 * Class UserRepositoryEloquent
 * @package namespace App\Repositories;
 */
class UserRepositoryEloquent extends BaseRepository implements UserRepository
{
    protected $timeline_types = [
        1 => 'Registered',
        2 => 'Added to Network',
        3 => 'EM Purchase',
        4 => 'Activated Node',
        5 => 'PC Purchase',
        6 => 'DS Purchase'
    ];

    protected $fieldSearchable = [
        'fullname' => 'like',
        'email' => 'like',
        'ref_id' => 'like',
        'mobile' => 'like',
        'national_id' => 'like',
        'old.ref_id' => 'like'
    ];

    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return User::class;
    }

    /**
     * @param User|int $user
     * @param string $order
     * @return static
     */
    public function timeline($user, $order = 'desc')
    {
        if (!get_class($user) == $this->model())
            $user = $this->find($user);

        $timeline = collect();

        # Add Registration Date
        $timeline->push([
            'action_id' => 1,
            'action_name' => $this->timeline_types[1],
            'date' => Carbon::parse($user->timestamp)
        ]);

        # Purchases
        $user->purchases->take(100)->each(function ($item) use ($timeline) {
            $order = Order::find($item->affecting);
            $timeline->push([
                'action_id' => 3,
                'action_name' => $this->timeline_types[3],
                'order' => $order,
                'bv' => abs($item->BvAmount),
                'date' => Carbon::parse($item->timestamp)
            ]);
        });

        # PC
        $user->pcPurchases->take(100)->each(function ($item) use ($timeline) {
            $order = Order::find($item->affecting);
            $timeline->push([
                'action_id' => 5,
                'action_name' => $this->timeline_types[5],
                'order' => $order,
                'pc' => abs($item->cashAmount),
                'date' => Carbon::parse($item->timestamp)
            ]);
        });

        # DC Purchase
        $user->dsPurchases->take(100)->each(function ($item) use ($timeline) {
            $order = Order::find($item->affecting);
            $timeline->push([
                'action_id' => 6,
                'action_name' => $this->timeline_types[6],
                'order' => $order,
                'pc' => abs($item->cashAmount),
                'date' => Carbon::parse($item->timestamp)
            ]);
        });

        # Added to network
        $user->addedToNetwork->each(function ($item) use ($timeline) {
            $user = $this->find($item->fromId);
            $by_user = $this->find($item->toId);
            $timeline->push([
                'action_id' => 2,
                'action_name' => $this->timeline_types[2],
                'user' => $user,
                'by_user' => $by_user,
                'date' => Carbon::parse($item->timestamp)
            ]);
        });

        # Nodes Activation
        $activations = $user
            ->nodes()
            ->with('activation')
            ->get()
            ->pluck('activation');

        $activations->each(function ($item) use ($timeline) {
            if ($item->count() > 0) {
                $node = UserNode::find($item->first()->affecting);
                $timeline->push([
                    'action_id' => 4,
                    'action_name' => $this->timeline_types[4],
                    'node' => $node,
                    'bv' => $item->first()->BvAmount,
                    'date' => Carbon::parse($item->first()->timestamp)
                ]);
            }

        });

        if ($order == 'asc')
            return $timeline->sortBy('date');
        else
            return $timeline->sortByDesc('date');

    }

    public function createUser($data, $auto_generate_id = false)
    {
//        if ($data['type'] == 3)
//            $data['team_id'] = 7;

        if ($auto_generate_id)
            $data['ref_id'] = $this->newId($data['team_id'], $data['type']);

        return $this->create($data);
    }

    public function generateId($sep , $team)
    {
        $syl = ['BA', 'HA', 'MO', 'NA', 'AD', 'AL', 'AY', 'AH', 'RA', 'FK'];
        $numbers = range(0, 9);

        return ($team . $sep
            . $this->randFromRange($syl) . $sep
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers));
    }

    public function verifyPin($user, $pin)
    {
        return password_verify($pin, $user->pin);
    }

    private function newId($team_id, $type = 1)
    {
        if ($type == 1)
            $teams = Team::all()->pluck('title')->toArray();
        else if ($type == 2)
            $teams = [
                1 => 'D',
                2 => 'D'
            ];
        else if ($type == 3) {
            $teams = [
                1 => 'X',
                2 => 'F',
                7 => 'DX'
            ];
        }

        if (!isset($teams[$team_id]))
            $team = $teams[1];
        else
            $team = $teams[$team_id];

        $id = $this->generateId('k', $team);
        $duplicate = $this->findByField('ref_id', $id)->first();

        if ($duplicate)
            return $this->newId($team_id);
        else
            return $id;
    }

    private function randFromRange($item)
    {
        return $item[rand(0, count($item) - 1)];
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
}
