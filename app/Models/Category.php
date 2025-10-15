<?php

namespace App\Models;

use App\Http\Controllers\WebDataController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $table='categories';
    protected $primarykey='id';
    protected $fillable=['name','short_name'];

    public function newspaperData()
    {
        return $this->hasMany(NewspaperData::class, 'category_id');
    }

    public function socialmediaVideoData()
    {
        return $this->hasMany(Video::class, 'category_id');
    }

    public function socialmediaData()
    {
        return $this->hasMany(SocialMediaData::class, 'category_id');
    }

    public function radiochannelData()
    {
        return $this->hasMany(Radiochanneldata::class, 'category_id');
    }
    public function websiteData()
    {
        return $this->hasMany(WebData::class, 'category_id');
    }

    public function Telechanneldata()
    {
        return $this->hasMany(Telechanneldata::class, 'telechannel_id');
    }

    public function Televideodata()
    {
        return $this->hasMany(TeleVideo::class, 'telechannel_id');
    }
}
