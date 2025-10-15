<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsEntry extends Model
{
    use HasFactory;
      protected $table = 'news';

    protected $fillable = [
        'url','headline', 'content', 'newspaper_name', 'page_no', 'newspaper_date','category', 'classification','screenshot_path'
    ];
}