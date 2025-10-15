<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Website extends Model
{
    use HasFactory;

    protected $table='websites';
    protected $primarykey='id';
    protected $fillable=['name', 'url'];

    public function websiteData()
    {
        return $this->hasMany(WebData::class, 'website_id');
    }

    public function websitevideoData()
    {
        return $this->hasMany(WebVideo::class, 'website_id');
    }
}
