<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'art',
        'price',
        'quantity',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope для фильтрации по названию
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $name
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', 'like', "%{$name}%");
    }

    /**
     * Scope для фильтрации по артикулу
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $art
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByArt($query, $art)
    {
        return $query->where('art', 'like', "%{$art}%");
    }

    /**
     * Scope для фильтрации по цене
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param float $minPrice
     * @param float $maxPrice
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPriceRange($query, $minPrice = null, $maxPrice = null)
    {
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        
        return $query;
    }

    /**
     * Accessor для форматирования цены
     *
     * @return string
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, ',', ' ') . ' ₽';
    }

    /**
     * Accessor для проверки наличия товара
     *
     * @return bool
     */
    public function getInStockAttribute()
    {
        return $this->quantity > 0;
    }

    /**
     * Accessor для статуса товара
     *
     * @return string
     */
    public function getStatusAttribute()
    {
        if ($this->quantity == 0) {
            return 'Нет в наличии';
        } elseif ($this->quantity < 10) {
            return 'Заканчивается';
        } else {
            return 'В наличии';
        }
    }
}
