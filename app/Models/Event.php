<?php

namespace App\Models;

use App\Trait\CommonQueryScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory, CommonQueryScopes;
    protected $fillable = ['title','description','date','location','created_by'];

    public function creator() { 
        return $this->belongsTo(User::class, 'created_by'); 
    }
    public function tickets() { 
        return $this->hasMany(Ticket::class); 
    }
}
