<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Advertisement extends Model
{
    use HasFactory;

  protected $fillable = [
        'title',
        'category',
        'description',   
        'videoUrl',
        'duration',
        'status',
        'display_order',  
        'trackinfo'
    ];

     /* protected $fillable = ['title', 'videoUrl', 'duration', 'status'];*/

   public function adStats()
{
    return $this->hasMany(AdStat::class, 'advertisement_id');
}
}
