<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Socialmedia extends Model
{
    use HasFactory;

    protected $table='socialmedias';
    protected $primarykey='id';
    protected $fillable=['name'];

    public function socialmediaVideoData()
    {
        return $this->hasMany(Video::class, 'socialmedia_id');
    }

    public function socialmediaData()
    {
        return $this->hasMany(SocialMediaData::class, 'socialmedia_id');
    }
}
