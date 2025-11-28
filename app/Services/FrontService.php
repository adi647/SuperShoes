<?php

namespace App\Services;

use App\Models\Shoe;
use App\Models\Category;

class FrontService
{
    public function getFrontPageData()
    {
        return [
            'featured' => Shoe::where('is_popular', true)->latest()->take(5)->get(),
            'shoes' => Shoe::latest()->take(8)->get(),
            'categories' => Category::all(),
        ];
    }

    public function searchProducts($query)
    {
        return Shoe::where('name', 'LIKE', "%{$query}%")
            ->orWhere('about', 'LIKE', "%{$query}%")
            ->get();
    }
}
 