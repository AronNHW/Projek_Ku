@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="admin-layout"
        style="display: flex; background: #080808; min-height: 100vh; color: #e0e0e0; font-family: 'Inter', sans-serif;">
        <!-- Sidebar -->
        <div class="admin-sidebar"
            style="width: 260px; background: #111; border-right: 1px solid #222; display: flex; flex-direction: column; position: fixed; height: 100vh; z-index: 100;">
            <div style="padding: 30px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #222;">
                <div
                    style="background: linear-gradient(135deg, #007bff, #00c6ff); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #fff;">
                    S</div>
                <span style="font-size: 20px; font-weight: 700; color: #fff; letter-spacing: -0.5px;">ShonuSa <span
                        style="font-weight: 400; color: #888; font-size: 14px;">Admin</span></span>
            </div>

            <nav style="padding: 20px; flex-grow: 1;">
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 8px;">
                        <a href="{{ route('admin.dashboard') }}"
                            style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; background: rgba(0, 123, 255, 0.1); color: #007bff; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-th-large"></i> Overview
                        </a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="#product-section" onclick="document.getElementById('product-section').scrollIntoView({behavior: 'smooth'}); return false;"
                            style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-gamepad"></i> Products
                            </div>
                            <span style="background: rgba(0, 123, 255, 0.1); color: #007bff; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $gameCount }}</span>
                        </a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="#" onclick="openModal('customersModal'); return false;"
                            style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-users"></i> Customers
                            </div>
                            <span style="background: rgba(168, 85, 247, 0.1); color: #a855f7; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $userCount }}</span>
                        </a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="#"
                            style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <i class="fas fa-shopping-bag"></i> Orders
                        </a>
                    </li>
                    <li style="margin-top: 30px; margin-bottom: 8px;">
                        <a href="{{ route('browse') }}"
                            style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <i class="fas fa-external-link-alt"></i> Back to Store
                        </a>
                    </li>
                </ul>
            </nav>

            <div style="padding: 20px; border-top: 1px solid #222;">
                <div style="display: flex; align-items: center; gap: 12px; padding: 10px;">
                    <div
                        style="width: 36px; height: 36px; border-radius: 50%; background: #007bff; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #fff;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div style="overflow: hidden;">
                        <div
                            style="font-size: 14px; font-weight: 600; color: #fff; white-space: nowrap; text-overflow: ellipsis;">
                            {{ Auth::user()->name }}
                        </div>
                        <div style="font-size: 11px; color: #666;">Administrator</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-main" style="margin-left: 260px; flex-grow: 1; padding: 40px;">
            <!-- Header -->
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
                <div>
                    <h1 style="font-size: 32px; font-weight: 800; color: #fff; margin: 0; letter-spacing: -1px;">Dashboard
                        Overview</h1>
                    <p style="color: #666; margin-top: 5px;">Welcome back, here's what's happening today.</p>
                </div>
                <div style="display: flex; gap: 15px;">
                    <div
                        style="background: #111; border: 1px solid #222; padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 10px; color: #888;">
                        <i class="far fa-calendar"></i>
                        <span>{{ date('M d, Y') }}</span>
                    </div>
                    <a href="{{ route('admin.create') }}"
                        style="background: linear-gradient(135deg, #22c55e, #16a34a); color: #fff; padding: 14px 24px; border-radius: 12px; text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 4px 15px rgba(34, 197, 94, 0.2); transition: 0.3s;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(34, 197, 94, 0.3)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(34, 197, 94, 0.2)'">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 40px;">
                <!-- Products Card -->
                <div onclick="document.getElementById('product-section').scrollIntoView({behavior: 'smooth'})"
                    style="background: #111; border: 1px solid #222; padding: 25px; border-radius: 20px; transition: 0.3s; cursor: pointer;"
                    onmouseover="this.style.borderColor='#333'; this.style.background='#151515'; this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.borderColor='#222'; this.style.background='#111'; this.style.transform='translateY(0)'">
                    <div
                        style="width: 45px; height: 45px; background: rgba(0, 123, 255, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #007bff; margin-bottom: 15px;">
                        <i class="fas fa-gamepad" style="font-size: 20px;"></i>
                    </div>
                    <div style="font-size: 14px; color: #666; font-weight: 600;">Total Products</div>
                    <div style="font-size: 28px; font-weight: 800; color: #fff; margin-top: 5px;">{{ $gameCount }}</div>
                    <div style="font-size: 12px; color: #22c55e; margin-top: 8px;">
                        <i class="fas fa-eye"></i> Click to view list
                    </div>
                </div>

                <!-- Customers Card -->
                <div onclick="openModal('customersModal')"
                    style="background: #111; border: 1px solid #222; padding: 25px; border-radius: 20px; transition: 0.3s; cursor: pointer;"
                    onmouseover="this.style.borderColor='#333'; this.style.background='#151515'; this.style.transform='translateY(-5px)'"
                    onmouseout="this.style.borderColor='#222'; this.style.background='#111'; this.style.transform='translateY(0)'">
                    <div
                        style="width: 45px; height: 45px; background: rgba(168, 85, 247, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #a855f7; margin-bottom: 15px;">
                        <i class="fas fa-users" style="font-size: 20px;"></i>
                    </div>
                    <div style="font-size: 14px; color: #666; font-weight: 600;">Total Customers</div>
                    <div style="font-size: 28px; font-weight: 800; color: #fff; margin-top: 5px;">{{ $userCount }}</div>
                    <div style="font-size: 12px; color: #22c55e; margin-top: 8px;">
                        <i class="fas fa-eye"></i> Click to view users
                    </div>
                </div>

                <div style="background: #111; border: 1px solid #222; padding: 25px; border-radius: 20px; transition: 0.3s;"
                    onmouseover="this.style.borderColor='#333'; this.style.background='#151515'"
                    onmouseout="this.style.borderColor='#222'; this.style.background='#111'">
                    <div
                        style="width: 45px; height: 45px; background: rgba(34, 197, 94, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #22c55e; margin-bottom: 15px;">
                        <i class="fas fa-dollar-sign" style="font-size: 20px;"></i>
                    </div>
                    <div style="font-size: 14px; color: #666; font-weight: 600;">Total Revenue</div>
                    <div style="font-size: 28px; font-weight: 800; color: #fff; margin-top: 5px;">${{ number_format($totalRevenue, 2) }}</div>
                    <div style="font-size: 12px; color: #888; margin-top: 8px;">
                        <i class="fas fa-info-circle"></i> Waiting for transactions
                    </div>
                </div>

                <div style="background: #111; border: 1px solid #222; padding: 25px; border-radius: 20px; transition: 0.3s;"
                    onmouseover="this.style.borderColor='#333'; this.style.background='#151515'"
                    onmouseout="this.style.borderColor='#222'; this.style.background='#111'">
                    <div
                        style="width: 45px; height: 45px; background: rgba(234, 179, 8, 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #eab308; margin-bottom: 15px;">
                        <i class="fas fa-star" style="font-size: 20px;"></i>
                    </div>
                    <div style="font-size: 14px; color: #666; font-weight: 600;">Avg. Satisfaction</div>
                    <div style="font-size: 28px; font-weight: 800; color: #fff; margin-top: 5px;">{{ $avgSatisfaction }} <span
                            style="font-size: 16px; color: #444;">/ 5.0</span></div>
                    <div style="font-size: 12px; color: #22c55e; margin-top: 8px;">
                        <i class="fas fa-check-circle"></i> Based on product ratings
                    </div>
                </div>
            </div>

            <!-- Section Grid -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                <!-- Product Management Table -->
                <div id="product-section"
                    style="background: #111; border: 1px solid #222; border-radius: 20px; overflow: hidden; display: flex; flex-direction: column;">
                    <div
                        style="padding: 25px; border-bottom: 1px solid #222; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <h2 style="margin: 0; font-size: 18px; font-weight: 700;">Recent Products</h2>
                            <span style="background: rgba(255,255,255,0.05); color: #666; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $gameCount }} Total</span>
                        </div>
                        <button
                            style="background: transparent; border: 1px solid #333; color: #888; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;">View
                            All</button>
                    </div>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background: rgba(255,255,255,0.02); border-bottom: 1px solid #222;">
                                    <th
                                        style="padding: 15px 25px; color: #666; font-size: 12px; text-transform: uppercase; font-weight: 700;">
                                        Product Info</th>
                                    <th
                                        style="padding: 15px 25px; color: #666; font-size: 12px; text-transform: uppercase; font-weight: 700;">
                                        Price</th>
                                    <th
                                        style="padding: 15px 25px; color: #666; font-size: 12px; text-transform: uppercase; font-weight: 700;">
                                        Inventory</th>
                                    <th
                                        style="padding: 15px 25px; color: #666; font-size: 12px; text-transform: uppercase; font-weight: 700; text-align: right;">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $game)
                                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: 0.2s;"
                                        onmouseover="this.style.background='rgba(255,255,255,0.02)'"
                                        onmouseout="this.style.background='transparent'">
                                        <td style="padding: 15px 25px; display: flex; align-items: center; gap: 15px;">
                                            <div
                                                style="width: 40px; height: 55px; border-radius: 6px; overflow: hidden; background: #222;">
                                                <img src="{{ $game->cover }}"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div>
                                                <div style="font-weight: 700; color: #fff; font-size: 14px;">{{ $game->name }}
                                                </div>
                                                <div style="font-size: 12px; color: #666;">{{ $game->genre }}</div>
                                            </div>
                                        </td>
                                        <td style="padding: 15px 25px;">
                                            <span
                                                style="display: inline-block; padding: 4px 10px; border-radius: 6px; background: rgba(34, 197, 94, 0.1); color: #22c55e; font-weight: 700; font-size: 13px;">
                                                ${{ number_format($game->price, 2) }}
                                            </span>
                                        </td>
                                        <td style="padding: 15px 25px;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <div style="width: 60px; height: 4px; background: #222; border-radius: 2px;">
                                                    <div
                                                        style="width: {{ min(($game->stock / 100) * 100, 100) }}%; height: 100%; background: {{ $game->stock > 0 ? '#007bff' : '#ef4444' }}; border-radius: 2px;">
                                                    </div>
                                                </div>
                                                <span style="font-size: 12px; color: {{ $game->stock > 0 ? '#888' : '#ef4444' }};">
                                                    {{ $game->stock > 0 ? $game->stock . ' in Stock' : 'Out of Stock' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td style="padding: 15px 25px; text-align: right;">
                                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                                <a href="{{ route('admin.edit', $game->id) }}"
                                                    style="width: 32px; height: 32px; border-radius: 8px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;"
                                                    onmouseover="this.style.background='#3b82f6'; this.style.color='#fff'"
                                                    onmouseout="this.style.background='rgba(59, 130, 246, 0.1)'; this.style.color='#3b82f6'">
                                                    <i class="fas fa-edit" style="font-size: 12px;"></i>
                                                </a>
                                                <form action="{{ route('admin.destroy', $game->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this product?');"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        style="width: 32px; height: 32px; border-radius: 8px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s;"
                                                        onmouseover="this.style.background='#ef4444'; this.style.color='#fff'"
                                                        onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'; this.style.color='#ef4444'">
                                                        <i class="fas fa-trash" style="font-size: 12px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Column Activity/Stats -->
                <div style="display: flex; flex-direction: column; gap: 30px;">
                    <!-- Activity Section -->
                    <div style="background: #111; border: 1px solid #222; border-radius: 20px; padding: 25px;">
                        <h2 style="margin: 0 0 20px 0; font-size: 18px; font-weight: 700;">System Health</h2>
                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e;"></div>
                                    <span style="font-size: 14px;">Database Sync</span>
                                </div>
                                <span style="font-size: 12px; color: #666;">Active</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e;"></div>
                                    <span style="font-size: 14px;">Cloud Storage</span>
                                </div>
                                <span style="font-size: 12px; color: #666;">92% Free</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 8px; height: 8px; border-radius: 50%; background: #eab308;"></div>
                                    <span style="font-size: 14px;">Auth Service</span>
                                </div>
                                <span style="font-size: 12px; color: #666;">Delayed</span>
                            </div>
                        </div>

                        <div
                            style="margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.02); border: 1px dashed #333; border-radius: 12px; text-align: center;">
                            <i class="fas fa-shield-alt"
                                style="font-size: 24px; color: #444; margin-bottom: 10px; display: block;"></i>
                            <span style="font-size: 13px; color: #888;">Security patch 2.4.1 available</span>
                            <button
                                style="display: block; width: 100%; margin-top: 12px; background: #333; color: #fff; border: none; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">Install
                                Now</button>
                        </div>
                    </div>

                    <!-- Ad Section -->
                    <div
                        style="background: linear-gradient(45deg, #1e3a8a, #3b82f6); border-radius: 20px; padding: 25px; color: #fff; position: relative; overflow: hidden;">
                        <i class="fas fa-rocket"
                            style="position: absolute; right: -10px; bottom: -20px; font-size: 120px; opacity: 0.1;"></i>
                        <h3 style="margin: 0; font-size: 18px; font-weight: 800;">Upgrade to Cloud Pro</h3>
                        <p style="font-size: 13px; opacity: 0.8; margin: 10px 0 20px 0;">Get unlimited storage and
                            high-speed delivery for your product assets.</p>
                        <button
                            style="background: #fff; color: #007bff; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">Learn
                            More</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="customersModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: 0.3s;">
        <div style="background: #111; border: 1px solid #333; width: 80%; max-width: 800px; border-radius: 24px; max-height: 80vh; overflow: hidden; display: flex; flex-direction: column; transform: scale(0.9); transition: 0.3s;"
            id="modalContent">
            <div
                style="padding: 25px; border-bottom: 1px solid #222; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 22px; font-weight: 800; color: #fff;">Registered Customers</h2>
                <button onclick="closeModal('customersModal')"
                    style="background: rgba(255,255,255,0.05); border: none; color: #fff; width: 36px; height: 36px; border-radius: 50%; cursor: pointer;"><i
                        class="fas fa-times"></i></button>
            </div>
            <div style="padding: 20px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="color: #666; font-size: 12px; text-transform: uppercase;">
                            <th style="padding: 15px;">Customer Name</th>
                            <th style="padding: 15px;">Email</th>
                            <th style="padding: 15px;">Joined Date</th>
                            <th style="padding: 15px; text-align: center;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr style="border-bottom: 1px solid #222;">
                                <td style="padding: 15px; display: flex; align-items: center; gap: 12px;">
                                    <div
                                        style="width: 32px; height: 32px; background: #007bff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; color: #fff;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <span style="font-weight: 600;">{{ $user->name }} @if($user->id == Auth::id()) <span style="font-size: 10px; background: rgba(0, 123, 255, 0.2); color: #007bff; padding: 2px 6px; border-radius: 4px; margin-left: 5px;">You</span> @endif</span>
                                </td>
                                <td style="padding: 15px; color: #888;">{{ $user->email }}</td>
                                <td style="padding: 15px; color: #888;">{{ $user->created_at->format('M d, Y') }}</td>
                                <td style="padding: 15px; text-align: center;">
                                    @if(\Illuminate\Support\Facades\Cache::has('user-is-online-' . $user->id))
                                        <span style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">Online</span>
                                    @else
                                        <span style="background: rgba(255, 255, 255, 0.05); color: #666; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">Offline</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        body {
            margin: 0;
            overflow-x: hidden;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #080808;
        }

        ::-webkit-scrollbar-thumb {
            background: #222;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #333;
        }
    </style>

    <script>
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            const content = modal.querySelector('#modalContent');
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.style.opacity = '1';
                modal.style.pointerEvents = 'auto';
                if (content) content.style.transform = 'scale(1)';
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            const content = modal.querySelector('#modalContent');
            modal.style.opacity = '0';
            modal.style.pointerEvents = 'none';
            if (content) content.style.transform = 'scale(0.9)';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 300);
            document.body.style.overflow = 'auto';
        }

        // Close on overlay click
        window.onclick = function (event) {
            if (event.target.id === 'customersModal') {
                closeModal('customersModal');
            }
        }
    </script>
@endsection