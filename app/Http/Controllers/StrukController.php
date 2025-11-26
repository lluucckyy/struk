<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StrukController extends Controller
{
    /**
     * Menampilkan struk
     */
    public function show()
    {
        // Data statis untuk contoh
        $data = [
            'store_name' => 'TOKESHOPE',
            'store_address' => 'Jl. Diponegoro No. 5,',
            'store_city' => 'Sidomukti, Kec. Kraksaan, Kab.',
            'store_province' => 'Probolinggo, Jawa Timur',
            'struk_number' => 'MJ250121-015',
            'struk_date' => date('Y-m-d'),
            'struk_time' => date('H:i'),
            'items' => [
                [
                    'name' => 'Minuman',
                    'qty' => 7,
                    'price' => 21000
                ],
                [
                    'name' => 'Makanan',
                    'qty' => 3,
                    'price' => 38000
                ]
            ],
            'subtotal' => 85000,
            'total' => 85000,
            'payment' => 90000,
            'change' => 5000,
            'payment_method' => 'Cash'
        ];

        return view('struk', $data);
    }

    /**
     * Menampilkan struk dari data transaksi
     */
    public function showTransaction($transactionId)
    {
        // Contoh: ambil data dari database
        // $transaction = Transaction::with('items')->findOrFail($transactionId);
        
        // Untuk contoh, kita gunakan data dummy
        $data = [
            'store_name' => 'TOKESHOPE',
            'store_address' => 'Jl. Diponegoro No. 5,',
            'store_city' => 'Sidomukti, Kec. Kraksaan, Kab.',
            'store_province' => 'Probolinggo, Jawa Timur',
            'struk_number' => 'MJ' . date('ymd') . '-' . str_pad($transactionId, 3, '0', STR_PAD_LEFT),
            'struk_date' => date('Y-m-d'),
            'struk_time' => date('H:i'),
            'items' => [
                [
                    'name' => 'Minuman',
                    'qty' => 7,
                    'price' => 21000
                ],
                [
                    'name' => 'Makanan',
                    'qty' => 3,
                    'price' => 38000
                ]
            ],
            'subtotal' => 85000,
            'total' => 85000,
            'payment' => 90000,
            'change' => 5000,
            'payment_method' => 'Cash'
        ];

        return view('struk', $data);
    }

    /**
     * Generate struk dari data POST
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'payment' => 'required|numeric|min:0',
            'payment_method' => 'required|string'
        ]);

        // Hitung subtotal dan total
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['price'];
        }

        $data = [
            'store_name' => config('app.store_name', 'TOKESHOPE'),
            'store_address' => config('app.store_address', 'Jl. Diponegoro No. 5,'),
            'store_city' => config('app.store_city', 'Sidomukti, Kec. Kraksaan, Kab.'),
            'store_province' => config('app.store_province', 'Probolinggo, Jawa Timur'),
            'struk_number' => 'MJ' . date('ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
            'struk_date' => date('Y-m-d'),
            'struk_time' => date('H:i'),
            'items' => $validated['items'],
            'subtotal' => $subtotal,
            'total' => $subtotal,
            'payment' => $validated['payment'],
            'change' => $validated['payment'] - $subtotal,
            'payment_method' => $validated['payment_method']
        ];

        return view('struk', $data);
    }
}