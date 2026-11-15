<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = ['asset_tag', 'name', 'status', 'user_id', 'type', 'brand', 'model', 'serial_number', 'specifications', 'purchase_date', 'warranty_expiry', 'location'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
