<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escrow extends Model
{
    use HasFactory;

    public function seller()
    {
        return $this->belongsTo(User::class,'seller_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class,'buyer_id');
    }

    public function disputer()
    {
        return $this->belongsTo(User::class,'disputer_id');
    }

    public function conversation()
    {
        return $this->hasOne(Conversation::class, 'escrow_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function milestones() {
        return $this->hasMany(Milestone::class);
    }


    public function scopeAccepted($query) {
        return $query->where('status', 2);
    }

    public function scopeNotAccepted($query) {
        return $query->where('status', 0);
    }

    public function scopeCompleted($query) {
        return $query->where('status', 1);
    }

    public function scopeDisputed($query) {
        return $query->where('status', 3);
    }

    public function scopeCanceled($query) {
        return $query->where('status', 4);
    }

    public function scopeCheckUser($query) {
        return $query->where(function ($q) {
            $q->orWhere('buyer_id', auth()->id())->orWhere('seller_id', auth()->id());
        });
    }

    public function restAmount() {
        return ($this->amount + $this->buyer_charge) - $this->funded_amount;
    }

    public function getEscrowStatusAttribute() {

        if ($this->status == 0) {
            $html = '<span class="badge badge--dark">' . trans("Not Accepted") . '</span>';
        } elseif ($this->status == 1) {
            $html = '<span class="badge badge--success">' . trans("Completed") . '</span>';
        } elseif ($this->status == 2) {
            $html = '<span class="badge badge--primary">' . trans("Accepted") . '</span>';
        } elseif ($this->status == 3) {
            $html = '<span class="badge badge--danger">' . trans("Disputed") . '</span>';
        } else {
            $html = '<span class="badge badge--warning">' . trans("Cancelled") . '</span>';
        }

        return $html;
    }

}
