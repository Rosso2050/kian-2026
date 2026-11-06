<?php

namespace App\Console\Commands;

use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\Rank;
use App\Entities\UserCard;
use App\Entities\UserNode;
use App\Entities\UserNode as Network;
use App\Entities\UserNodeBv;
use App\Repositories\TransactionRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutoActivate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'AutoActivate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'AutoActivate';

    /**
     * Create a new command instance.
     *
     * @return void
     */


    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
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
    public function handle()
    {
		ini_set('max_execution_time', 0);
	ini_set("memory_limit", "-1");
    
//  $users = User::doesntHave('nodes')

//              ->get();

//          $count = 0;
//          $errors = [];

//          foreach ($users as $user) {
//              try {
//                  $user->createBinaryNodes(3);
//                  $count++;
//              } catch (\Exception $e) {
//                  $errors[] = "User {$user->id}: " . $e->getMessage();
//              }
//          }

//          return [
//              'status' => 'done',
//              'processed_count' => $count,
//              'total_found' => $users->count(),
//              'errors' => $errors
//          ];
//          dd(22);

        // $user = User::findorfail(4697);
        // $user_nodes = $user->nodes;
        // $activation_id = $user->getTransactionIdByKey('activation');
        // $activation = ['cost' => 0, 'package' => 6, 'activation_id' => $activation_id];

        // bulk_activate($user, $activation, 7, $user_nodes);


        // dd(4);
        

        $start = Carbon::now();

        if (!Network::isValidNestedSet()) {
              // 1. تصفير القيم تماماً
            Network::query()->update(['lft' => null, 'rght' => null]);
            print "Started: " . $start . "\r\n";
            // 2. محاولة إعادة البناء مرة أخرى
            Network::rebuild();
            
            
            
            print "Rebuilding... \r\n";
            print "Started: " . $start . "\r\n";

            $end = Carbon::now();
            print "Ended: " . $end . "\r\n";

            print "Valid: " . (Network::isValidNestedSet() ? 'Yes' : 'No') . "\r\n";

            print "Done in: " . $start->diffForHumans($end, true) . "\r\n";
        }
        
// 		$users = User::whereDoesnthave('userRanks')->whereHas('PrimaryNode')->get();

//         foreach ($users as $user) {
//             $directs = $user->directs()
//                 ->where('created_at','<','2025-07-01')
//                 ->where('is_qualified', 1)->get()->count();
//             $baseRank = Rank::find(1);
//             if ($directs >= 4 && $directs < 10) {
//                 $baseRank = Rank::find(2);
//             } elseif ($directs >= 10 && $directs < 16) {
//                 $baseRank = Rank::find(3);
//             } elseif ($directs >= 24 && $directs < 24) {
//                 $baseRank = Rank::find(4);
//             } elseif ($directs >= 32 && $directs < 32) {
//                 $baseRank = Rank::find(5);
//             } elseif ($directs > 32) {
//                 $baseRank = Rank::find(6);
//             }


//             $user->addRank($baseRank, true);
//             $user->isQualified();
//             $user->isTriple();
//             dump($user->ref_id);

//             $userRank = $user->userRank;
//             $userRank->created_at='2025-07-01 00:00:00';$userRank->save();
//             $userRank->updateCaches();

//         }
		
// 			dump('building');
//                 UserNode::rebuild(true);
        
        $users = User::whereHas('primaryNode', function ($q) {
            $q->where('active', 0)->whereNotNull('pid');
        })
			->where('hold_activation', 0)
            ->whereHas('add_to_network_transaction')
			->orderBy('created_at','desc')->get();
        foreach ($users as $index => $user) {
			
			dump($user->ref_id);
            $bv_balance = getTotalBV($user->id);

            if (intval($bv_balance) >= 30) {
				dump($user->ref_id);
                $user->update(['hold_activation' => 1]);

                $bv_balance = getTotalBV($user->id);

                if ($bv_balance < 30) {
                    return false;
                }
                $node_count = $bv_balance / 30;

                $user_nodes = $user->nodes;
                $activation_id = $user->getTransactionIdByKey('activation');
                $activation = ['cost' => 30, 'package' => 4, 'activation_id' => $activation_id];
                if ($node_count == 3) {
                    foreach ($user_nodes->where('active', 0)->whereIn('name', [1, 2, 3]) as $item) {
                        $activation['node'] = $item;
                        node_activate($user, $activation);
                    }

                    foreach ($user_nodes as $node) {
                        $node->recalculateBv();
                    }

                } else {
                    bulk_activate($user, $activation, $node_count, $user_nodes);
                }
                $user->update(['hold_activation' => 0]);
				Log::info("Activated : {$user->ref_id} ");
            }

        }
        //TODO Check User ranks
        $users = User::whereDoesnthave('userRanks')->get();
        foreach ($users as $user) {
            $baseRank = Rank::find(1);

            $user->addRank($baseRank, true);
            $user->isQualified();
            $user->isTriple();
        }
    }


}
