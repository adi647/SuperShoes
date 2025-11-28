<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustumerDateRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Shoe;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function saveOrder(StoreOrderRequest $request, Shoe $shoe)
    {
        $validated = $request->validated();
        $validated['shoe_id'] = $shoe->id;
        $this->orderService->beginOrder($validated);

        return redirect()->route('front.booking', $shoe->slug);
    }

    public function saveCustumerData(StoreCustumerDateRequest $request)
    {
        $validated = $request->validated();
        $this->orderService->saveCustomerDataToSession($validated);

        return redirect()->route('front.payment');
    }

    public function payment()
    {
        $date = $this->orderService->getOrderDetails();
        return view('front.payment', $date);
    }

    public function paymentConfirm(StorePaymentRequest $request)
    {
        $validated = $request->validated();
        $productTransactionId = $this->orderService->paymentConfirm($validated);
        
        if ($productTransactionId) {
            return redirect()->route('front.order_finished', $productTransactionId);
            } 

            return redirect()->route('front.index')->withErrors(['payment failed. Please try again.']);
        }        
}
