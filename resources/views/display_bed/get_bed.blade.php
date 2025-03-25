<table style="width: 100%">
    <tr>
        <td class="d-flex justify-content-evenly">
            @for ($i = 0; $i < $jumlah_bed && $i < 3; $i++)
                @php
                    $isi_popover = '<p>ID Bed : ' . $data_kirim[$i]->bed_id . '</p>' . '<p>Mo. MR : ' . $data_kirim[$i]->no_mr . '</p>' . '<p>Nama : ' . $data_kirim[$i]->nama_pasien . '</p>';
                    if ($data_kirim[$i]->status_bed == 5) {
                        $isi_popover .= isset($data_kirim[$i]->time_pulang) ? '<p>Persiapan : ' . date('d/m/Y H:i', strtotime($data_kirim[$i]->time_pulang)) . '</p>' : '';
                    }
                @endphp
                <span class="d-inline-block" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-content="{{ $isi_popover }}" tabindex="0">
                    <div class="bed-{{ $data_kirim[$i]->status_bed }}">
                        <i class="fa-solid fa-{{ $data_kirim[$i]->bentuk_kelamin }}" style="color: {{ $data_kirim[$i]->warna_kelamin }}"></i>
                        <i class="fa-solid fa-bed"></i>
                        <p style="font-size: 10px">{{ $data_kirim[$i]->nama_bed }}</p>
                    </div>
                </span>
            @endfor
        </td>
    </tr>
    <tr>
        <td>
            <p class="fs-4 fw-bold text-dark m-0 p-0">{{ $data_kirim[0]->no_kamar }}</p>
            <p class="fw-bold text-dark m-0 p-0">{{ $data_kirim[0]->nama_kelas_ruang }}</p>
        </td>
    </tr>
    @if ($jumlah_bed > 3)
        <tr>
            <td class="d-flex justify-content-evenly">
                @for ($i = 3; $i < $jumlah_bed && $i < 6; $i++)
                    @php
                        $isi_popover = '<p>ID Bed : ' . $data_kirim[$i]->bed_id . '</p>' . '<p>Mo. MR : ' . $data_kirim[$i]->no_mr . '</p>' . '<p>Nama : ' . $data_kirim[$i]->nama_pasien . '</p>';
                        if ($data_kirim[$i]->status_bed == 5) {
                            $isi_popover .= isset($data_kirim[$i]->time_pulang) ? '<p>Persiapan : ' . date('d/m/Y H:i', strtotime($data_kirim[$i]->time_pulang)) . '</p>' : '';
                        }
                    @endphp
                    <span class="d-inline-block" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-html="true" data-bs-content="{{ $isi_popover }}" tabindex="0">
                        <div class="bed-{{ $data_kirim[$i]->status_bed }}">
                            <i class="fa-solid fa-{{ $data_kirim[$i]->bentuk_kelamin }}" style="color: {{ $data_kirim[$i]->warna_kelamin }}"></i>
                            <i class="fa-solid fa-bed"></i>
                            <p style="font-size: 10px">{{ $data_kirim[$i]->nama_bed }}</p>
                        </div>
                    </span>
                @endfor
            </td>
        </tr>
    @endif
</table>
