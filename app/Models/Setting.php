<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value'
    ];

    // Method untuk mengambil setting
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    // Method untuk menyimpan setting
    public static function set($key, $value)
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    // Method untuk mengambil semua settings sebagai array
    public static function getAll()
    {
        return self::all()->pluck('value', 'key')->toArray();
    }

    // Method untuk mendapatkan nominal SPP
    public static function getSppNominal()
    {
        return (float) self::get('spp_nominal', 300000);
    }

    // Method untuk mendapatkan due date
    public static function getDueDate()
    {
        return (int) self::get('due_date', 10);
    }

    // Method untuk mendapatkan payment methods
    public static function getPaymentMethods()
    {
        $methods = self::get('payment_methods');
        return $methods ? json_decode($methods, true) : ['transfer', 'cash', 'e-wallet'];
    }
}