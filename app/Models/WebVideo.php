<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebVideo extends Model
{    
    use HasFactory;

    protected $table = 'webvideo_data'; // Ensure this matches your database table name

    protected $fillable = ['video','url','website_id','headline','date','author', 'content','category_id','classification_id','keyword','keyword_id'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function website()
    {
        return $this->belongsTo(Website::class, 'website_id');
    }

    public function keyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }
}
