@php
    $isEdit = isset($asset);
    $selectedCategory = old('category_id', $isEdit ? $asset->category_id : ($categories->first()->id ?? ''));
    $defaultAssetCode = old('asset_code', $isEdit ? $asset->asset_code : ($defaultCode ?? ''));
    $priceValue = old('unit_price', $isEdit ? rtrim(rtrim(number_format((float) $asset->unit_price, 2, '.', ''), '0'), '.') : '');
    $dateValue = old('purchase_date', $isEdit && $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : ($isEdit ? '' : now()->format('Y-m-d')));
@endphp

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <span class="alert-icon"><x-icon name="alert" /></span>
        <span class="alert-text">Terdapat {{ $errors->count() }} isian yang perlu diperbaiki. Silakan periksa kolom bertanda merah di bawah.</span>
    </div>
@endif

<div class="form-section">
    <h2 class="section-title">Identitas Aset</h2>
    <div class="form-grid">
        <div class="form-group @error('category_id') has-error @enderror">
            <label for="category_id">Kategori <span class="req">*</span></label>
            <select id="category_id" name="category_id" required>
                <option value="">— Pilih Kategori —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) $selectedCategory === (string) $cat->id)>
                        {{ $cat->name }} ({{ $cat->code }})
                    </option>
                @endforeach
            </select>
            @error('category_id') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('asset_code') has-error @enderror">
            <label for="asset_code">Kode Aset <span class="req">*</span></label>
            <input type="text" id="asset_code" name="asset_code" maxlength="50" value="{{ $defaultAssetCode }}"
                   @if (! $isEdit && isset($suggestedCodes)) data-suggested-codes='@json($suggestedCodes)' @endif
                   placeholder="AST-SRV-004" required>
            <span class="field-help">Harus unik. Contoh: <code>AST-SRV-004</code></span>
            @error('asset_code') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group span-2 @error('name') has-error @enderror">
            <label for="name">Nama Aset <span class="req">*</span></label>
            <input type="text" id="name" name="name" maxlength="150" value="{{ old('name', $isEdit ? $asset->name : '') }}"
                   placeholder="Contoh: Rack Server HP ProLiant DL360 Gen10" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('brand') has-error @enderror">
            <label for="brand">Merek / Vendor</label>
            <input type="text" id="brand" name="brand" maxlength="100" value="{{ old('brand', $isEdit ? $asset->brand : '') }}"
                   placeholder="Contoh: Dell, MikroTik, Lenovo">
            @error('brand') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('serial_number') has-error @enderror">
            <label for="serial_number">Nomor Seri (S/N)</label>
            <input type="text" id="serial_number" name="serial_number" maxlength="100" value="{{ old('serial_number', $isEdit ? $asset->serial_number : '') }}"
                   placeholder="Contoh: SN-2026-00192">
            @error('serial_number') <span class="field-error">{{ $message }}</span> @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <h2 class="section-title">Penempatan, Nilai &amp; Status</h2>
    <div class="form-grid">
        <div class="form-group @error('location') has-error @enderror">
            <label for="location">Lokasi</label>
            <input type="text" id="location" name="location" maxlength="120" value="{{ old('location', $isEdit ? $asset->location : '') }}"
                   placeholder="Contoh: Rack A - U06">
            @error('location') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('pic_name') has-error @enderror">
            <label for="pic_name">Penanggung Jawab (PIC)</label>
            <input type="text" id="pic_name" name="pic_name" maxlength="100" value="{{ old('pic_name', $isEdit ? $asset->pic_name : '') }}"
                   placeholder="Contoh: Raka Pratama">
            @error('pic_name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('quantity') has-error @enderror">
            <label for="quantity">Jumlah Unit <span class="req">*</span></label>
            <input type="number" id="quantity" name="quantity" min="1" step="1" value="{{ old('quantity', $isEdit ? $asset->quantity : 1) }}" required>
            @error('quantity') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('unit_price') has-error @enderror">
            <label for="unit_price">Harga Satuan (Rp)</label>
            <input type="text" id="unit_price" name="unit_price" inputmode="decimal" value="{{ $priceValue }}" placeholder="Contoh: 15000000">
            <span class="field-help" id="totalPreview">Perkiraan total: Rp 0</span>
            @error('unit_price') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('purchase_date') has-error @enderror">
            <label for="purchase_date">Tanggal Beli</label>
            <input type="date" id="purchase_date" name="purchase_date" value="{{ $dateValue }}">
            @error('purchase_date') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group @error('status') has-error @enderror">
            <label for="status">Status <span class="req">*</span></label>
            <select id="status" name="status" required>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $isEdit ? $asset->status : 'aktif') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group span-2">
            <label for="notes">Catatan Tambahan</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Spesifikasi singkat, garansi, atau informasi perawatan...">{{ old('notes', $isEdit ? $asset->notes : '') }}</textarea>
        </div>
    </div>
</div>
