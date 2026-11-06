<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Entities\Rank;
use App\Entities\User;
use Illuminate\Http\Request;

class FixNetwork extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'FixNetwork';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
