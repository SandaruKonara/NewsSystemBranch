<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TeleVideo extends Model
{    
    use HasFactory;

    protected $table = 'televideo_data'; // Ensure this matches your database table name

    protected $fillable = ['video',
                            'url',
                            'youtube_channel',
                            'date',
                            'telechannel_id',
                            'headline', 
                            'content',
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

    public function keyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }
}
