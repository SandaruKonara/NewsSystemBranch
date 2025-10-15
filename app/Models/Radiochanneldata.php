<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Radiochanneldata extends Model
{
    use HasFactory;

    protected $table='radiochannel_data';

    protected $fillable = ['audio','url','radiochannel_id','headline','auther','date','content','category_id','classification_id','keyword_id','keyword'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function radiochannel()
    {
        return $this->belongsTo(Radiochannel::class, 'radiochannel_id');
    }

    // Use a different relation name to avoid colliding with the 'keyword' attribute column
    public function primaryKeyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }
}