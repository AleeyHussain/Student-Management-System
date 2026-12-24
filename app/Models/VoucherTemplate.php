<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherTemplate extends Model
{
    protected $fillable = ['school_id', 'color', 'font', 'size', 'layout', 'language', 'bank_details', 'footer', 'style', 'logo_position', 'watermark', 'logo'];

    // The school's own design, else the super admin default, else the config
    public static function for(?int $schoolId): self
    {
        return static::where('school_id', $schoolId)->first()
            ?? static::whereNull('school_id')->first()
            ?? new static(config('voucher.defaults'));
    }
}
