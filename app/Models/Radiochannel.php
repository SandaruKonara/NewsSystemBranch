<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Radiochannel extends Model
{
    use HasFactory;

    protected $table='radiochannels';
    protected $primarykey='id';
    protected $fillable=['name'];

    public function radiochannelData()
    {
        return $this->hasMany(Radiochanneldata::class, 'radiochannel_id');
    }

}
