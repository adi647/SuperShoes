<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;

class ShoeRepository implements ShoeRepositoryInterface
{
    public function getPopularShoes($limit = 4)
    {
        return Shoe::where('is_popular', true)->take($limit)->get();
    }

    public function getAllNowShoes()
    {
        return Shoe::latest()->get();
    }

    public function find($sid)
    {
        return Shoe::find($sid);
    }

    public function getPrice($shoeId)
    {
        $shoe = $this->find($shoeId);
        return $shoe ? $shoe->price : 0;
    }
}
                    


    