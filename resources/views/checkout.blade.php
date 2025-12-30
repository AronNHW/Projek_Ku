@extends('layouts.app')

@section('content')
    <!-- Background Video -->
    <div class="video-background-container"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2; overflow: hidden;">
        <video autoplay muted loop id="bgVideo"
            style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
            <source src="{{ asset('images/pyke_background.mp4') }}" type="video/mp4">
        </video>
        <div class="video-overlay"
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4); z-index: -1;">
        </div>
    </div>

    <div class="checkout-container" style="position: relative; z-index: 1;">
        <a href="{{ route('browse') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Store
        </a>

        <div class="checkout-header">
            <h1><i class="fas fa-shield-alt" style="color: #22c55e;"></i> Secure Checkout</h1>
            <p>Complete your purchase safely and instantly.</p>
        </div>

        <div class="checkout-grid">
            <!-- Billing Details -->
            <div class="checkout-form-section">
                <h2><i class="fas fa-user-circle"></i> Billing Details</h2>
                <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
                    @csrf
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" name="email" required placeholder="john@example.com">
                    </div>

                    <div class="form-group">
                        <label><i class="fab fa-whatsapp"></i> WhatsApp Number</label>
                        <input type="number" name="whatsapp" required placeholder="08123456789">
                        <small><i class="fas fa-info-circle"></i> We'll send the digital code here.</small>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary-section">
                <h2><i class="fas fa-shopping-bag"></i> Order Summary</h2>
                <div class="summary-items">
                    @foreach($cart as $id => $details)
                        <div class="summary-item">
                            <div class="item-info">
                                <img src="{{ $details['cover'] }}" alt="{{ $details['name'] }}">
                                <div>
                                    <h4>{{ $details['name'] }}</h4>
                                    <span class="qty">Qty: {{ $details['quantity'] }}</span>
                                </div>
                            </div>
                            <div class="item-price">
                                ${{ number_format($details['price'] * $details['quantity'], 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="summary-total">
                    <div class="row">
                        <span>Subtotal</span>
                        <span>${{ number_format(array_reduce($cart, function ($carry, $item) {
        return $carry + ($item['price'] * $item['quantity']); }, 0), 2) }}</span>
                    </div>
                    <div class="row total">
                        <span>Total</span>
                        <span>${{ number_format(array_reduce($cart, function ($carry, $item) {
        return $carry + ($item['price'] * $item['quantity']); }, 0), 2) }}</span>
                    </div>
                </div>

                <button type="button" onclick="document.getElementById('checkoutForm').submit()" class="pay-btn">
                    Pay Now <i class="fas fa-lock"></i>
                </button>
            </div>
        </div>
    </div>

    <style>
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 30px;
            transition: all 0.2s;
            font-size: 1.1rem;
            background: rgba(0, 0, 0, 0.5);
            padding: 10px 20px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
        }

        .back-btn:hover {
            color: #22c55e;
            background: rgba(0, 0, 0, 0.7);
            border-color: #22c55e;
            transform: translateX(-5px);
        }

        .checkout-container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 0 20px;
            color: white;
        }

        .checkout-header {
            margin-bottom: 40px;
            text-align: center;
        }

        .checkout-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .checkout-header p {
            color: #ccc;
            font-size: 1.1rem;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        .checkout-form-section,
        .order-summary-section {
            background: rgba(20, 20, 20, 0.6);
            /* Proper Glassmorphism opacity */
            padding: 30px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            /* Blur effect */
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        h2 {
            margin-bottom: 25px;
            font-size: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ddd;
            font-weight: 500;
        }

        .form-group label i {
            margin-right: 5px;
            color: #22c55e;
            width: 20px;
            text-align: center;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid #444;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
            /* Fixes overflow issue */
        }

        .form-group input:focus {
            border-color: #22c55e;
            background: rgba(0, 0, 0, 0.5);
        }

        .form-group small {
            color: #aaa;
            margin-top: 8px;
            display: block;
            font-size: 0.85rem;
        }

        /* Summary Items */
        .summary-items {
            margin-bottom: 25px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 5px;
        }

        /* Scrollbar styling */
        .summary-items::-webkit-scrollbar {
            width: 6px;
        }

        .summary-items::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 3px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .item-info img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        }

        .item-info h4 {
            margin: 0 0 4px;
            font-size: 1rem;
            font-weight: 600;
        }

        .qty {
            font-size: 0.85rem;
            color: #aaa;
            background: rgba(255, 255, 255, 0.1);
            padding: 2px 8px;
            border-radius: 4px;
        }

        .item-price {
            font-weight: 600;
            color: #22c55e;
        }

        .summary-total .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #ccc;
        }

        .summary-total .total {
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed rgba(255, 255, 255, 0.1);
        }

        .pay-btn {
            width: 100%;
            background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 25px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .pay-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(34, 197, 94, 0.6);
        }
    </style>
@endsection