<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'interval_km',
    ];

    public function serviceRecords()
    {
        return $this->hasMany(ServiceRecord::class);
    }
}