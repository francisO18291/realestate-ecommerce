<?php

namespace App\Models;

use App\Models\Categories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class product extends Model
{
    use HasFactory;
    protected $table = 'products';

    protected $fillable = [
        'name','description','price','stock','image'
    ];

    public function categories(){
        return $this->belongsTo(Categories::class);
    }
}
