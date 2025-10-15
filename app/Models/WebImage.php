<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WebImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'web_data_id',
        'image_path',
        'original_name',
        'sort_order'
    ];

    public function webData()
    {
        return $this->belongsTo(WebData::class, 'web_data_id');
    }
}
