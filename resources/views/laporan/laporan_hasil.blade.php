<div class="row mb-2">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <th>#</th>
                    <th>Jenis</th>
                    <th>No. Urut</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Selisih</th>
                    <th>Pasien</th>
                    <th>Klinik</th>
                    <th>Dokter</th>
                    <th>Keterangan</th>
                </thead>
                <tbody>
                    @foreach ($list_antrian_urutan as $antrian_urutan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $antrian_urutan->jenis_antrian }}</td>
                            <td>{{ $antrian_urutan->urutan }}</td>
                            <td>{{ date('d/m/Y H:i:s', strtotime($antrian_urutan->check_in)) }}</td>
                            <td>{{ $antrian_urutan->check_out ? date('d/m/Y H:i:s', strtotime($antrian_urutan->check_out)) : '-' }}</td>
                            <td>{{ $antrian_urutan->selisih }}</td>
                            <td>{{ $antrian_urutan->nama_pasien }}</td>
                            <td>{{ $antrian_urutan->nama_bagian }}</td>
                            <td>{{ $antrian_urutan->nama_pegawai }}</td>
                            <td>{{ $antrian_urutan->jenis_obat }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
