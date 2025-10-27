<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;

    protected $table = 'division';
    protected $fillable = ['code', 'name'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'division_id');
    }

    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class, 'division_id');
    }
}
