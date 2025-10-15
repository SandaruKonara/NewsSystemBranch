<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelechannelData extends Model
{
    use HasFactory;

    protected $table = 'telechannel_data'; // Ensure this matches your database table name

    protected $fillable = [
        'photo',
        'headline',
        'content',
        'url',
        'youtube_channel',
        'date',
        'telechannel_id',
        'category_id',
        'classification_id',
        'keyword_id',
        'keyword',
        'author'
       
    ];

    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function telechannel()
    {
        return $this->belongsTo(Telechannel::class, 'telechannel_id');
    }

    // Use an alternate relation name to avoid colliding with the 'keyword' text column
    public function primaryKeyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }

    // Many-to-many relationship with keywords
    public function keywords()
    {
        return $this->belongsToMany(Keyword::class, 'telechannel_data_keyword', 'telechannel_data_id', 'keyword_id');
    }

    public function images()
    {
        return $this->hasMany(TelechannelImage::class, 'telechannel_data_id')->orderBy('sort_order');
    }
 
}
