@extends('admin.layouts.app')
@section('page-title', 'Detail Pesanan')
@section('title', 'Detail Pesanan')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $transaksi->nomor_transaksi }}</div>
        <div class="page-sub">Dipesan {{ $transaksi->formatted_tanggal_waktu }} • {{ $transaksi->nama_pelanggan ?: 'Pelanggan' }}</div>
    </div>
    <a href="{{ route('pegawai.pesanan.index') }}" class="btn-sm btn-white">Kembali</a>
</div>

<div class="two-col">
    <div class="panel">
        <div class="panel-title">Ringkasan Pesanan</div>
        <table class="summary-stack">
            <tbody>
                <tr><th>Status</th><td><span class="badge badge-{{ \App\Support\OrderStatus::badge($transaksi->status) }}">{{ $transaksi->status_label }}</span></td></tr>
                <tr><th>Sumber</th><td>{{ $transaksi->sumber_label }}</td></tr>
                @if($transaksi->disetujui_at)<tr><th>Disetujui oleh</th><td>{{ $transaksi->disetujuiOleh?->name ?: '-' }} • {{ $transaksi->disetujui_at->translatedFormat('d M Y, H:i') }}</td></tr>@endif
                <tr><th>Metode bayar</th><td>{{ strtoupper($transaksi->metode_pembayaran) }}</td></tr>
                <tr><th>Pengambilan</th><td>{{ $transaksi->metode_pengambilan === 'pengiriman' ? 'Dikirim' : 'Ambil di toko' }}</td></tr>
                @if($transaksi->alamat_pengiriman)<tr><th>Alamat</th><td>{{ $transaksi->alamat_pengiriman }}</td></tr>@endif
                <tr><th>WhatsApp</th><td>
                    {{ $transaksi->no_telepon_pelanggan ?: '-' }}
                    @if($transaksi->linkWhatsapp()) <a class="link-wa" href="{{ $transaksi->linkWhatsapp() }}" target="_blank" rel="noopener">Chat WA</a>@endif
                </td></tr>
                <tr><th>Batas bayar</th><td>{{ $transaksi->batas_bayar_at?->translatedFormat('d M Y, H:i') ?: '-' }}</td></tr>
                <tr><th>Uang diterima</th><td>{{ $transaksi->formatted_uang_diterima }}</td></tr>
                <tr><th>Kembalian</th><td>{{ $transaksi->formatted_kembalian }}</td></tr>
                <tr><th>Stok sudah dikurangi</th><td>{{ $transaksi->stok_dikurangi ? 'Ya' : 'Belum' }}</td></tr>
                @if($transaksi->alasan_penolakan)<tr><th>Alasan penolakan</th><td style="color:#991B1B">{{ $transaksi->alasan_penolakan }}</td></tr>@endif
            </tbody>
        </table>

        <div class="divider"></div>
        <strong style="font-size:.9rem">Item Pesanan</strong>
        <div class="table-wrap" style="margin-top:.6rem">
            <table>
                <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach($transaksi->details as $detail)
                        <tr>
                            <td>{{ $detail->nama_produk }}</td>
                            <td>Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>{{ $detail->subtotal_format }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr><th colspan="3">Total</th><th>{{ $transaksi->formatted_total }}</th></tr></tfoot>
            </table>
        </div>
    </div>

    <div>
        @php
            $status = $transaksi->status;
            $tahapSaatIni = \App\Support\OrderStatus::tahapPublik($status);
            $langkahLabel = ['Pemrosesan pesanan', 'Penyerahan ke pengunjung'];
            $bolehTolak = in_array($status, [
                \App\Support\OrderStatus::MENUNGGU_PERSETUJUAN,
                \App\Support\OrderStatus::MENUNGGU_PEMBAYARAN,
                \App\Support\OrderStatus::DIBAYAR,
                \App\Support\OrderStatus::DITERIMA,
                \App\Support\OrderStatus::DIPROSES,
                \App\Support\OrderStatus::DIKIRIM,
                \App\Support\OrderStatus::SIAP_DIAMBIL,
            ], true);
        @endphp

        <div class="panel">
            <div class="panel-title">Tahap Pesanan</div>
            <div class="stepper">
                @foreach($langkahLabel as $index => $label)
                    <div class="step @if($index < $tahapSaatIni) done @endif @if($index === $tahapSaatIni) active @endif">
                        <span class="step-line"></span>
                        <div class="step-dot">{{ $index < $tahapSaatIni ? 'OK' : $index + 1 }}</div>
                        <div class="step-label">{{ $label }}</div>
                    </div>
                @endforeach
            </div>

            @if($bolehTolak)
                <form id="formTolakPesanan" method="POST" action="{{ route('pegawai.pesanan.tolak', $transaksi) }}" onsubmit="return confirm('Tolak pesanan ini? Pelanggan akan mendapat notifikasi alasan.')">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="alasan_tahapan">Alasan penolakan</label>
                        <textarea id="alasan_tahapan" name="alasan" class="form-control" rows="2" minlength="5" maxlength="500" required placeholder="Contoh: Menu habis, silakan pesan menu lain."></textarea>
                    </div>
                </form>
            @endif

            @if($tahapanBerikutnya === \App\Support\OrderStatus::SELESAI)
                <form id="formSerahkanPesanan" class="action-form" method="POST" action="{{ route('pegawai.pesanan.serahkan', $transaksi) }}" onsubmit="return confirm('Pesanan sudah diserahkan ke pengunjung?')">
                    @csrf
                </form>
            @endif

            @if($bolehTolak || $tahapanBerikutnya === \App\Support\OrderStatus::SELESAI)
                <div class="action-pair">
                    @if($bolehTolak)<button class="btn-sm btn-red" type="submit" form="formTolakPesanan">Tolak</button>@endif
                    @if($tahapanBerikutnya === \App\Support\OrderStatus::SELESAI)<button class="btn-sm btn-green" type="submit" form="formSerahkanPesanan">Serahkan</button>@endif
                </div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-title">{{ $status === \App\Support\OrderStatus::SELESAI ? 'Pesanan Selesai' : 'Verifikasi Pembayaran' }}</div>
            @if($status === \App\Support\OrderStatus::SELESAI)
                <div><span class="badge badge-success">Selesai</span></div>
                <div class="hint">Selesai {{ $transaksi->status_updated_at?->translatedFormat('d M Y, H:i') ?: '-' }}</div>
            @elseif($transaksi->metode_pembayaran === 'qris')
                <div class="hint" style="margin-bottom:.75rem">Periksa bukti transfer, nominal, waktu transaksi, dan merchant sebelum memvalidasi.</div>
                @if($transaksi->bukti_pembayaran)
                    <a class="btn-sm btn-outline-red proof-link" href="{{ $transaksi->bukti_url }}" target="_blank" rel="noopener">Lihat bukti</a>
                    <div class="hint">Merchant: {{ $pengaturan->qris_nama_merchant ?: '-' }}</div>
                @else
                    <div class="hint">Pelanggan belum mengunggah bukti bayar.</div>
                @endif

                @if($status === \App\Support\OrderStatus::MENUNGGU_VERIFIKASI)
                    <form id="formTolakPembayaran" method="POST" action="{{ route('pegawai.pesanan.verifikasiQris', $transaksi) }}" onsubmit="return confirm('Tolak pembayaran ini? Pelanggan harus mengunggah ulang bukti bayar.')">
                        @csrf
                        <input type="hidden" name="keputusan" value="tolak">
                        <div class="form-group">
                            <label class="form-label" for="alasan">Alasan penolakan</label>
                            <textarea id="alasan" name="alasan" class="form-control" rows="2" minlength="5" maxlength="500" required placeholder="Contoh: Bukti bayar buram, tidak terlihat nominalnya."></textarea>
                        </div>
                    </form>
                    <form id="formValidasiPembayaran" class="action-form" method="POST" action="{{ route('pegawai.pesanan.verifikasiQris', $transaksi) }}" onsubmit="return confirm('Validasi pembayaran ini? Stok akan dikurangi otomatis.')">
                        @csrf
                        <input type="hidden" name="keputusan" value="valid">
                    </form>
                    <div class="action-pair">
                        <button class="btn-sm btn-red" type="submit" form="formTolakPembayaran">Tolak</button>
                        <button class="btn-sm btn-green" type="submit" form="formValidasiPembayaran">Validasi</button>
                    </div>
                @endif
            @else
                <div class="hint">Syarat: {{ $pengaturan->tunai_syarat ?: '-' }}</div>
                <div class="hint">Instruksi: {{ $pengaturan->tunai_instruksi ?: '-' }}</div>
                @if(in_array($status, [\App\Support\OrderStatus::MENUNGGU_PEMBAYARAN, \App\Support\OrderStatus::MENUNGGU_VERIFIKASI], true))
                    <div class="divider"></div>
                    <form method="POST" action="{{ route('pegawai.pesanan.konfirmasiTunai', $transaksi) }}" onsubmit="return confirm('Uang sudah diterima? Pesanan langsung diproses dan stok dikurangi.')">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="uang_diterima">Uang diterima (Rp)</label>
                            <input id="uang_diterima" name="uang_diterima" type="number" min="0" step="1" class="form-control" value="{{ $transaksi->total_harga }}" required>
                        </div>
                        <button class="btn-sm btn-green">Terima uang</button>
                    </form>
                @endif
            @endif
        </div>

        <div class="panel">
            <div class="panel-title">Notifikasi ke Pelanggan</div>
            @forelse($transaksi->notifikasi as $notif)
                <div style="padding:.5rem 0;border-bottom:1px solid var(--border)">
                    <strong style="font-size:.83rem">{{ $notif->judul }}</strong>
                    <div class="hint">{{ $notif->pesan }}</div>
                    <div class="hint">{{ $notif->created_at?->translatedFormat('d M Y, H:i') }} • {{ strtoupper($notif->channel) }}</div>
                </div>
            @empty
                <div class="hint">Belum ada notifikasi.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
