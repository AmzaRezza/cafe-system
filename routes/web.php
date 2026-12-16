<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    $orders = collect();
    $notifications = collect();
    $stats = [
        'total' => 0,
        'pending' => 0,
        'preparing' => 0,
        'finish' => 0,

    ];

    if (auth()->check()) {
        if (auth()->user()->role === 'staff') {
            $orders = Order::with('customer')->latest()->get();
            $stats['total'] = $orders->count();
            $stats['pending'] = $orders->where('status', 'Pending')->count();
            $stats['preparing'] = $orders->where('status', 'Preparing')->count();
            $stats['finish'] = $orders->where('status', 'Finish')->count();
        } else {
            $orders = Order::where('user_id', auth()->id())->latest()->get();
            $notifications = $orders->whereNotNull('notification_message');
        }
    }

    return view('home', [
        'orders' => $orders,
        'notifications' => $notifications,
        'stats' => $stats,
    ]);
});

// Authentication Routes
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// Customer Order Routes
Route::post('/create-order', [OrderController::class, 'createOrder']);
Route::delete('/cancel-order/{order}', [OrderController::class, 'cancelOrder']);

// Staff Order Processing Routes
Route::get('/process-order/{order}', [OrderController::class, 'showProcessScreen']);
Route::put('/process-order/{order}', [OrderController::class, 'updateOrder']);
