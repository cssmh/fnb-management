<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['date', 'dealer_id', 'product_id', 'qty', 'employee_id', 'note'];

    public function dealer() { return $this->belongsTo(Dealer::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function employee() { return $this->belongsTo(Employee::class); }
}
