<?php

namespace App\Http\Controllers;

use App\Services\FrontService;
use App\Models\Shoe;
use App\Models\Category;
use App\Models\PromoCode;
use App\Models\ProductTransaction;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    protected $frontService;
        
    public function __construct(FrontService $frontService)
    {
        $this->frontService = $frontService;
    }

    public function index()
    {
        $data = $this->frontService->getFrontPageData();
        return view('front.index', $data);
    }

    public function details(Shoe $shoe)
    {
        return view('front.details', compact('shoe'));
    }
         
    public function category(Category $category)
    {
        $shoes = $category->shoes()->paginate(12);
        return view('front.category', compact('category', 'shoes'));
    }

    public function search()
    {
        $query = request('q');
        $results = $query ? $this->frontService->searchProducts($query) : [];
        return view('front.search', ['results' => $results, 'query' => $query]);
    }

    public function checkoutStep1(Shoe $shoe)
    {
        // Booking step
        session(['checkout_shoe_id' => $shoe->id]);
        return view('front.checkout.step1-booking', compact('shoe'));
    }

    public function checkoutStep2(Shoe $shoe, Request $request)
    {
        // Validate booking data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string',
            'promo_code' => 'nullable|string',
            'promo_discount' => 'nullable|integer',
        ]);

        // Save booking data to session and go to delivery
        session([
            'booking_name' => $request->input('name'),
            'booking_email' => $request->input('email'),
            'booking_phone' => $request->input('phone'),
            'booking_quantity' => $request->input('quantity'),
            'booking_size' => $request->input('size'),
            'booking_promo' => $request->input('promo_code'),
            'booking_promo_discount' => $request->input('promo_discount', 0),
        ]);
        return view('front.checkout.step2-delivery', compact('shoe'));
    }

    public function checkoutStep3(Shoe $shoe, Request $request)
    {
        // Validate delivery data
        $validated = $request->validate([
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal' => 'required|string|max:20',
            'phone' => 'nullable|string|max:20',
        ]);

        // Save delivery and go to review
        session([
            'delivery_address' => $request->input('address'),
            'delivery_city' => $request->input('city'),
            'delivery_postal' => $request->input('postal'),
            'delivery_phone' => $request->input('phone'),
        ]);
        return view('front.checkout.step3-review', compact('shoe'));
    }

    public function checkoutStep4(Shoe $shoe, Request $request)
    {
        // Display confirmation page
        return view('front.checkout.step4-confirm', compact('shoe'));
    }

    public function orderFinished(Shoe $shoe, Request $request)
    {
        // Validate payment method
        $request->validate([
            'payment_method' => 'required|string|in:BCA,Mandiri,Manual Transfer',
        ]);

        // Get data dari session
        $quantity = session('booking_quantity') ?? 1;
        $price = $shoe->price ?? 0;
        $discount = session('booking_promo_discount') ?? 0;
        $subTotal = $price * $quantity;
        $grandTotal = $subTotal - $discount;
        
        // Create product transaction record
        $transaction = ProductTransaction::create([
            'name' => session('booking_name'),
            'email' => session('booking_email'),
            'phone' => session('booking_phone'),
            'booking_trx_id' => ProductTransaction::generateUniqueTrxId(),
            'address' => session('delivery_address'),
            'city' => session('delivery_city'),
            'post_code' => session('delivery_postal'),
            'shoe_id' => $shoe->id,
            'shoe_size' => session('booking_size', '45'),
            'quantity' => $quantity,
            'sub_total_amount' => $subTotal,
            'discount_amount' => $discount,
            'grand_total_amount' => $grandTotal,
            'is_paid' => false,
        ]);

        // Clear session data
        session()->forget(['booking_name', 'booking_email', 'booking_phone', 'booking_quantity', 
                          'booking_size', 'booking_promo', 'booking_promo_discount',
                          'delivery_address', 'delivery_city', 'delivery_postal', 
                          'delivery_phone', 'payment_method', 'payment_proof']);
        
        // Order data untuk display
        $orderData = [
            'shoe' => $shoe,
            'transaction' => $transaction,
            'customer_name' => $transaction->name,
            'customer_email' => $transaction->email,
            'customer_phone' => $transaction->phone,
            'delivery_address' => $transaction->address,
            'delivery_city' => $transaction->city,
            'quantity' => $transaction->quantity,
            'total_price' => $transaction->grand_total_amount,
            'booking_id' => $transaction->booking_trx_id,
        ];
        
        return view('front.order-finished', array_merge(compact('shoe'), $orderData));
    }

    public function delivery()
    {
        return view('front.delivery');
    }

    public function validatePromo(Request $request)
    {
        $promoCode = $request->input('promo_code');
        
        // Find promo code in database
        $promo = PromoCode::where('code', strtoupper($promoCode))->first();
        
        if ($promo) {
            return response()->json([
                'success' => true,
                'discount' => $promo->discount_amount,
                'message' => 'Promo code applied successfully'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'discount' => 0,
                'message' => 'Invalid or expired promo code'
            ]);
        }
    }
}
