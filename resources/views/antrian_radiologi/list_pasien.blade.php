<div class="card border-success h-100">
    <div class="card-header bg-header h2 text-center">ANTRIAN RADIOLOGI</div>
    <div class="card-body bg-content">
        <strong style="font-size: 1.5rem">
            <table class="table table-striped">
                <thead>
                    <tr class="text-center">
                        <td>Asal Order</td>
                        <td>Jenis Pemeriksaan</td>
                        <td>Pasien</td>
                    </tr>
                </thead>
                @foreach ($data_kirim as $datanya)
                    <tr>
                        <td>{{ $datanya->nama_asal_order }}</td>
                        <td>{{ $datanya->nama_tindakan }}</td>
                        <td>{{ $datanya->nama_pasien }}</td>
                    </tr>
                @endforeach
            </table>
        </strong>
    </div>
</div>
