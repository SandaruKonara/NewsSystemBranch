<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NewsImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'newspaper_data_id',
        'image_path',
        'original_name',
        'sort_order'
    ];

    public function newspaperData()
    {
        return $this->belongsTo(NewspaperData::class, 'newspaper_data_id');
    }
}
