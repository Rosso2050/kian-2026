<?php


namespace App\Entities\Finance;


use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use Prettus\Repository\Traits\TransformableTrait;

/**
 * @property mixed id
 * @property integer user_id
 * @property User|null user
 * @property float total
 * @property integer percentage
 * @property integer status
 * @property Carbon created_at
 * @property Carbon updated_at
 */
class Installment extends Model implements Transformable
{
    use TransformableTrait;

    protected $table = 'installments';

    protected $transactionTypeId = 21;

    protected $fillable = [
        'total',
        'percentage',
        'status',
        'is_active',
        'description'
    ];

    public $statuses = [
        0 => 'Unpaid',
        1 => 'Paid'
    ];

    protected $payToId = -1;

    protected $casts = [
        'is_active' => 'boolean'
    ];

    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function transactions()
    {
        return $this->hasMany('App\Entities\Transaction',
            'affecting', 'id')
            ->where('type', $this->transactionTypeId)
            ->orderBy('timestamp','desc');
    }

    public function scopeInActive($q)
    {
        $q->where('is_active', false);
    }

    public function scopeActive($q)
    {
        $q->where('is_active', true);
    }

    public function scopeUnpaid($q)
    {
        $q->where('status', 0);
    }

    public function scopePaid($q)
    {
        $q->where('status', 1);
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getTotal()
    {
        return $this->total;
    }

    public function getPaid()
    {
        return (float)$this->transactions()->sum('cashAmount');
    }

    public function getPercentage()
    {
        return $this->percentage;
    }

    public function getRemaining()
    {
        return $this->getTotal() - $this->getPaid();
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public function deductFromAmount($amount)
    {
        $toDeduct = $this->getPercentage() ? floor($amount * ($this->getPercentage() / 100)) : $amount;

        // If nothing to deduct
        if ($this->getPercentage() == 0 || $toDeduct <= 0)
            return false;

        $remaining = $this->getRemaining();

        // If toDeduct > Remaining
        if ($toDeduct >= $remaining) {
            $toDeduct = $remaining;
            // Change status and save.
            $this->status = 1;
            $this->save();
        }


        return $this->createTransaction($toDeduct) ? true : false;
    }

    private function createTransaction($amount)
    {
        if ($amount > 0)
            return $this->transactions()->create([
                'transId' => generateRandomString(),
                'fromId' => $this->user_id,
                'toId' => $this->payToId,
                'type' => $this->transactionTypeId,
                'BvAmount' => 0.0,
                'cashAmount' => $amount,
                'affecting' => $this->id
            ]);
        else
            return null;
    }


}