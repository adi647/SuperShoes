<<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Snap;

class PaymentController extends Controller
{
    public function createPayment(Request $request)
    {
        // Contoh data transaksi (cekout)
        $orderId = 'ORDER-' . time();
        $grossAmount = 150000; // contoh harga 150 ribu

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => 'Andrew',
                'email' => 'andrew@example.com',
                'phone' => '08123456789',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'snapToken' => $snapToken,
            'order_id' => $orderId
        ]);
    }
}
