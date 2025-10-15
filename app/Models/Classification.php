<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Classification extends Model
{
    use HasFactory;

    protected $table='classifications';
    protected $primarykey='id';
    protected $fillable=['name','short_name','Color'];

    public function newspaperData()
    {
        return $this->hasMany(NewspaperData::class, 'classification_id');
    }

    public function socialmediaVideoData()
    {
        return $this->hasMany(Video::class, 'classification_id');
    }

    public function socialmediaData()
    {
        return $this->hasMany(SocialMediaData::class, 'classification_id');
    }
    public function radiochannelData()
    {
        return $this->hasMany(Radiochanneldata::class, 'classification_id');
    }
    public function websiteData()
    {
        return $this->hasMany(WebData::class, 'classification_id');
    }

    public function Telechanneldata()
    {
        return $this->hasMany(Telechanneldata::class, 'classification_id');
    }


}
