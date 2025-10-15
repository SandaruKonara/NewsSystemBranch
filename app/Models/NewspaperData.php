<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewspaperData extends Model
{
    use HasFactory;

    protected $table = 'newspaper_data'; // Ensure this matches your database table name

    protected $primaryKey ='id';
    protected $fillable = [
        'photo',
        'headline',
        'content',
        'newspaper_id',
        'category_id',
        'classification_id',
        'keyword_id',
        'keyword',
        'page_no',
        'newspaper_date',
        'author',
        'pdf_document',
        
    ];

    public function newspaper()
    {
        return $this->belongsTo(Newspaper::class, 'newspaper_id');
    }

public function category()
{
    return $this->belongsTo(Category::class);
}

public function classification()
{
    return $this->belongsTo(Classification::class);
}

// Use an alternate relation name to avoid colliding with the 'keyword' text column
public function primaryKeyword()
{
    return $this->belongsTo(Keyword::class, 'keyword_id');
}

public function images()
{
    return $this->hasMany(NewsImage::class, 'newspaper_data_id')->orderBy('sort_order');
}

}
