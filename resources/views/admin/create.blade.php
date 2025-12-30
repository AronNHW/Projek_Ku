@extends('layouts.app')

@section('title', 'Admin | Create Product')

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
                        <span style="color: #888;">Create New</span>
                    </div>
                    <h1
                        style="font-size: 36px; font-weight: 800; letter-spacing: -1.5px; margin: 0; background: linear-gradient(to right, #fff, #888); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Add New Product
                    </h1>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.dashboard') }}" class="secondary-btn">Cancel</a>
                    <button type="submit" form="createProductForm" class="primary-btn">Create Product</button>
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

            <form id="createProductForm" action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data"
                style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; align-items: flex-start;">
                @csrf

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
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Cyberpunk 2077"
                                    required>
                            </div>

                            <div class="input-grid" style="margin-top: 30px;">
                                <div class="input-group">
                                    <label>URL Slug (Surname)</label>
                                    <input type="text" name="surname" value="{{ old('surname') }}"
                                        placeholder="cyberpunk-2077" required>
                                </div>
                                <div class="input-group">
                                    <label>Release Date</label>
                                    <input type="text" name="release" value="{{ old('release') }}"
                                        placeholder="e.g. Dec 10, 2020">
                                </div>
                            </div>

                            <div class="input-group" style="margin-top: 30px;">
                                <label>Product Description (Rich Text)</label>
                                <div class="editor-wrapper">
                                    <textarea name="desc" id="editor">{{ old('desc') }}</textarea>
                                </div>
                            </div>

                            <div class="input-grid" style="margin-top: 30px;">
                                <div class="input-group">
                                    <label>Base Price ($)</label>
                                    <div class="prefixed-input">
                                        <span>$</span>
                                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label>Initial Stock</label>
                                    <input type="number" name="stock" value="{{ old('stock', 10) }}" required>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Media Slider Section -->
                    <section class="form-card">
                        <div class="card-header" style="border-left-color: #45c1bc;">
                            <i class="fas fa-images"></i>
                            Product Gallery Slider (Footage)
                        </div>
                        <div class="card-body">
                            <p style="font-size: 13px; color: #666; margin-bottom: 20px;">Provide URLs or upload files for
                                the image slider gallery.</p>

                            <div class="input-group">
                                <label>Image URLs (One URL per line)</label>
                                <textarea name="footage_urls" rows="6"
                                    placeholder="https://image1.jpg&#10;https://image2.jpg"
                                    style="font-family: 'JetBrains Mono', monospace; font-size: 12px;">{{ old('footage_urls') }}</textarea>
                            </div>

                            <div
                                style="margin-top: 20px; padding: 25px; background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px dashed #222; text-align: center;">
                                <div style="color: #444; margin-bottom: 15px;"><i class="fas fa-plus-circle"
                                        style="font-size: 24px;"></i></div>
                                <label
                                    style="display: inline-block; background: #222; color: #fff; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; transition: 0.2s;"
                                    class="file-label">
                                    Upload Slider Images
                                    <input type="file" name="footage_files[]" multiple style="display: none;">
                                </label>
                                <div style="font-size: 11px; color: #444; margin-top: 10px;">Multiple files supported (JPEG,
                                    PNG)</div>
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
                                    <input type="text" name="genre" value="{{ old('genre') }}"
                                        placeholder="e.g. Action, RPG, Open World">
                                </div>
                                <div class="input-group">
                                    <label>Platforms</label>
                                    <input type="text" name="platforms" value="{{ old('platforms') }}"
                                        placeholder="e.g. PC, PS5, Xbox Series X">
                                </div>
                            </div>
                            <div class="input-grid" style="margin-top: 20px;">
                                <div class="input-group">
                                    <label>Developers</label>
                                    <input type="text" name="developers" value="{{ old('developers') }}">
                                </div>
                                <div class="input-group">
                                    <label>Publishers</label>
                                    <input type="text" name="publishers" value="{{ old('publishers') }}">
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
                                <img id="coverPreview" src=""
                                    style="width: 100%; height: 100%; object-fit: cover; display: none; transition: 0.3s;">
                                <i id="previewPlaceholder" class="fas fa-image"
                                    style="font-size: 40px; color: #1a1a1a;"></i>
                                <div
                                    style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); padding: 20px; font-size: 11px; color: #888;">
                                    Cover Preview</div>
                            </div>
                            <div style="padding: 30px; display: flex; flex-direction: column; gap: 20px;">
                                <div class="input-group">
                                    <label style="font-size: 11px;">Upload Image</label>
                                    <div class="custom-file-upload">
                                        <input type="file" name="cover_file" id="coverFileInput">
                                        <div class="custom-file-ui">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Choose Image</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label style="font-size: 11px;">...OR Use URL</label>
                                    <input type="url" name="cover_url" id="coverUrlInput" value="{{ old('cover_url') }}"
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
                                <input type="url" name="link" value="{{ old('link') }}" placeholder="https://...">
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
        const previewPlaceholder = document.getElementById('previewPlaceholder');

        function updatePreview(src) {
            if (src) {
                coverPreview.src = src;
                coverPreview.style.display = 'block';
                previewPlaceholder.style.display = 'none';
            } else {
                coverPreview.style.display = 'none';
                previewPlaceholder.style.display = 'block';
            }
        }

        coverFileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    updatePreview(e.target.result);
                    coverUrlInput.value = '';
                }
                reader.readAsDataURL(file);
            }
        });

        coverUrlInput.addEventListener('input', function () {
            if (this.value) {
                updatePreview(this.value);
                coverFileInput.value = '';
            } else {
                updatePreview(null);
            }
        });
    </script>
@endsection