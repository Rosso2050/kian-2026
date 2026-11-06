<?php

namespace App\Entities;

use Illuminate\Database\Eloquent\Model;

class RefundUserAcknowledgment extends Model
{
    protected $fillable = [
        'user_id',
        'voice_recording',
        'transfer_image',
        'signed_acknowledgment',
        'uploaded_by_admin_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by_admin_id');
    }

    public function voiceUrl(): ?string
    {
        if (!$this->voice_recording) {
            return null;
        }

        return asset('uploads/refund_users/voice/' . $this->voice_recording);
    }

    public function transferImageUrl(): ?string
    {
        if (!$this->transfer_image) {
            return null;
        }

        return asset('uploads/refund_users/transfers/' . $this->transfer_image);
    }

    public function signedAcknowledgmentUrl(): ?string
    {
        if (!$this->signed_acknowledgment) {
            return null;
        }

        return asset('uploads/refund_users/signed/' . $this->signed_acknowledgment);
    }

    public function signedAcknowledgmentIsImage(): bool
    {
        if (!$this->signed_acknowledgment) {
            return false;
        }

        $ext = strtolower(pathinfo($this->signed_acknowledgment, PATHINFO_EXTENSION));

        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
    }
}
