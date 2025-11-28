<?php

namespace App\Repositories\Contracts;

interface CategoryRepositoryInterface
{
    public function getPopularShoes($limit);

    public function getAllNowShoes();

    public function find($sid);

    public function getPrice($ticketId);
}