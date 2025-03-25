@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Laporan Antrian Farmasi</h1>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-1 col-form-label">Tanggal</label>
                            <div class="col-sm-5">
                                <input class="form-control" id="tgl_awal" type="date">
                            </div>
                            <div class="col-sm-5">
                                <input class="form-control" id="tgl_akhir" type="date">
                            </div>
                            <button class="btn btn-primary col-sm-1" id="submit" type="submit">Submit</button>
                        </div>
                        <div class="row mb-3" id="export">
                            <a class="btn btn-secondary" href="{{ route('antrian_urutan.export', ['tgl_awal' => $tgl_awal, 'tgl_akhir' => $tgl_akhir]) }}">Excel</a>
                        </div>
                        <div class="row" id="laporan_hasil"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $("#submit").click(function() {
            let tgl_awal = $('#tgl_awal').val();
            let tgl_akhir = $('#tgl_akhir').val();
            $.post("{{ route('antrian_urutan.laporan_hasil') }}", {
                    _token: "{{ csrf_token() }}",
                    tgl_awal: tgl_awal,
                    tgl_akhir: tgl_akhir
                },
                function(data) {
                    $("#laporan_hasil").html(data);
                    $("#export").show();
                });
        });
        $("#export").hide();
    </script>
@endpush
