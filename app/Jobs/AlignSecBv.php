<?php

namespace App\Jobs;

use App\Entities\UserNode;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Output\StreamOutput;

class AlignSecBv extends Job
{
    protected $fix;

    /**
     * Create a new job instance.
     *
     * @param bool $fix
     */
    public function __construct($fix = false)
    {
        $this->fix = $fix;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ini_set("memory_limit", "-1");

        $node_repository = app('App\Repositories\UserNodeRepository');

        $nodes = UserNode::with(['user', 'bv', 'lastActivation'])->where([
//            ['type', '!=', 1],
            ['active', '>', 0]
        ])
            ->whereNotIn('uid', [25, 120])
            ->orderBy('id', 'desc')
            ->get();

        print 'Total Count: ' . $nodes->count() . "\n\r";

        $output = new StreamOutput(fopen('php://stdout', 'w'));
        $table = new Table($output);

        $table->setHeaders([
            'ID',
            'RefID',
            'Name',
            'Activation Date',
            'Pass',
            'Fixed'
        ]);

        foreach ($nodes as $node) {
            $fixed = false;
            $bv = $node->bv;
            $actual_bv = $node_repository
                ->simulateBvCache($node);

            if (
                $bv['total_bv_left'] != $actual_bv['total_bv_left']
                ||
                $bv['total_bv_right'] != $actual_bv['total_bv_right']
            )
                $pass = false;
            else
                $pass = true;


            if ($this->fix && $pass == false) {
                $bv->bv_left = $actual_bv['bv_left'];
                $bv->bv_right = $actual_bv['bv_right'];
                $bv->total_bv_left = $actual_bv['total_bv_left'];
                $bv->total_bv_right = $actual_bv['total_bv_right'];
                $bv->save();
                $fixed = true;
            }

            if ($pass == false) {
                $table->addRow([
                    $node->id,
                    $node->user->ref_id,
                    $node->name,
                    $node->lastActivation ? $node->lastActivation->timestamp : '-',
                    $pass ? '-' : 'X',
                    $fixed ? 'Fixed' : '-'
                ]);
            }

        }

        $table->render();
    }

}