<div class="panel panel-ringkasan">
    <div class="ringkasan-head">
        <div>
            <div class="ringkasan-eyebrow">Ringkasan hari ini</div>
            <h2 class="ringkasan-judul">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</h2>
        </div>
        <span class="ringkasan-sumber">Angka diambil dari transaksi yang tersimpan</span>
    </div>

    @php
        $paddingGrafik = 6;
        $labelTanggal = collect($ringkasan['tren'])->pluck('label')->all();
        $rupiahGrafik = fn($angka) => 'Rp'.number_format($angka, 0, ',', '.');
        $pengunjungGrafik = fn($angka) => $angka.' pengunjung';
        // Menangani fungsi pembantu pada bagian ini.
        $bangunGrafik = function (string $kunci, int $lebarGrafik, int $tinggiGrafik) use ($ringkasan, $paddingGrafik): array {
            $nilai = array_column($ringkasan['tren'], $kunci);
            $maks = max(1, max($nilai));
            $jumlah = count($nilai);
            $titik = [];

            foreach ($nilai as $i => $angka) {
                $x = $jumlah > 1 ? $paddingGrafik + $i * (($lebarGrafik - 2 * $paddingGrafik) / ($jumlah - 1)) : $lebarGrafik / 2;
                $y = $tinggiGrafik - $paddingGrafik - ($angka / $maks) * ($tinggiGrafik - 2 * $paddingGrafik);

                $titik[] = [
                    'x' => round($x, 1),
                    'y' => round($y, 1),
                    'label' => $ringkasan['tren'][$i]['label'],
                    'nilai' => $angka,
                ];
            }

            return [
                'lebar' => $lebarGrafik,
                'tinggi' => $tinggiGrafik,
                'garis' => collect($titik)->map(fn($item) => $item['x'].','.$item['y'])->implode(' '),
                'titik' => $titik,
            ];
        };
        $grafikUangKecil = $bangunGrafik('uang', 320, 72);
        $grafikUangBesar = $bangunGrafik('uang', 720, 220);
        $grafikPengunjungKecil = $bangunGrafik('pengunjung', 320, 72);
        $grafikPengunjungBesar = $bangunGrafik('pengunjung', 720, 220);
    @endphp

    <div class="ringkasan-utama">
        <div class="ringkasan-item">
            <div class="ringkasan-label-row">
                <span class="ringkasan-label">Uang masuk hari ini</span>
            </div>
            <strong class="ringkasan-nilai">Rp{{ number_format($ringkasan['uangMasukHariIni'], 0, ',', '.') }}</strong>
            <button type="button" class="ringkasan-grafik-trigger" data-grafik="uang" aria-expanded="false" aria-controls="grafik-uang-besar" aria-label="Perbesar tren uang masuk 7 hari terakhir" data-label-perbesar="Perbesar tren uang masuk 7 hari terakhir" data-label-kecilkan="Kecilkan tren uang masuk 7 hari terakhir">
                <span class="ringkasan-grafik ringkasan-grafik-kecil">
                    @include('partials._grafik-ringkasan', [
                        'grafik' => $grafikUangKecil,
                        'judul' => 'Tren uang masuk 7 hari terakhir',
                        'formatNilai' => $rupiahGrafik,
                        'labelTanggal' => $labelTanggal,
                        'ukuran' => 'kecil',
                    ])
                </span>
                <span class="ringkasan-grafik ringkasan-grafik-besar" id="grafik-uang-besar" hidden>
                    @include('partials._grafik-ringkasan', [
                        'grafik' => $grafikUangBesar,
                        'judul' => 'Tren uang masuk 7 hari terakhir',
                        'formatNilai' => $rupiahGrafik,
                        'labelTanggal' => $labelTanggal,
                        'ukuran' => 'besar',
                    ])
                </span>
            </button>
        </div>
        <div class="ringkasan-item">
            <div class="ringkasan-label-row">
                <span class="ringkasan-label">Pengunjung hari ini</span>
            </div>
            <strong class="ringkasan-nilai">{{ $ringkasan['pengunjungHariIni'] }}</strong>
            <span class="ringkasan-catatan">Sudah dikonfirmasi atau pesanan sudah diambil</span>
            <button type="button" class="ringkasan-grafik-trigger" data-grafik="pengunjung" aria-expanded="false" aria-controls="grafik-pengunjung-besar" aria-label="Perbesar tren pengunjung 7 hari terakhir" data-label-perbesar="Perbesar tren pengunjung 7 hari terakhir" data-label-kecilkan="Kecilkan tren pengunjung 7 hari terakhir">
                <span class="ringkasan-grafik ringkasan-grafik-kecil">
                    @include('partials._grafik-ringkasan', [
                        'grafik' => $grafikPengunjungKecil,
                        'judul' => 'Tren pengunjung 7 hari terakhir',
                        'formatNilai' => $pengunjungGrafik,
                        'labelTanggal' => $labelTanggal,
                        'ukuran' => 'kecil',
                    ])
                </span>
                <span class="ringkasan-grafik ringkasan-grafik-besar" id="grafik-pengunjung-besar" hidden>
                    @include('partials._grafik-ringkasan', [
                        'grafik' => $grafikPengunjungBesar,
                        'judul' => 'Tren pengunjung 7 hari terakhir',
                        'formatNilai' => $pengunjungGrafik,
                        'labelTanggal' => $labelTanggal,
                        'ukuran' => 'besar',
                    ])
                </span>
            </button>
        </div>
    </div>

    <div class="ringkasan-antrian">
        <div class="ringkasan-antrian-judul">Antrian saat ini</div>
        <div class="ringkasan-antrian-grid">
            @foreach(\App\Support\OrderStatus::grupAntrean() as $kunci => $statuses)
                <a href="{{ route($ruteAntrian, ['grup' => $kunci]) }}" class="antrian-item">
                    <strong class="antrian-nilai">{{ $ringkasan['antrian'][$kunci] }}</strong>
                    <span class="antrian-label">{{\App\Support\OrderStatus::labelGrupAntrean($kunci)}}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
