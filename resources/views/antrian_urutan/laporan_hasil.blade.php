@php
    foreach ($list_dispense as $dispense) {
        $registrasi_id = $dispense->registrasi_id;
        $tgl_dispense = $dispense->tgl_dispense;
        $jenis_obat = $dispense->jenis_obat;

        $waktu_dispense[$registrasi_id] = $tgl_dispense;
        $jenis_dispense[$registrasi_id] = $jenis_obat;
    }
@endphp

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Nomor Antrian</th>
            <th>Pasien</th>
            <th>Jenis Obat</th>
            <th>Check In</th>
            <th>Approval</th>
            <th>Check Out</th>
            <th>Waktu Tunggu (Menit)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list_antrian as $antrian)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ date_format(date_create($antrian->check_in), 'd/m/Y') }}</td>
                <td>{{ $antrian->urutan }}{{ $antrian->jenis }}</td>
                <td>{{ $antrian->nama_pasien }} ({{ $antrian->no_mr }})</td>
                <td>{{ $jenis_dispense[$antrian->registrasi_id] ?? '' }}</td>
                <td>{{ $antrian->check_in }}</td>
                <td>{{ $waktu_dispense[$antrian->registrasi_id] ?? '' }}</td>
                <td>{{ $antrian->check_out }}</td>
                <td>{{ $antrian->waktu_tunggu }}</td>
            </tr>
        @endforeach
    </tbody>
</table>