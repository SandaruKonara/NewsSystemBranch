<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebData extends Model
{
    use HasFactory;

    protected $table = 'web_data'; // Ensure this matches your database table name

    protected $primaryKey ='id';

    protected $fillable = [
        'headline',
        'content',
        'website_id',
        'url',
        'category_id',
        'classification_id',
        'keyword_id',
        'keyword',
        'photo',
        'date',
        'auther',
        'pdf_document'
        
        
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function classification()
    {
        return $this->belongsTo(Classification::class, 'classification_id');
    }

    public function website()
    {
        return $this->belongsTo(Website::class, 'website_id');
    }

    // Use an alternate name to avoid confusion with the 'keyword' text column
    public function primaryKeyword()
    {
        return $this->belongsTo(Keyword::class, 'keyword_id');
    }

    public function images()
    {
        return $this->hasMany(WebImage::class, 'web_data_id')->orderBy('sort_order');
    }
}
