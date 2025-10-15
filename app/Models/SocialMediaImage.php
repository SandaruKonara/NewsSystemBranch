<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialMediaImage extends Model
{
    use HasFactory;

    protected $table = 'socialmedia_images';

    protected $fillable = [
        'socialmedia_data_id',
        'image_path',
        'original_name',
        'sort_order'
    ];

    public function socialMediaData()
    {
        return $this->belongsTo(SocialMediaData::class, 'socialmedia_data_id');
    }
}
