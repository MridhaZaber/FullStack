<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BlogPOst;

class BlogCategory extends Model
{
     protected $guarded=[];
     
     public function posts(){
          $this->hasMany(BlogPOst::class,'blogcat_id');
     }
}
