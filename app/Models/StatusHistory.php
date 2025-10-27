<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    protected $table = 'status_history';
    public $incrementing = false; protected $keyType = 'string'; public $timestamps = false;
    protected $fillable = ['id','entity_type','entity_id','status','changed_by','changed_at','note'];
}
