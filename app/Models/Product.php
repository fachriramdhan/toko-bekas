<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subcategory_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'condition',
        'status',
        'whatsapp_link',
        'shopee_link',
        'views'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'views' => 'integer',
        'stock' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // Relationships
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function category()
    {
        return $this->subcategory->category();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    // Accessors
    public function getPrimaryImageUrlAttribute()
    {
        $primary = $this->primaryImage;
        return $primary ? asset('storage/' . $primary->image_path) : asset('images/no-image.png');
    }

   public function getFormattedPriceAttribute()
{
    return 'Rp ' . number_format((float)$this->price, 0, ',', '.');
}

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views');
    }
}