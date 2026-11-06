<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 9/16/18
 * Time: 1:42 PM
 */

namespace App\Traits\Node;


use App\Entities\Transaction;
use App\Exceptions\NetworkException;

trait Binary
{
    protected $plans = [
        1 => [
            'name' => 'Plan 1',
            'bv_balance' => 30,
            'check_value' => 300,
            'cycles' => false,
            'activation_types' => [
                0 => ['id' => 0, 'name' => 'Inactive', 'bv' => 0, 'dc' => 0, 'active' => false],
//                1 => ['id' => 1, 'name' => 'Bronze', 'bv' => 5, 'dc' => 0, 'active' => false],
//                2 => ['id' => 2, 'name' => 'Silver', 'bv' => 10, 'dc' => 50, 'active' => false],
                3 => ['id' => 3, 'name' => 'Gold', 'bv' => 20, 'dc' => 150, 'active' => false],
                4 => ['id' => 4, 'name' => 'Star', 'bv' => 30, 'dc' => 300, 'active' => true],
//                5 => ['id' => 5, 'name' => 'DOX FOR ALL', 'bv' => 1, 'dc' => 0, 'active' => false],
                6 => ['id' => 6, 'name' => 'Jenior', 'bv' => 0, 'dc' => 0, 'active' => false],
//                7 => ['id' => 7, 'name' => 'TRIO', 'bv' => 3, 'dc' => 50, 'active' => true],

                // Custom Made
//                8 => ['id' => 8, 'name' => 'Custom', 'bv' => 10, 'dc' => 0, 'active' => false],
            ],
            'max_outs' => [
                1 => 25,
                2 => 75,
                3 => 80,
                4 => 80,
                5 => 10,
                6 => 40,
                7 => 25,
                8 => 50
            ]
        ],
        2 => [
            'name' => 'Plan 2',
            'bv_balance' => 30,
            'check_value' => 300,
            'cycles' => false,
            'activation_types' => [
                0 => ['id' => 0, 'name' => 'Inactive', 'bv' => 0, 'dc' => 0, 'active' => false],
//                1 => ['id' => 1, 'name' => 'Bronze', 'bv' => 5, 'dc' => 0, 'active' => false],
//                2 => ['id' => 2, 'name' => 'Silver', 'bv' => 10, 'dc' => 50, 'active' => false],
                3 => ['id' => 3, 'name' => 'Gold', 'bv' => 20, 'dc' => 150, 'active' => false],
                4 => ['id' => 4, 'name' => 'Star', 'bv' => 30, 'dc' => 300, 'active' => true],
//                5 => ['id' => 5, 'name' => 'DOX FOR ALL', 'bv' => 1, 'dc' => 0, 'active' => false],
                6 => ['id' => 6, 'name' => 'Jenior', 'bv' => 0, 'dc' => 0, 'active' => false],
//                7 => ['id' => 7, 'name' => 'TRIO', 'bv' => 3, 'dc' => 50, 'active' => true],

                // Custom Made
//                8 => ['id' => 8, 'name' => 'Custom', 'bv' => 10, 'dc' => 0, 'active' => false],
            ],
            'max_outs' => [
                1 => 25,
                2 => 75,
                3 => 80,
                4 => 80,
                5 => 10,
                6 => 40,
                7 => 25,
                8 => 50
            ]
        ],
        3 => [
            'name' => 'Plan 2',
            'bv_balance' => 30,
            'check_value' => 300,
            'cycles' => false,
            'activation_types' => [
                0 => ['id' => 0, 'name' => 'Inactive', 'bv' => 0, 'dc' => 0, 'active' => false],
//                1 => ['id' => 1, 'name' => 'Bronze', 'bv' => 5, 'dc' => 0, 'active' => false],
//                2 => ['id' => 2, 'name' => 'Silver', 'bv' => 10, 'dc' => 50, 'active' => false],
                3 => ['id' => 3, 'name' => 'Gold', 'bv' => 20, 'dc' => 150, 'active' => false],
                4 => ['id' => 4, 'name' => 'Star', 'bv' => 30, 'dc' => 200, 'active' => true],
//                5 => ['id' => 5, 'name' => 'DOX FOR ALL', 'bv' => 1, 'dc' => 0, 'active' => false],
                6 => ['id' => 6, 'name' => 'Jenior', 'bv' => 0, 'dc' => 0, 'active' => false],
//                7 => ['id' => 7, 'name' => 'TRIO', 'bv' => 3, 'dc' => 50, 'active' => true],

                // Custom Made
//                8 => ['id' => 8, 'name' => 'Custom', 'bv' => 10, 'dc' => 0, 'active' => false],
            ],
            'max_outs' => [
                1 => 30,
                2 => 80,
                3 => 80,
                4 => 80,
                6 => 40,
                7 => 50,
                8 => 50,
            ]
        ]
    ];

    // SCOPES

    public function getActivationTypes($plan)
    {
        return $this->plans[$plan] ? collect($this->plans[$plan]['activation_types']) : collect();
    }

    public function scopeOfUserType($query, $type)
    {
        return $query->whereHas('user', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }

    public function scopePrimary($query)
    {
        return $query->where('type', 1);
    }

    public function scopeSecondary($query)
    {
        return $query->whereIn('type', [2,3]);
    }

    public function scopeActive($query)
    {
        return $query->where('active', '<>', 0);
    }

    public function scopeInactive($query)
    {
        return $query->where('active', '=', 0);
    }

    public function scopeInNetwork($query)
    {
        return $query->whereNotNull($this->getParentColumnName());
    }

    public function getChecksCount($type = 'all')
    {
        $transactions = Transaction::where('affecting', '' . $this->id);

        if ($type == 'all')
            $transactions->whereIn('type',
                [
                    $this->transactionIds['checks'],
                    $this->transactionIds['flash_out']
                ]
            );
        elseif ('complimentary')
            $transactions->where('type', $this->transactionIds['checks'])
                ->where('hide', 2);

        return $transactions
            ->count();
    }

    // PLAN
    public function getPlanIdAttribute()
    {
        $node = $this->getModel();
        $user = $node->user;

        return $user->type;
    }

    /**
     * @return \Illuminate\Support\Collection
     * @throws NetworkException
     */
    public function getPlanAttribute()
    {
        $node = $this->getModel();
        $plan_id = $node->plan_id;

        if (!isset($this->plans[$plan_id]))
            throw new NetworkException('This user type has no Network Plan!');


        return collect($this->plans[$plan_id]);
    }

    // MAX OUT
    public function getMaxOutAttribute()
    {
        $node = $this->getModel();
        $planId = $node->plan_id;
        if ($node->active == 0) {
            return 0;
        }
        if (!isset($this->plans[$planId])) {
            return 0;
        }
        $plan = $this->plans[$planId];
        return isset($plan['max_outs'][$node->active]) ? $plan['max_outs'][$node->active] : 0;
    }

    // BALANCE
    public function getBvBalanceAttribute()
    {
        $node = $this->getModel();
        $planId = $node->plan_id;
        if (!isset($this->plans[$planId])) {
            return 0;
        }
        return $this->plans[$planId]['bv_balance'];
    }

    // ACTIVATION

    /**
     * @return mixed
     * @throws NetworkException
     */
    public function getActivationPackageAttribute()
    {
        $node = $this->getModel();
        $planId = $node->plan_id;
        $default = ['id' => 0, 'name' => 'Inactive', 'bv' => 0, 'dc' => 0, 'active' => false];
        if (!isset($this->plans[$planId])) {
            return $default;
        }
        $plan = $this->plans[$planId];
        if (!isset($plan['activation_types'][$node->active])) {
            return isset($plan['activation_types'][0]) ? $plan['activation_types'][0] : $default;
        }
        return $plan['activation_types'][$node->active];
    }

    public function getActivationNameAttribute()
    {
        $node = $this->getModel();
        $pkg = $node->activation_package;
        return isset($pkg['name']) ? $pkg['name'] : 'Inactive';
    }

    public function userIsAnnualExpired(): bool
    {
        $node = $this->getModel();
        if ((int) $node->uid <= 0) {
            return false;
        }

        $user = \App\Entities\User::find($node->uid, ['id', 'annual_expired', 'created_at']);
        if (!$user) {
            return false;
        }

        if ((int) $user->annual_expired === 1) {
            return true;
        }

        return user_owes_annual_renew($user);
    }

    public function getIsActiveAttribute()
    {
        $node = $this->getModel();
        if ((int) $node->active === 0) {
            return false;
        }

        return !$node->userIsAnnualExpired();
    }

}
