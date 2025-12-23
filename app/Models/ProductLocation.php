<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLocation extends Model
{
    protected $table = 'product_locations';
    protected $primaryKey = 'id';
    public $timestamps = false;

    public static function totalCount(): int
    {
        return (int) static::count();
    }
}
