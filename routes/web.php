<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/orders/{store}', [OrderController::class, 'store']);

// {
//     "customer_name": "Hari Bahadur",
//     "customer_email": "hari@example.com",
//     "notes": "Ghar samma deliver garnu",
//     "items": [
//         { "product_id": 1, "quantity": 2 },
//         { "product_id": 3, "quantity": 1 }
//     ]
// }
