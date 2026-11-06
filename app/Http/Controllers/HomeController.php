<?php

namespace App\Http\Controllers;

use App\Entities\Rank;
use App\Entities\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        return view('home');
    }

    public
    function addBvToNode($node, $position, $bv)
    {
        if ($node->active == 0)
            return false;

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

   public function create_user_rank()
    {
        ini_set('max_execution_time', 0);
        $users = User::
        where(function ($where){
          $where->whereHas('userRank',function ($q){
              $q->where('rank_id', '<', 2);
          })
              ->orwhereDoesnthave('userRank');
        })
            ->whereHas('PrimaryNode',function ($q){
                $q->where('active','!=',0);
            })
            ->whereHas('directs')
            
            ->get(['id','ref_id']);

        foreach ($users as $user) {
            $directs = $user->directs()
                ->where('created_at','<','2025-07-01')
                ->where('is_qualified', 1)->get()->count();
dump($user->ref_id);
            $baseRank = Rank::find(1);
            if($directs>32){
                $baseRank = Rank::find(6);
            }elseif ($directs>24){
                $baseRank = Rank::find(5);
            }elseif ($directs>16){
                $baseRank = Rank::find(4);
            }elseif ($directs>10){
                $baseRank = Rank::find(3);
            }elseif ($directs>4){
                $baseRank = Rank::find(2);
            }

            if(is_null($user->userRank) || $baseRank->id>1){
                if($user->addRank($baseRank, true)){
                $user->isQualified();
                $user->isTriple();
                

                $userRank = $user->userRank;
                $userRank->created_at='2025-07-01 00:00:00';$userRank->save();
                $userRank->updateCaches();
				}
            }


        }
        dd(1);
    }


    public function test__dont_run_it()
    {
        ini_set('max_execution_time', 0);
        $users = User::all()->filter(function ($user) {
            return ($user->block==1 || ($user->nodes->count() > 3 && $user->nodes->first()->active == 4));
        });

        foreach ($users as $user) {
            $nodes = $user->nodes->where('type', 3);

            foreach ($nodes as $node) {
                $bv = 30;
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
                    $parent->recalculateBv();

                }
            }
            dump($user->ref_id);
        }
        dd(2);
    }
}
