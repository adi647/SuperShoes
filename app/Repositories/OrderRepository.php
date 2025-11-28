<?php

namespace App\Repositories;

use App\Models\ProductTransaction;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Facades\Session;

class OrderRepository implements OrderRepositoryInterface
{
    public function CreateProductTransaction(array $data)
    {
        return ProductTransaction::create($data);
    }

    public function findByTrxIdAndPhoneNumber($bookingTrxId, $phoneNumber)
    {
        return ProductTransaction::where('booking_trx_id', $bookingTrxId)
                                  ->where('phone_number', $phoneNumber)
                                  ->first();
    }

    public function saveToSession(array $data)
    {
        Session::put('orderdata', $data);
    }

    public function getOrderDataFromSession()
    {
        return Session::get('orderdata', []);
    }

    public function updateSessionData(array $data)
    {
        $orderData = Session::get('orderdata', []);
        $orderData = array_merge($orderData, $data);
        Session::put('orderdata', $orderData);
    }
}   
