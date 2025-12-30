@extends('layouts.app')

@section('title', 'Admin | Edit Product')

@section('content')
    <div class="admin-wrapper"
        style="background: #050505; min-height: 100vh; font-family: 'Inter', sans-serif; color: #f4f4f4;">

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
                            style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <i class="fas fa-th-large"></i> Overview
                        </a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="{{ route('admin.dashboard') }}#product-section"
                            style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-gamepad"></i> Products
                            </div>
                            <span
                                style="background: rgba(0, 123, 255, 0.1); color: #007bff; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $gameCount }}</span>
                        </a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="{{ route('admin.dashboard') }}"
                            style="display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; border-radius: 10px; color: #888; text-decoration: none; transition: 0.3s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#fff'"
                            onmouseout="this.style.background='transparent'; this.style.color='#888'">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <i class="fas fa-users"></i> Customers
                            </div>
                            <span
                                style="background: rgba(168, 85, 247, 0.1); color: #a855f7; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">{{ $userCount }}</span>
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
                <div
                    style="display: flex; align-items: center; gap: 12px; padding: 15px; background: #0c0c0c; border-radius: 15px; border: 1px solid #222;">
                    <div
                        style="width: 35px; height: 35px; border-radius: 8px; background: #007bff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; color: #fff;">
                        {{ substr(Auth::user()->name, 0, 1) }}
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
        <main class="admin-main" style="margin-left: 260px; padding: 50px 60px;">

            <!-- Breadcrumbs / Top Nav -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                <div>
                    <div
                        style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; margin-bottom: 10px;">
                        <span>Products</span>
                        <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                        <span style="color: #888;">Edit Product</span>
                    </div>
                    <h1
                        style="font-size: 36px; font-weight: 800; letter-spacing: -1.5px; margin: 0; background: linear-gradient(to right, #fff, #888); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        {{ $game->name }}
                    </h1>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.dashboard') }}" class="secondary-btn">Cancel</a>
                    <button type="submit" form="editProductForm" class="primary-btn">Save Changes</button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert-box">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 10px;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong style="font-size: 15px;">Please correct the following errors:</strong>
                    </div>
                    <ul style="margin: 0; padding-left: 25px; font-size: 14px; color: rgba(239, 68, 68, 0.8);">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="editProductForm" action="{{ route('admin.update', $game->id) }}" method="POST"
                enctype="multipart/form-data"
                style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; align-items: flex-start;">
                @csrf
                @method('PUT')

                <!-- Left Column -->
                <div style="display: flex; flex-direction: column; gap: 30px;">

                    <!-- General Section -->
                    <section class="form-card">
                        <div class="card-header">
                            <i class="fas fa-info-circle"></i>
                            General Information
                        </div>
                        <div class="card-body">
                            <div class="input-group">
                                <label>Product Name</label>
                                <input type="text" name="name" value="{{ old('name', $game->name) }}"
                                    placeholder="Name of your product..." required>
                            </div>

                            <div class="input-grid" style="margin-top: 30px;">
                                <div class="input-group">
                                    <label>URL Slug (Surname)</label>
                                    <input type="text" name="surname" value="{{ old('surname', $game->surname) }}"
                                        placeholder="cyberpunk-2077" required>
                                </div>
                                <div class="input-group">
                                    <label>Release Date</label>
                                    <input type="text" name="release" value="{{ old('release', $game->release) }}"
                                        placeholder="e.g. Dec 10, 2020">
                                </div>
                            </div>

                            <div class="input-group" style="margin-top: 30px;">
                                <label>Product Description (Rich Text)</label>
                                <div class="editor-wrapper">
                                    <textarea name="desc" id="editor">{{ old('desc', $game->desc) }}</textarea>
                                </div>
                            </div>

                            <div class="input-grid" style="margin-top: 30px;">
                                <div class="input-group">
                                    <label>Base Price ($)</label>
                                    <div class="prefixed-input">
                                        <span>$</span>
                                        <input type="number" step="0.01" name="price"
                                            value="{{ old('price', $game->price) }}" required>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label>Stock Level</label>
                                    <input type="number" name="stock" value="{{ old('stock', $game->stock) }}" required>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Product Variants Section -->
                    <section class="form-card">
                        <div class="card-header" style="border-left-color: #ff9f43;">
                            <i class="fas fa-layer-group"></i>
                            Product Variants (Optional)
                        </div>
                        <div class="card-body">
                            <p style="font-size: 13px; color: #666; margin-bottom: 25px;">Define different versions of this product (e.g. Deluxe Edition, Gold, etc.) with custom prices.</p>
                            
                            <div id="variants-container" style="display: flex; flex-direction: column; gap: 15px;">
                                @forelse($game->variants as $index => $variant)
                                    <div class="variant-row" style="display: flex; gap: 15px; align-items: flex-end; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px solid #1a1a1a;">
                                        <div class="input-group">
                                            <label>Variant Name</label>
                                            <input type="text" name="variants[{{ $index }}][name]" value="{{ $variant->name }}" placeholder="e.g. Gold Edition" required>
                                        </div>
                                        <div class="input-group" style="max-width: 150px;">
                                            <label>Price ($)</label>
                                            <div class="prefixed-input">
                                                <span>$</span>
                                                <input type="number" step="0.01" name="variants[{{ $index }}][price]" value="{{ $variant->price }}" placeholder="99.99">
                                            </div>
                                        </div>
                                        <button type="button" onclick="this.parentElement.remove()" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); width: 45px; height: 45px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;" onmouseover="this.style.background='rgba(239, 68, 68, 0.2)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                @empty
                                    <!-- Empty state placeholder or first empty row if you want -->
                                @endforelse
                            </div>

                            <button type="button" onclick="addVariantRow()" style="margin-top: 20px; background: #222; color: #fff; border: 1px solid #333; padding: 12px 20px; border-radius: 12px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 10px; transition: 0.2s;" onmouseover="this.style.background='#333'; this.style.borderColor='#444'" onmouseout="this.style.background='#222'; this.style.borderColor='#333'">
                                <i class="fas fa-plus"></i> Add New Variant
                            </button>
                        </div>
                    </section>

                    <!-- Media Slider Section -->
                    <section class="form-card">
                        <div class="card-header" style="border-left-color: #45c1bc;">
                            <i class="fas fa-images"></i>
                            Product Gallery Slider (Footage)
                        </div>
                        <div class="card-body">
                            <p style="font-size: 13px; color: #666; margin-bottom: 25px;">Visual gallery for the product page slider. You can remove existing images or add new ones.</p>
                            
                            <!-- Visual Gallery Slider -->
                            <div id="footage-gallery" style="display: flex; gap: 18px; overflow-x: auto; padding-bottom: 15px; scrollbar-width: thin; scrollbar-color: #333 #0c0c0c;">
                                @php 
                                    $existingFootage = old('footage_urls', !empty($game->footage) ? $game->footage : []);
                                    if(is_string($existingFootage)) {
                                        $existingFootage = preg_split('/\r\n|\r|\n/', $existingFootage);
                                    }
                                @endphp

                                @foreach($existingFootage as $url)
                                    @if(!empty(trim($url)))
                                    <div class="footage-item" style="flex: 0 0 220px; height: 140px; border-radius: 16px; overflow: hidden; position: relative; border: 1px solid #1a1a1a; background: #000; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.3);">
                                        <img src="{{ trim($url) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent); opacity: 0; transition: 0.3s;" class="hover-overlay"></div>
                                        <button type="button" onclick="removeFootage(this, '{{ trim($url) }}')" style="position: absolute; top: 10px; right: 10px; background: rgba(239, 68, 68, 0.9); border: none; color: #fff; width: 30px; height: 30px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; backdrop-filter: blur(4px); transition: 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                    @endif
                                @endforeach
                                
                                <!-- Add Image Placeholder (The "Not Bergambar" one) -->
                                <label for="footage-upload" style="flex: 0 0 220px; height: 140px; border-radius: 16px; border: 2px dashed #222; background: rgba(255,255,255,0.02); display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; color: #444; gap: 8px;" class="add-footage-card">
                                    <div style="width: 50px; height: 50px; border-radius: 50%; background: #151515; display: flex; align-items: center; justify-content: center; transition: 0.3s;" class="plus-icon">
                                        <i class="fas fa-plus" style="font-size: 20px;"></i>
                                    </div>
                                    <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Add New Image</span>
                                    <input type="file" id="footage-upload" name="footage_files[]" multiple style="display: none;" onchange="handleNewFootage(this)">
                                </label>
                            </div>

                            <!-- Hidden Textarea to maintain compatibility with controller logic -->
                            <textarea id="footage_urls_hidden" name="footage_urls" style="display:none;">{{ old('footage_urls', !empty($game->footage) ? implode("\n", (array)$game->footage) : '') }}</textarea>

                            <div style="margin-top: 25px; display: flex; gap: 15px; align-items: center; padding: 15px 20px; background: rgba(69, 193, 188, 0.05); border-radius: 12px; border: 1px solid rgba(69, 193, 188, 0.1);">
                                <i class="fas fa-link" style="color: #45c1bc;"></i>
                                <div style="flex: 1;">
                                    <div style="font-size: 12px; font-weight: 700; color: #45c1bc; margin-bottom: 2px;">Add via URL?</div>
                                    <input type="url" id="footageUrlManual" placeholder="Paste image link here..." style="background: transparent; border: none; border-bottom: 1px solid #222; color: #fff; width: 100%; padding: 5px 0; outline: none; font-size: 13px;">
                                </div>
                                <button type="button" onclick="addFootageByUrl()" style="background: #45c1bc; color: #000; border: none; padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 11px; cursor: pointer;">Add URL</button>
                            </div>
                        </div>
                    </section>

                    <!-- Categorization -->
                    <section class="form-card">
                        <div class="card-header" style="border-left-color: #a855f7;">
                            <i class="fas fa-tags"></i>
                            Metadata & Organization
                        </div>
                        <div class="card-body">
                            <div class="input-grid">
                                <div class="input-group">
                                    <label>Genres</label>
                                    <input type="text" name="genre" value="{{ old('genre', $game->genre) }}"
                                        placeholder="e.g. Action, RPG, Open World">
                                </div>
                                <div class="input-group">
                                    <label>Platforms</label>
                                    <input type="text" name="platforms" value="{{ old('platforms', $game->platforms) }}"
                                        placeholder="e.g. PC, PS5, Xbox Series X">
                                </div>
                            </div>
                            <div class="input-grid" style="margin-top: 20px;">
                                <div class="input-group">
                                    <label>Developers</label>
                                    <input type="text" name="developers" value="{{ old('developers', $game->developers) }}">
                                </div>
                                <div class="input-group">
                                    <label>Publishers</label>
                                    <input type="text" name="publishers" value="{{ old('publishers', $game->publishers) }}">
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Right Column (Media Sidebar) -->
                <div style="display: flex; flex-direction: column; gap: 30px; position: sticky; top: 40px;">

                    <!-- Cover Card -->
                    <section class="form-card" style="padding: 0; overflow: hidden;">
                        <div
                            style="padding: 25px; border-bottom: 1px solid #1a1a1a; display: flex; align-items: center; gap: 10px; font-weight: 700;">
                            <i class="fas fa-image" style="color: #007bff;"></i> Main Cover
                        </div>
                        <div style="padding: 0;">
                            <div id="coverPreviewContainer"
                                style="width: 100%; height: 240px; background: #000; border-bottom: 1px solid #1a1a1a; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                                <img id="coverPreview" src="{{ $game->cover }}"
                                    style="width: 100%; height: 100%; object-fit: cover; transition: 0.3s;">
                                <div
                                    style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); padding: 20px; font-size: 11px; color: #888;">
                                    Current Cover Preview</div>
                            </div>
                            <div style="padding: 30px; display: flex; flex-direction: column; gap: 20px;">
                                <div class="input-group">
                                    <label style="font-size: 11px;">Replace via File</label>
                                    <div class="custom-file-upload">
                                        <input type="file" name="cover_file" id="coverFileInput">
                                        <div class="custom-file-ui">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Choose Image</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label style="font-size: 11px;">...OR via URL</label>
                                    <input type="url" name="cover_url" id="coverUrlInput"
                                        placeholder="https://example.com/image.jpg" style="font-size: 13px;">
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Links Card -->
                    <section class="form-card">
                        <div class="card-header">
                            <i class="fas fa-link"></i> Website
                        </div>
                        <div class="card-body">
                            <div class="input-group">
                                <label>Official Link</label>
                                <input type="url" name="link" value="{{ old('link', $game->link) }}"
                                    placeholder="https://...">
                            </div>
                        </div>
                    </section>
                </div>
            </form>
        </main>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap');

        /* Base Styles */
        body {
            margin: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            color: #888;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Buttons */
        .primary-btn {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
            transition: 0.3s;
        }

        .primary-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
            filter: brightness(1.1);
        }

        .secondary-btn {
            background: #1a1a1a;
            color: #888;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid #333;
            transition: 0.2s;
        }

        .secondary-btn:hover {
            background: #252525;
            color: #fff;
            border-color: #444;
        }

        /* Card System */
        .form-card {
            background: #0c0c0c;
            border: 1px solid #1a1a1a;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #007bff;
            padding-left: 15px;
            line-height: 1;
        }

        .card-header i {
            font-size: 20px;
        }

        /* Inputs */
        .input-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
        }

        .input-group label {
            font-size: 12px;
            font-weight: 800;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 5px;
        }

        .input-group input,
        .input-group textarea {
            background: #050505;
            border: 1px solid #333;
            border-radius: 14px;
            padding: 14px 18px;
            color: #fff;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
            width: 100%;
            box-sizing: border-box;
        }

        .input-group input:focus,
        .input-group textarea:focus {
            border-color: #007bff;
            background: #080808;
            box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
        }

        .input-grid {
            display: flex;
            gap: 20px;
        }

        .input-grid.three-cols .input-group {
            flex: 1;
        }

        .prefixed-input {
            position: relative;
            display: flex;
            align-items: center;
        }

        .prefixed-input span {
            position: absolute;
            left: 18px;
            color: #555;
            font-weight: 700;
        }

        .prefixed-input input {
            padding-left: 35px;
        }

        /* File Upload */
        .custom-file-upload {
            position: relative;
            height: 48px;
        }

        .custom-file-upload input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .custom-file-ui {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #151515;
            border: 2px dashed #333;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #888;
            font-weight: 600;
            font-size: 13px;
        }

        /* CKEditor Theme */
        .ck-editor__main .ck-content {
            background: #050505 !important;
            border: 1px solid #222 !important;
            color: #fff !important;
            min-height: 300px;
            border-radius: 0 0 14px 14px !important;
        }

        .ck.ck-toolbar {
            background: #111 !important;
            border: 1px solid #222 !important;
            border-radius: 14px 14px 0 0 !important;
        }

        .ck.ck-button {
            color: #888 !important;
        }

        .ck.ck-button:hover {
            background: #222 !important;
            color: #fff !important;
        }

        .ck.ck-button.ck-on {
            background: #007bff !important;
            color: #fff !important;
        }

        /* Alerts */
        .alert-box {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            padding: 25px 35px;
            border-radius: 20px;
            margin-bottom: 40px;
        }
    </style>

    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <script>
        // Init CKEditor
        ClassicEditor.create(document.querySelector('#editor')).catch(error => { console.error(error); });

        // Cover Preview
        const coverFileInput = document.getElementById('coverFileInput');
        const coverUrlInput = document.getElementById('coverUrlInput');
        const coverPreview = document.getElementById('coverPreview');

        coverFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    coverPreview.src = e.target.result;
                    coverUrlInput.value = '';
                }
                reader.readAsDataURL(file);
            }
        });

        coverUrlInput.addEventListener('input', function () {
            if (this.value) {
                coverPreview.src = this.value;
                coverFileInput.value = '';
            }
        });

        // --- Visual Footage Gallery Logic ---
        function removeFootage(btn, url) {
            btn.parentElement.remove();
            const textarea = document.getElementById('footage_urls_hidden');
            let urls = textarea.value.split('\n').map(u => u.trim()).filter(u => u !== '' && u !== url);
            textarea.value = urls.join('\n');
        }

        function handleNewFootage(input) {
            const gallery = document.getElementById('footage-gallery');
            const label = input.parentElement;
            
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'footage-item';
                    div.style = 'flex: 0 0 220px; height: 140px; border-radius: 16px; overflow: hidden; position: relative; border: 1px solid #45c1bc; background: #000; box-shadow: 0 5px 15px rgba(0,0,0,0.3);';
                    div.innerHTML = `
                        <img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;">
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: #45c1bc; color: #000; font-size: 10px; font-weight: 800; text-align: center; padding: 4px; letter-spacing: 1px;">NEWLY SELECTED</div>
                        <button type="button" onclick="this.parentElement.remove();" style="position: absolute; top: 10px; right: 10px; background: rgba(239, 68, 68, 0.9); border: none; color: #fff; width: 30px; height: 30px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fas fa-times"></i></button>
                    `;
                    gallery.insertBefore(div, label);
                };
                reader.readAsDataURL(file);
            });
        }

        function addFootageByUrl() {
            const urlInput = document.getElementById('footageUrlManual');
            const url = urlInput.value.trim();
            if (!url) return;

            const gallery = document.getElementById('footage-gallery');
            const label = document.querySelector('.add-footage-card');
            const textarea = document.getElementById('footage_urls_hidden');

            // Add to UI
            const div = document.createElement('div');
            div.className = 'footage-item';
            div.style = 'flex: 0 0 220px; height: 140px; border-radius: 16px; overflow: hidden; position: relative; border: 1px solid #1a1a1a; background: #000; box-shadow: 0 5px 15px rgba(0,0,0,0.3);';
            div.innerHTML = `
                <img src="${url}" style="width: 100%; height: 100%; object-fit: cover;">
                <button type="button" onclick="removeFootage(this, '${url}')" style="position: absolute; top: 10px; right: 10px; background: rgba(239, 68, 68, 0.9); border: none; color: #fff; width: 30px; height: 30px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fas fa-trash-alt"></i></button>
            `;
            gallery.insertBefore(div, label);

            // Add to hidden field
            let currentUrls = textarea.value.split('\n').map(u => u.trim()).filter(u => u !== '');
            currentUrls.push(url);
            textarea.value = currentUrls.join('\n');

            urlInput.value = '';
        }

        let variantCount = {{ $game->variants->count() }};
        function addVariantRow() {
            const container = document.getElementById('variants-container');
            const div = document.createElement('div');
            div.className = 'variant-row';
            div.style = 'display: flex; gap: 15px; align-items: flex-end; padding: 20px; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px solid #1a1a1a; animation: slideIn 0.3s ease-out;';
            div.innerHTML = `
                <div class="input-group">
                    <label>Variant Name</label>
                    <input type="text" name="variants[${variantCount}][name]" placeholder="e.g. Deluxe Edition" required>
                </div>
                <div class="input-group" style="max-width: 150px;">
                    <label>Price ($)</label>
                    <div class="prefixed-input">
                        <span>$</span>
                        <input type="number" step="0.01" name="variants[${variantCount}][price]" placeholder="99.99">
                    </div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); width: 45px; height: 45px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: 0.2s;"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(div);
            variantCount++;
        }
    </script>
@endsection