@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-2">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-between">
                        <button class="btn btn-secondary btn-sm kembali">Kembali</button>
                        <h1 class="fw-bold">Laporan Waktu Tunggu</h1>
                        <div></div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body border border-primary">
                                        <form class="needs-validation" novalidate>
                                            @csrf
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Periode</label>
                                                <div class="col-sm-5">
                                                    <input class="form-control" id="tgl_awal" name="tgl_awal" type="date">
                                                </div>
                                                <div class="col-sm-5">
                                                    <input class="form-control" id="tgl_akhir" name="tgl_akhir" type="date">
                                                </div>
                                            </div>
                                            <center>
                                                <button class="btn btn-primary" id="submit" type="button">Submit</button>
                                            </center>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="hasil"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(".kembali").click(function() {
            window.location.href = "{{ route('home') }}";
        });
        $("#submit").click(function() {
            var antrian_id = {{ $antrian_id }};
            var tgl_awal = $("#tgl_awal").val();
            var tgl_akhir = $("#tgl_akhir").val();

            $.post("{{ route('antrian_urutan.laporan_hasil') }}", {
                    _token: "{{ csrf_token() }}",
                    antrian_id: antrian_id,
                    tgl_awal: tgl_awal,
                    tgl_akhir: tgl_akhir
                },
                function(data, status) {
                    $("#hasil").html(data);
                    // $('#datatable1').DataTable({
                    //     "paging": false,
                    //     "info": false
                    // });
                });
        });
    </script>
@endpush
