<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TvChannelNewsData extends Model
{
    use HasFactory;

    protected $table = 'tv_news_data'; // Ensure this matches your database table name

    protected $fillable = [
        'photo',
        'name',
        'category',
        'classification',
        'date',
        'url',
        'headline',
        'content',
        'keyword',
        'author'
    ];
}