<div class="card border-success h-100">
    <div class="card-header bg-header h2 text-center">ANTRIAN POLIKLINIK</div>
    <div class="card-body bg-content">
        <strong style="font-size: 1.5rem">
            <table class="table table-bordered">
                <thead>
                    <tr class="text-center">
                        <td>Klinik</td>
                        <td>Dokter</td>
                        <td>Pasien</td>
                        <td>No. Urut</td>
                        <td>Mulai Praktek</td>
                        <td>Selesai Praktek</td>
                    </tr>
                </thead>
                @php
                    $jam_now = (int) date('H');
                    $menit_now = (int) date('i');
                @endphp
                @foreach ($data_kirim as $datanya)
                    @php
                        $jam_praktek = (int) Str::substr($datanya->waktu_selesai, 0, 2);
                        $menit_praktek = (int) Str::substr($datanya->waktu_selesai, 3, 2);
                        if ($jam_now >= $jam_praktek && $menit_now > $menit_praktek) {
                            $color = 'bg-red';
                        } else {
                            $color = 'bg-green';
                        }
                    @endphp
                    <tr class="{{ $color }}">
                        <td>{{ $datanya->nama_bagian }}</td>
                        <td>{{ $datanya->nama_pegawai }}</td>
                        <td>{{ $datanya->nama_pasien }}</td>
                        <td class="text-center">
                            @if ($datanya->nasabah_id == 145)
                                {{ $datanya->no_dokter }}
                            @else
                                NON-BPJS
                            @endif
                        </td>
                        <td class="text-center">{{ Str::substr($datanya->waktu_mulai, 0, 5) }}</td>
                        <td class="text-center">{{ Str::substr($datanya->waktu_selesai, 0, 5) }}</td>
                    </tr>
                @endforeach
            </table>
        </strong>
    </div>
</div>
