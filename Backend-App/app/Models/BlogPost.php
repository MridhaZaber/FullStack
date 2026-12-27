<?php

namespace App\Models;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $guarded = [];
    public function blog()
    {
        return $this->belongsTo(BlogCategory::class,'blogcat_id','id');
    }
}
