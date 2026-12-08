@php
    $stok = max(0, (int) $item->stok);
    $habis = $stok <= 0;
    $stokMenipis = ! $habis && $stok <= 5;
    $kategori = strtolower(trim((string) ($kategori ?? $item->kategori ?? 'makanan')));
    $withLazy = $withLazy ?? true;
    $showFilterData = $showFilterData ?? false;
@endphp
<div class="product-card{{ $habis ? ' is-out' : '' }}"
     data-produk-id="{{ $item->id }}"
     data-stok="{{ $stok }}"
     @if($showFilterData)
     data-nama="{{ strtolower($item->nama) }}"
     data-kategori="{{ $kategori }}"
     @endif>
    <div class="product-card-img">
        <img src="{{ $item->gambar_url }}"
             alt="{{ $item->nama }}"
             width="400"
             height="400"
             @if($withLazy) loading="lazy" @endif
             decoding="async">
    </div>
    <div class="product-card-body">
        <div class="product-card-name">
            {{ $item->nama }}
            @if($item->is_best_seller)<span title="Best Seller" aria-label="Menu terlaris">⭐</span>@endif
        </div>
        <div class="product-card-stock{{ $habis ? ' is-out' : ($stokMenipis ? ' is-low' : '') }}" data-stock-label>
            @if($habis)
                Stok habis
            @else
                Sisa stok: {{ $stok }}
            @endif
        </div>
        <div class="product-card-footer">
            <span class="product-card-price">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
            <button type="button"
                    class="btn-pesan-item"
                    data-produk-id="{{ $item->id }}"
                    @if($habis)
                        disabled
                        aria-label="{{ $item->nama }}, stok habis"
                    @else
                        aria-label="Tambah {{ $item->nama }} ke pesanan"
                        onclick="tambahPesanan({{ $item->id }}, {{ \Illuminate\Support\Js::from($item->nama) }}, {{ (int) $item->harga }}, {{ \Illuminate\Support\Js::from($item->kategori) }}, this, {{ $stok }})"
                    @endif>
                {{ $habis ? 'Habis' : '+ Pesan' }}
            </button>
        </div>
    </div>
</div>
