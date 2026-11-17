@extends('layouts/app')

@push('style')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.8.0/main.css' rel='stylesheet' />
    <link href="{{ asset('vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Filter</h1>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label">Bulan/Tanggal</label>
                            <div class="col-sm-5">
                                <input class="form-control" id="tgl_awal" type="date">
                            </div>
                            <div class="col-sm-5">
                                <input class="form-control" id="tgl_akhir" type="date">
                            </div>
                        </div>
                        <div class="row mb-3" id="export">
                            <button class="btn btn-secondary" type="button" onclick="return data()">Filter</button>
                        </div>
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary btn-block" data-bs-toggle="modal"
                            data-bs-target="#staticBackdrop">
                            RIWAYAT PERJANJIAN
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="staticBackdropLabel">RIWAYAT PERJANJIAN</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="table-responsive" style="font-size: 10px !important;">
                                            @foreach ($riwayat_perjanjian as $key => $item)
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th align="center" colspan="32">
                                                            <center>TAHUN : {{ $key }}</center>
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <td>Bln/Tgl</td>
                                                        @for ($i = 1; $i <= 31; $i++)
                                                            <td>{{ $i }}</td>
                                                        @endfor
                                                    </tr>
                                                    @for ($i = 1; $i <= 12; $i++)
                                                        <tr>
                                                            <td> {{ $i }}</td>
                                                            @for ($ii = 1; $ii <= 31; $ii++)
                                                                @php
                                                                    $tanggal = $ii . "-" . $i . "-" . $key;   
                                                                @endphp
                                                                <td>
                                                                    @if(date('l', strtotime($tanggal)) == 'Sunday')
                                                                        <p class="text-danger">L</p>
                                                                    @else
                                                                        {{ $item[$i][$ii] ?? '' }}
                                                                    @endif
                                                                </td>
                                                            @endfor
                                                        </tr>
                                                    @endfor
                                                </table>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">List Perjanjian {{ $antrian->nama }}</h1>
                    </div>
                    <div class="card-body" id="list_pasien">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.8.0/main.js'></script>
    <script src="{{ asset('vendor/DataTables/datatables.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    events: [{
                        id: 'a',
                        title: 'my event',
                        start: '2024-05-04'
                    },],
                    selectOverlap: function (event) {
                        return event.rendering === 'background';
                    }
                });

                calendar.render();
            }
        });
    </script>
    <script>
        $(".loket").click(function () {
            window.location.href = $(this).val();
        });

        function refresh() {
            $.get("{{ route('antrian_urutan.perjanjian_refresh') }}", function (data, status) {
                $("#list_pasien").html(data);
            });
        }

        function data() {
            let tgl_awal = $('#tgl_awal').val();
            let tgl_akhir = $('#tgl_akhir').val();
            $.get("{{ url('antrian_urutan/perjanjian_refresh') }}" + "?tgl_awal=" + tgl_awal + "&tgl_akhir=" + tgl_akhir,
                function (data, status) {
                    $("#list_pasien").html(data);
                });
        }
        refresh();
        // $(document).ready(function() {
        //     setInterval(refresh, 10000);
        // });
    </script>

    <script src="{{ asset('custom/form.js') }}"></script>

    @if (session('status'))
        <script>
            var cetakan = window.open('', '', 'width=1000,height=2200');
            cetakan.document.write(
                "<center>" +
                "<span class='text-danger' style='font-size: 15px'>{{ env('APP_NAME_PUBLIC_DISPLAY') }}</span>" +
                "<br>" +
                "<span style='font-size: 20px'>PERJANJIAN LABORATORIUM</span><br><hr>" +
                "</center>" +
                "<table width='100%' border='0.2'>" +
                "<tr><td align='right'>Nama Pasien</td><td>:</td><td align='left'><b>{{ session('status')[2]['nama_pasien'] }}</b></td></tr>" +
                "<tr><td align='right'>No. MR</td><td>:</td><td align='left'><b>{{ session('status')[2]['no_mr'] }}</b></td></tr>" +
                "<tr><td align='right'>Asal Order</td><td>:</td><td align='left'><b>{{ session('status')[2]['nama_bagian'] }}</b></td></tr>" +
                "<tr><td align='right'>Tgl Order</td><td>:</td><td align='left'><b>{{ session('status')[2]['tgl_order'] }}</b></td></tr>" +
                "<tr><td align='right'>Tgl Kontrol</td><td>:</td><td align='left'><b>{!! session('status')[2]['tgl_kontrol'] !!}</b></td></tr>" +
                // "<tr><th colspan='3'><hr><h2>JADWAL PENGAMBILAN DARAH</h2><hr></th></tr>" +
                "<tr><td align='left' colspan='3'><hr><h2>PENGAMBILAN DARAH</h2></td></tr>" +
                "<tr><td align='left' colspan='3'><h1><u>{{ session('status')[2]['tanggalnya'] }}</u></h1></td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'><strong>Puasa / Tidak Puasa</strong></td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'><strong>WAJIB MAKAN</strong> jam 21.00 MALAM</td></tr>" +
                "<tr><td colspan='3'><h2><br>SYARAT PUASA 10 - 12 JAM </h2></td></tr>" +
                "<tr><td align='left' colspan='3'><strong>Jenis Pemeriksaan : {{ session('status')[2]['jenis_periksa_lab'] }}</strong></td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'><br><strong>PENGAMBILAN DARAH DIMULAI JAM 07.30 Pagi</strong></td></tr>" +
                // "<tr><td align='right' colspan='3'><strong><br>Paraf Petugas : ___________________</strong></td></tr>" +
                "</table>" +
                "<br>" +
                "<center>" +
                "<p style='font-size: 24px'><b>Harap dibawa ketika</b> <br> <strong> pengambilan darah lalu <br> mengambil nomor antrian</strong></p>" +
                "</center>" +
                "<br>"
            );
            cetakan.document.close();
            cetakan.print();
            cetakan.close();
        </script>
    @endif
@endpush