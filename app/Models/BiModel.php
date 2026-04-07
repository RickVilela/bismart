<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiModel extends Model
{
    use HasFactory;

    protected $table = 'bi_models';

    protected $fillable = [
        'name',
        'category',
        'description',
        'embed_url',
        'icon',
    ];
}
