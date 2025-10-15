<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialVideoShort extends Model
{
    use HasFactory;

    protected $table = 'socialvideoshort'; // Ensure this matches your database table name

    protected $fillable = [
        'video',
        'url',
        'socialmedia_id',
        'headline',
        'author',
        'content',
        'category_id',
        'classification_id',
        'keyword_id',
        'keyword',
        'date'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function socialmedia()
    {
        return $this->belongsTo(Socialmedia::class, 'socialmedia_id');
    }

    public function primaryKeyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }

    public function keyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }
}
