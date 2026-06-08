<?php

namespace App\Models;

use App\Models\Concerns\HasManualId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, HasManualId;

    protected $fillable = ['code', 'name', 'description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
