<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class FawaterkPayment extends Model
{
    protected $table = 'fawaterk_payments';

    protected $fillable = [
        'user_id',
        'order_id',
        'status',
        'amount',
        'currency',
        'intent_key',
        'invoice_id',
        'invoice_key',
        'payment_method',
        'reference_number',
        'payment_url',
        'cart_snapshot',
        'request_payload',
        'response_payload',
        'webhook_payload',
        'paid_at',
        'failed_at',
    ];

    protected $dates = [
        'paid_at',
        'failed_at',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function getCartSnapshotAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setCartSnapshotAttribute($value)
    {
        $this->attributes['cart_snapshot'] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getRequestPayloadAttribute($value)
    {
        return $value ? json_decode($value, true) : null;
    }

    public function setRequestPayloadAttribute($value)
    {
        $this->attributes['request_payload'] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getResponsePayloadAttribute($value)
    {
        return $value ? json_decode($value, true) : null;
    }

    public function setResponsePayloadAttribute($value)
    {
        $this->attributes['response_payload'] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function getWebhookPayloadAttribute($value)
    {
        return $value ? json_decode($value, true) : null;
    }

    public function setWebhookPayloadAttribute($value)
    {
        $this->attributes['webhook_payload'] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function isPaid()
    {
        return $this->status === 'paid';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
