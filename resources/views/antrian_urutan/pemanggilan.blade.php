@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="p-1 fw-bold">Loket : </div>
                            @foreach ($list_antrian_loket as $antrian_loket)
                                @php
                                    if ($antrian_loket->id == session('antrian_loket_id')) {
                                        $warna = 'btn-danger blink';
                                    } else {
                                        $warna = 'btn-primary';
                                    }
                                @endphp
                                <div class="p-1">
                                    <button class="btn {{ $warna }} btn-sm loket" value="{{ route('antrian_urutan.pemanggilan_loket', ['antrian_id' => $antrian->id, 'id' => $antrian_loket->id]) }}">{{ $antrian_loket->nama }}</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">List Antrian {{ $antrian->nama }}</h1>
                    </div>
                    <div class="card-body" id="list_pasien">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(".loket").click(function() {
            window.location.href = $(this).val();
        });

        function refresh() {
            $.get("{{ route('antrian_urutan.pemanggilan_refresh', ['antrian_id' => $antrian->id]) }}", function(data, status) {
                $("#list_pasien").html(data);
                $(".print_nih").click(function() {
                    var antrian_urutan_id = $(this).val();
                    $.get("cetak/" + antrian_urutan_id, function(data, status) {
                        var cetakan = window.open('', '', 'width=400,height=220');
                        if (data.nama_pasien === null) {
                            cetakan.document.write(
                                "<center>" +
                                "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_antrian_detail + "</span>" +
                                "<br>" +
                                "<span style='font-size: 80px; line-height: 60px;'>" + data.urutan + data.kode + "</span>" +
                                "<br>" +
                                "<span style='font-size: 10px'>" + data.check_in + "</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_antrian + "</span><br>" +
                                "</center>"
                            );
                        } else {
                            cetakan.document.write(
                                "<center>" +
                                "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_antrian_detail + "</span>" +
                                "<br>" +
                                "<span style='font-size: 80px; line-height: 60px;'>" + data.urutan + data.kode + "</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_pasien + "</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_pegawai + "</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_bagian + "</span>" +
                                "<br>" +
                                "<span style='font-size: 10px'>" + data.check_in + "</span>" +
                                "<br>" +
                                "<span style='font-size: 20px'>" + data.nama_antrian + "</span><br>" +
                                "<p style='font-size: 18px'>Jika antrian sudah <br> terlewat <strong>5 nomor</strong> <br> silahkan mengambil obat <br> <strong>pada hari berikutnya <br> jam 07:00 - 09:00</strong></p>" +
                                "</center>"
                            );
                        }
                        cetakan.document.close();
                        cetakan.print();
                        cetakan.close();
                    });

                });
            });
        }
        $(document).ready(function() {
            refresh();
            setInterval(refresh, 20000);
        });
    </script>
@endpush
