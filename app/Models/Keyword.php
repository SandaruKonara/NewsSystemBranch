<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Keyword extends Model
{
    use HasFactory;

    protected $table = 'keywords';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'short_name', 'description'];

    public function newspaperData()
    {
        return $this->hasMany(NewspaperData::class, 'keyword_id');
    }

    public function socialmediaVideoData()
    {
        return $this->hasMany(Video::class, 'keyword_id');
    }

    public function socialmediaData()
    {
        return $this->hasMany(SocialMediaData::class, 'keyword_id');
    }

    public function radiochannelData()
    {
        return $this->hasMany(Radiochanneldata::class, 'keyword_id');
    }

    public function websiteData()
    {
        return $this->hasMany(WebData::class, 'keyword_id');
    }

    public function telechannelData()
    {
        return $this->hasMany(TelechannelData::class, 'keyword_id');
    }

    public function teleVideoData()
    {
        return $this->hasMany(TeleVideo::class, 'keyword_id');
    }
}
