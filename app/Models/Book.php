<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
class Book extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
