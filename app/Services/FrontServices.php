<?php

namespace App\Services;

use App\Models\Shoe;
use App\Models\Category;

class FrontService
{
    public function getFrontPageData()
    {
        return [
            'shoes' => Shoe::latest()->take(8)->get(),
            'categories' => Category::all(),
        ];
    }
}
