@php
    $prefix = $prefix ?? '';
    $editMode = $editMode ?? (bool) $produk;
    $sumberForm = old('form_sumber', $editMode ? 'edit' : 'tambah');
    $formAktif = $sumberForm === ($editMode ? 'edit' : 'tambah');
    // Menangani fungsi pembantu pada bagian ini.
    $nilai = function (string $field, $default = null) use ($formAktif) {
        return $formAktif ? old($field, $default) : $default;
    };
    $id = fn (string $field) => $prefix.$field;
    $kategoriPilihan = ['Makanan', 'Minuman', 'Camilan'];
    $kategoriSaatIni = $nilai('kategori', $produk?->kategori ?? 'Makanan');
    $statusSaatIni = $nilai('status', $produk?->status ?? 'aktif');
@endphp

<div class="produk-form-grid">
    <div class="form-group produk-span-2">
        <label class="form-label" for="{{ $id('nama') }}">Nama produk</label>
        <input id="{{ $id('nama') }}" name="nama" type="text" class="form-control" value="{{ $nilai('nama', $produk?->nama) }}" required maxlength="255">
        @if($formAktif) @error('nama') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>

    <div class="form-group">
        <label class="form-label" for="{{ $id('kategori') }}">Kategori</label>
        <select id="{{ $id('kategori') }}" name="kategori" class="form-control" required>
            @foreach($kategoriPilihan as $kat)
                <option value="{{ $kat }}" {{ strcasecmp((string) $kategoriSaatIni, $kat) === 0 ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
            @if($kategoriSaatIni && ! in_array(strtolower((string) $kategoriSaatIni), ['makanan', 'minuman', 'camilan'], true))
                <option value="{{ $kategoriSaatIni }}" selected>{{ $kategoriSaatIni }}</option>
            @endif
        </select>
        @if($formAktif) @error('kategori') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>

    <div class="form-group">
        <label class="form-label" for="{{ $id('status') }}">Status</label>
        <select id="{{ $id('status') }}" name="status" class="form-control">
            @foreach(['aktif' => 'Aktif (muncul di menu)', 'nonaktif' => 'Nonaktif (tidak muncul di menu)'] as $value => $label)
                <option value="{{ $value }}" {{ $statusSaatIni === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @if($formAktif) @error('status') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>

    @if($editMode)
        <div class="form-group produk-span-2">
            <label class="produk-check" for="{{ $id('is_best_seller') }}">
                <input id="{{ $id('is_best_seller') }}" name="is_best_seller" type="checkbox" value="1" {{ $nilai('is_best_seller') ? 'checked' : '' }}>
                <span>Best Seller</span>
            </label>
        </div>
    @endif

    <div class="form-group">
        <label class="form-label" for="{{ $id('harga') }}">Harga (Rp)</label>
        <input id="{{ $id('harga') }}" name="harga" type="number" min="0" step="1" class="form-control" value="{{ $nilai('harga', $produk?->harga) }}" required>
        @if($formAktif) @error('harga') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>

    <div class="form-group">
        <label class="form-label" for="{{ $id('stok') }}">Stok</label>
        <input id="{{ $id('stok') }}" name="stok" type="number" min="0" class="form-control" value="{{ $nilai('stok', $produk?->stok ?? 0) }}" required>
        @if($formAktif) @error('stok') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>

    <div class="form-group produk-span-2">
        <label class="form-label" for="{{ $id('deskripsi') }}">Deskripsi</label>
        <textarea id="{{ $id('deskripsi') }}" name="deskripsi" class="form-control" rows="2">{{ $nilai('deskripsi', $produk?->deskripsi) }}</textarea>
    </div>

    <div class="form-group produk-span-4">
        <label class="form-label" for="{{ $id('gambar') }}">Gambar produk {{ $editMode ? '(kosongkan jika tidak diganti)' : '' }}</label>
        @if($editMode)
            <img id="{{ $id('gambarPreview') }}" class="thumb produk-preview" src="{{ $produk?->gambar_url ?? '' }}" alt="Pratinjau gambar produk" {{ $produk ? '' : 'hidden' }}>
        @endif
        <input id="{{ $id('gambar') }}" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="form-control">
        <div class="hint">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
        @if($formAktif) @error('gambar') <div class="field-error">{{ $message }}</div> @enderror @endif
    </div>
</div>
