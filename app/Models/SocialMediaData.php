<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMediaData extends Model
{
    use HasFactory;

    protected $table = 'socialmedia_data'; // Ensure this matches your database table name

    protected $primaryKey ='id';

    protected $fillable = [
        'photo',
        'headline',
        'content',
        'socialmedia_id',
        'category_id',
        'classification_id',
        'keyword_id',
        'keyword',
        'url', 
        'author',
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
        return $this->belongsTo(SocialMedia::class, 'socialmedia_id');
    }

    // Use a different name to avoid colliding with the 'keyword' text column
    public function primaryKeyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }

    public function images()
    {
        return $this->hasMany(SocialMediaImage::class, 'socialmedia_data_id')->orderBy('sort_order');
    }
 
}
