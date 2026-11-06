<?php

namespace App\Jobs;

use App\Entities\User;

class ChangeIds extends Job
{
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $users = User::with('old');

        $except = [
            'DOX',
            'DOXDS',
            'DOX1',
            'vigor13',
            'DOX69',
            'DOX9991',
            'DOX777',
            'DOX1692',
            'DOX111',
            'DOX1562',
            'DOX1929',
            'DOX9570',
            'DOX1289',
            'DOX58697',
            'ADMIN001',
            'ADMINX',
            'ADMIN002',
            'ADMIN003',
            'ACCADMIN',
            'OrderAdmin',
            'SM01',
            'SM02',
            'SM03',
            'SM04',
            'SM05',
            'SMALEX',
            'SMALEX2',
            'SMBSF',
            'SMDAM',
            'SMGIZA',
            'SMKID',
            'SMMAN',
            'SMMON',
            'SMSTOCK',
            'SMSUHAG'
        ];

        $users->each(function ($user) use ($except) {

            $teams = [
                1 => 'X',
                2 => 'F'
            ];

            if (!$user->old) {

                if (!$user->ref_id) {
                    $user->ref_id = generateRandomString(10);
                    $user->save();
                }

                if (!in_array($user->team_id, [1, 2])) {
                    $user->team_id = 1;
                    $user->save();
                }

                # Create Data
                $user->old()->create([
                    'user_id' => $user->id,
                    'ref_id' => $user->ref_id,
                    'password' => $user->password,
                    'pin' => $user->pin,
                    'attempts' => 0
                ]);

                # Modify User

                if (!in_array($user->ref_id, $except))
                    $user->ref_id = $this->newId($teams[$user->team_id]);

                $user->password = bcrypt(generateRandomString(10));
                $user->pin = bcrypt(generateRandomString(6));

                $user->save();

            }

        });
    }

    public function newId($team)
    {
        $id = $this->generateId('', $team);
        $duplicate = User::where('ref_id', $id)->first();

        if ($duplicate)
            return $this->newId($team);
        else
            return $id;
    }

    public function generateId($sep = '', $team)
    {
        $syl = ['NC', 'MO', 'GD', 'BA', 'AT', 'HA'];
        $numbers = range(0, 9);

        return $team . $sep
            . $this->randFromRange($syl) . $sep
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers)
            . $this->randFromRange($numbers);
    }

    public function randFromRange($item)
    {
        return $item[rand(0, count($item) - 1)];
    }
}