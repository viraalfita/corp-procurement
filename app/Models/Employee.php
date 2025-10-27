<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employee';
    protected $fillable = ['division_id', 'full_name', 'email', 'role', 'is_active'];

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class, 'requester_id');
    }

    public function approvals()
    {
        return $this->hasMany(Approval::class, 'approver_id');
    }
}
