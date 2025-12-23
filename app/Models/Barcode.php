<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barcode extends Model
{
    protected $table = 'barcodes';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'id_product',
        'id_product_locations',
        'sn',
        'date',
        'status',
    ];

    public static function totalCount(): int
    {
        return (int) static::count();
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }

    public function location()
    {
        return $this->belongsTo(ProductLocation::class, 'id_product_locations', 'id');
    }
}
