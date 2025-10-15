<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TelechannelImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'telechannel_data_id',
        'image_path',
        'original_name',
        'sort_order'
    ];

    public function telechannelData()
    {
        return $this->belongsTo(TelechannelData::class, 'telechannel_data_id');
    }
}
