<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Support\PhoneNumberValidator;

class PhoneNumber extends Model
{
    protected $fillable = ['country', 'number', 'state', 'country_code'];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];



    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            [$isValid, $country, $countryCode] = PhoneNumberValidator::validate($model->number);
            $model->country = $country;
            $model->country_code = $countryCode;
            $model->state = $isValid ? 'valid' : 'invalid';
        });
    }
}
