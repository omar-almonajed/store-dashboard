<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * العلاقة بين التصنيف والمنتجات
     * كل تصنيف له عدة منتجات
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function dishes()
   {
    return $this->hasMany(Dish::class);
   }


    /**
     * الحقول القابلة للتعبئة (Mass Assignable)
     */
    protected $fillable = ['name'];
}
