<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $transaksi->nomor_transaksi }} - {{ $profil->nama_usaha }}</title>
    <style>
        @page { size: 58mm auto; margin: 0; }
        * { box-sizing: border-box; }
        input[type="number"] { -moz-appearance: textfield; appearance: textfield; }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; appearance: none; display: none; margin: 0; }
        html, body { margin: 0; padding: 0; background: #fff; }
        html, body, * { scrollbar-width: none; -ms-overflow-style: none; }
        html::-webkit-scrollbar, body::-webkit-scrollbar, *::-webkit-scrollbar { display: none; width: 0; height: 0; }
        body { color: #111; font-family: 'Courier New', Courier, monospace; font-size: 14px; line-height: 1.45; }
        .print-bar { display: flex; justify-content: center; padding: 12px; font-family: Arial, sans-serif; }
        .print-btn {
            min-height: 44px; padding: 10px 18px; border: 0; border-radius: 8px;
            background: #111; color: #fff; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer;
        }
        .nota { width: min(100% - 2rem, 420px); margin: 0 auto; padding: 1.25rem 0 2rem; }
        .center { text-align: center; }
        .shop { font-size: 12px; font-weight: 800; text-transform: uppercase; overflow-wrap: anywhere; }
        .muted { color: #555; }
        .rule { border-top: 1px dashed #777; margin: 3mm 0; }
        .row { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 4px; }
        .row span { color: #555; flex: 0 0 auto; }
        .row strong { text-align: right; max-width: 72%; min-width: 0; overflow-wrap: anywhere; }
        .item { margin-bottom: 3mm; }
        .item-name { font-weight: 800; overflow-wrap: anywhere; }
        .item-line { display: flex; justify-content: space-between; gap: 8px; }
        .item-line span, .item-line strong { min-width: 0; overflow-wrap: anywhere; }
        .item-line strong { text-align: right; }
        .total { display: flex; justify-content: space-between; align-items: baseline; gap: 6px; font-size: 12px; font-weight: 800; }
        @media screen and (max-width: 480px) {
            .nota { width: calc(100% - 2rem); }
            .row { gap: 8px; }
        }
        @media print {
            .print-bar { display: none; }
            body { font-size: 10px; line-height: 1.35; }
            .nota { width: 58mm; max-width: 100%; margin: 0; padding: 3mm 2mm 5mm; }
        }
    </style>
</head>
<body>
    <div class="print-bar">
        <button class="print-btn" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <main class="nota">
        <div class="center shop">{{ $profil->nama_usaha }}</div>
        <div class="center muted">Nota pesanan</div>
        <div class="rule"></div>

        <div class="row"><span>No</span><strong>{{ $transaksi->nomor_transaksi }}</strong></div>
        <div class="row"><span>Tanggal</span><strong>{{ $transaksi->formatted_tanggal_waktu }}</strong></div>
        <div class="row"><span>Nama</span><strong>{{ $transaksi->nama_pelanggan ?: 'Pelanggan' }}</strong></div>
        <div class="row"><span>WA</span><strong>{{ $transaksi->no_telepon_pelanggan ?: '-' }}</strong></div>
        <div class="row"><span>Pesan</span><strong>{{ $transaksi->metode_pengambilan === 'pengiriman' ? 'Dikirim' : 'Ambil di toko' }}</strong></div>
        <div class="row"><span>Bayar</span><strong>{{ strtoupper($transaksi->metode_pembayaran) }}</strong></div>
        <div class="row"><span>Status</span><strong>{{ $transaksi->status_label }}</strong></div>
        @if($transaksi->alamat_pengiriman)
            <div class="row"><span>Alamat</span><strong>{{ $transaksi->alamat_pengiriman }}</strong></div>
        @endif

        <div class="rule"></div>
        @foreach($transaksi->details as $detail)
            <div class="item">
                <div class="item-name">{{ $detail->nama_produk }}</div>
                <div class="item-line">
                    <span>{{ $detail->jumlah }} x Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
                    <strong>{{ $detail->subtotal_format }}</strong>
                </div>
            </div>
        @endforeach
        @if($transaksi->metode_pengambilan === 'pengiriman')
            <div class="item">
                <div class="item-name">Ongkos kirim</div>
                <div class="item-line"><span>1 x Rp{{ number_format($pengaturan->tarif_pengiriman, 0, ',', '.') }}</span><strong>Rp{{ number_format($pengaturan->tarif_pengiriman, 0, ',', '.') }}</strong></div>
            </div>
        @endif
        <div class="rule"></div>
        <div class="total"><span>TOTAL</span><strong>{{ $transaksi->formatted_total }}</strong></div>
        <div class="rule"></div>
        <div class="center muted">Terima kasih sudah memesan.</div>
    </main>
</body>
</html>
