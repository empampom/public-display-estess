<div class="col-12 h-50 pb-2">
    <div class="card border-success h-100">
        <div class="card-header bg-header h2">PEMANGGILAN SEBELUMNYA</div>
        <div class="card-body bg-content d-flex align-items-center justify-content-center">
            <table class="table table-borderless">
                <tr>
                    <td class="h1">{{ $data_kirim[1]->nama_tindakan ?? '' }}</td>
                </tr>
                <tr>
                    <td class="display-1 text-dark" style="font-weight: bolder; line-height: 3vw">{{ $data_kirim[1]->no_dokter ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="h1 text-dark">{{ $data_kirim[1]->nama_pasien ?? '' }}</td>
                </tr>
                <tr>
                    <td class="h1">{{ $data_kirim[1]->nama_bagian ?? '' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
<div class="col-12 h-50 pt-2">
    <div class="card border-success h-100">
        <div class="card-header bg-header h2">PEMANGGILAN SAAT INI</div>
        <div class="card-body bg-content d-flex align-items-center justify-content-center">
            <table class="table table-borderless">
                <tr>
                    <td class="h1">{{ $data_kirim[0]->nama_tindakan ?? '' }}</td>
                </tr>
                <tr>
                    <td class="display-1 text-dark" style="font-weight: bolder; line-height: 3vw">{{ $data_kirim[0]->no_dokter ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="h1 text-dark">{{ $data_kirim[0]->nama_pasien ?? '' }}</td>
                </tr>
                <tr>
                    <td class="h1">{{ $data_kirim[0]->nama_bagian ?? '' }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
