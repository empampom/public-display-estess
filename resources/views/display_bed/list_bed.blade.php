@php
    $arr_bagian = [];
    foreach ($data_kirim1 as $datanya1) {
        $bagian_id = $datanya1->bagian_id;
        $nama_bagian = $datanya1->nama_bagian;
        $kelas_ruang_id = $datanya1->kelas_ruang_id;
        $nama_kelas_ruang = $datanya1->nama_kelas_ruang;
        $status = $datanya1->status;
        $jumlah = $datanya1->jumlah;

        if (!in_array($bagian_id, $arr_bagian)) {
            $arr_bagian[] = $bagian_id;
            $arr_nama_bagian[$bagian_id] = $nama_bagian;

            $arr_kelas[$bagian_id] = [];
        }

        if (!in_array($kelas_ruang_id, $arr_kelas[$bagian_id])) {
            $arr_kelas[$bagian_id][] = $kelas_ruang_id;
            $arr_nama_kelas[$kelas_ruang_id] = $nama_kelas_ruang;
        }

        $arr_jumlah[$bagian_id][$kelas_ruang_id][$status] = $jumlah;
    }

    foreach ($data_kirim2 as $datanya2) {
        $bagian_id = $datanya2->bagian_id;
        $kelas_id = $datanya2->kelas_id;
        $jumlah_pesanan = $datanya2->jumlah_pesanan;

        $arr_jumlah_pesanan[$bagian_id][$kelas_id] = $jumlah_pesanan;
    }
@endphp

<div class="row row-cols-3 g-2 p-2">
    @foreach ($arr_bagian as $bagian)
        <div class="col">
            <div class="card border-success h-100">
                <div class="card-header fw-bold bg-header">
                    {{ $arr_nama_bagian[$bagian] }}
                </div>
                <div class="card-body bg-content">
                    <table class="table table-sm table-striped table-borderless">
                        <tr class="table-success">
                            <th>KELAS / TIPE</th>
                            <th class="text-center">TOTAL</th>
                            <th class="text-center">TERISI</th>
                            <th class="text-center">KOSONG</th>
                        </tr>
                        @foreach ($arr_kelas[$bagian] as $kelas)
                            @php
                                if (isset($arr_jumlah[$bagian][$kelas][1])) {
                                    $bed_kosong = $arr_jumlah[$bagian][$kelas][1];
                                } else {
                                    $bed_kosong = 0;
                                }
                                if (isset($arr_jumlah[$bagian][$kelas][2])) {
                                    $bed_terisi = $arr_jumlah[$bagian][$kelas][2];
                                } else {
                                    $bed_terisi = 0;
                                }
                                if (isset($arr_jumlah_pesanan[$bagian][$kelas])) {
                                    $bed_pesanan = $arr_jumlah_pesanan[$bagian][$kelas];
                                } else {
                                    $bed_pesanan = 0;
                                }

                                $total_bed = $bed_kosong + $bed_terisi;
                                $total_bed_terisi = $bed_terisi + $bed_pesanan;
                                if ($total_bed_terisi > $total_bed) {
                                    $total_bed_terisi = $total_bed;
                                }
                                $total_bed_kosong = $total_bed - $total_bed_terisi;
                            @endphp
                            <tr>
                                <td>{{ $arr_nama_kelas[$kelas] }}</td>
                                <td class="text-center">{{ $total_bed }}</td>
                                <td class="text-center">{{ $total_bed_terisi }}</td>
                                <td class="text-center">{{ $total_bed_kosong }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="row p-2">
    <div class="col-12">
        <h5 class="text-end">Last Update : {{ date('d/m/Y H:i:s') }}</h5>
    </div>
</div>
