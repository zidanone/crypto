<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    public function escrow()
    {
        return $this->belongsTo(Escrow::class);
    }
    public function deposit()
    {
        return $this->hasOne(Deposit::class);
    }

    public function scopeUnFunded($query)
    {
        return $query->where('payment_status', 0);
    }
    public function scopeFunded($query)
    {
        return $query->where('payment_status', 1);
    }

    public function paymentStatusData(): Attribute
    {
        return new Attribute(
            get:fn () => $this->paymentStatusbadgeData(),
        );
    }

    public function paymentStatusbadgeData(){
        $html = '';
        if($this->payment_status == 1){
            $html = '<span class="badge badge--success">'.trans("Paid").'</span>';
        }else{
            $html = '<span class="badge badge--warning">'.trans("Unpaid").'</span>';
        }

        return $html;
    }



    public function paymentTypeStatus(): Attribute
    {
        return new Attribute(
            get:fn () => $this->paymentTypeBadgeData(),
        );
    }

    public function paymentTypeBadgeData(){
        $html = '';
        if($this->payment_type == 1){
            $html = '<span class="badge badge--success">'.trans("Wallet Payment").'</span>';
        }else{
            $html = '<span class="badge badge--warning">'.trans("Direct Payment").'</span>';
        }

        return $html;
    }
}
