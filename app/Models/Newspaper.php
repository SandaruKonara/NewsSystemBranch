<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Newspaper extends Model
{
    use HasFactory;

    protected $table='newspapers';
    protected $primarykey='id';
    protected $fillable=['name', 'contact_number', 'organization', 'contact_person'];

    public function newspaperData()
    {
        return $this->hasMany(NewspaperData::class, 'newspaper_id');
    }

   

}
