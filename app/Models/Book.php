<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $author
 * @property string $publisher
 * @property string $isbn
 * @property int $category_id
 * @property string $description
 * @property string|null $cover_image
 * @property int $stock
 * @property float $price_sale
 * @property float $price_rent
 * @property string $condition
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property Category $category
 */
class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'category_id',
        'description',
        'cover_image',
        'stock',
        'price_sale',
        'price_rent',
        'condition'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
