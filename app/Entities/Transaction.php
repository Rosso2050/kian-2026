<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:20 AM
 */

namespace App\Entities;


use App\Entities\Finance\Installment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Expression as raw;


class Transaction extends Model
{
    public $timestamps = false;

    protected $table = "transactions";

    protected $fillable = [
        'transId',
        'fromId',
        'toId',
        'type',
        'cashAmount',
        'BvAmount',
        'affecting',
        'category_id',
        'hide',
        'currency_code',
        'cash_amount_egp',
        'exchange_rate_to_egp',
        'commission_plan_id',
        'beneficiary_group_id',
    ];

    protected $dates = [
        'timestamp'
    ];

    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function to()
    {
        return $this->belongsTo(User::class, 'toId');
    }
    public function dc_id()
    {
        return $this->belongsTo(User::class, 'affecting');
    }
    public function installment()
    {
        return $this->belongsTo(Installment::class, 'affecting');
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'fromId');
    }

    public function commissionPlan()
    {
        return $this->belongsTo(CommissionPlan::class, 'commission_plan_id');
    }

    public function beneficiaryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'beneficiary_group_id');
    }

    public function paycheck()
    {
        return $this->hasOne(Paycheck::class, 'transId');
    }

    public function node()
    {
        return $this
            ->belongsTo(UserNode::class, 'affecting');
    }

    public function order()
    {
        return $this
            ->belongsTo(Order::class, 'affecting');
    }

    public function EMoney_order()
    {
        return $this
            ->belongsTo(Order::class, 'affecting')->where('type',3);
    }

    public function bonus()
    {
        return $this->belongsToMany(
            Bonus::class,
            'user_bonuses',
            'transaction_id',
            'bonus_id'
        )->withTimestamps();
    }

    public function scopeHasBv($query)
    {
        return $query->where('bvAmount', '<', 0);
    }

    public function scopeInWeek($query, Week $week)
    {
        return $query->whereBetween('timestamp', [$week->start_date, $week->end_date]);
    }

    public function scopeGroupByWeek($query)
    {
        $raw = "YEARWEEK(CONVERT_TZ(`transactions`.`timestamp`, '" . CURRENT_TZ . "','" . TZ . "'), 2)";
        return $query
            ->addSelect('id')
            ->addSelect('transId')
            ->addSelect('affecting')
            ->addSelect('timestamp')
            ->addSelect(new raw('SUM(cashAmount) as total_cash'))
            ->addSelect(new raw('COUNT(1) as total_count'))
            ->groupBy([new raw($raw)]);
    }

    public function scopeGroupByNode($query)
    {
        return $query->groupBy(['affecting']);
    }

    public function scopeCashOnly($query)
    {
        return $query->where('cashAmount', '>', 0);
    }

    public function scopeCycleOnly($query)
    {
        return $query->where('cashAmount', '=', 0);
    }

    public function transType()
    {
        return $this->belongsTo(TransactionType::class, 'type');
    }
}