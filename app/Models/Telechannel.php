<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Telechannel extends Model
{
    use HasFactory;

    protected $table='telechannels';
    protected $primarykey='id';
    protected $fillable=['name'];


    public function telechannelData()
    {
        return $this->hasMany(TelechannelData::class, 'telechannel_id');
    }

    public function TeleVideoData()
    {
        return $this->hasMany(TeleVideo::class, 'telechannel_id');
    }
    
}
