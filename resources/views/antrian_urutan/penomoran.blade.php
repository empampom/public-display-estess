@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header display-4 fw-bold"">
                        <div class="row">
                            <div class="col-md-4">
                                <span>Antrian {{ $antrian->nama }}</span>
                            </div>
                            <div class="col-md-8 text-end">
                                <span>{{ $tanggal }}</span>
                                <br>
                                <span id='hour'>00</span>
                                <span class="colon">:</span>
                                <span id='minute'>00</span>
                                <span class="colon">:</span>
                                <span id='second'>00</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach ($list_antrian_detail as $antrian_detail)
                                @php
                                    $urutan = 1;
                                    $kode = $antrian_detail->kode;
                                    foreach ($list_antrian_urutan as $antrian_urutan) {
                                        if ($antrian_detail->id == $antrian_urutan->antrian_detail_id) {
                                            $urutan = $antrian_urutan->max_urutan + 1;
                                        }
                                    }
                                    if ($kode == 0) {
                                        $urutannya = $urutan;
                                    } else {
                                        $urutannya = $urutan . $kode;
                                    }
                                    $arr_detail[] = $antrian_detail->nama;
                                @endphp
                                @if ($antrian->detail == 1)
                                    <div class="col-md-6 mb-3">
                                        <form class="needs-validation" action="{{ route('antrian_urutan.penomoran_add_detail') }}" method="post" novalidate>
                                            @csrf
                                            <input name="antrian_id" type="hidden" value="{{ $antrian->id }}">
                                            <input name="antrian_detail_id" type="hidden" value="{{ $antrian_detail->id }}">
                                            <div class="card">
                                                <div class="card-header bg-primary text-white display-6 fw-bold">{{ $antrian_detail->nama == 'All' ? ' ' : $antrian_detail->nama }}</div>
                                                <div class="card-body text-center">
                                                    <div class="display-1 fw-bold py-5 text-dark">{{ $urutannya }}</div>
                                                    <div class="row">
                                                        <div class="col-10">
                                                            <input class="form-control pasien" id="{{ $antrian_detail->kode }}" name="pasien" list="datalist{{ $antrian_detail->kode }}" placeholder="No. MR">
                                                            <datalist id="datalist{{ $antrian_detail->kode }}">
                                                            </datalist>
                                                        </div>
                                                        <div class="col-2">
                                                            <button class="btn btn-primary" type="submit">Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="col-md-6 mb-3">
                                        <a class="text-decoration-none" href="{{ route('antrian_urutan.penomoran_add', ['antrian_id' => $antrian->id, 'antrian_detail_id' => $antrian_detail->id]) }}">
                                            <div class="card">
                                                <div class="card-header bg-primary text-white display-6 fw-bold">{{ $antrian_detail->nama == 'All' ? ' ' : $antrian_detail->nama }}</div>
                                                <div class="card-body text-center">
                                                    <div class="display-1 fw-bold py-5 text-dark">{{ $urutannya }}</div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-header bg-danger text-white display-6 fw-bold">Cetak Ulang</div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <input class="form-control" id="nomor_antrian" type="text">
                                            </div>
                                            @if ($antrian_detail->nama != 'All')
                                                <div class="col">
                                                    <select class="form-select" id="nama_antrian">
                                                        @foreach ($arr_detail as $detail)
                                                            <option value="{{ $detail }}">{{ $detail }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif
                                            <div class="col">
                                                <button class="btn btn-primary" id="reprint">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('custom/form.js') }}"></script>
    <script>
        $(".pasien").keyup(function() {
            var kode = $(this).attr("id");
            $.post("{{ route('cari_pasien') }}", {
                    _token: "{{ csrf_token() }}",
                    param: $(this).val()
                },
                function(data) {
                    $("#datalist" + kode).html(data);
                });
        });

        $(document).ready(function() {
            const hour = document.getElementById('hour');
            const minute = document.getElementById('minute');
            const second = document.getElementById('second');
            const tanggal = "{{ date('d F Y') }}";

            function padZero(i) {
                if (i < 10) {
                    i = "0" + i
                }
                return i;
            }

            function showCurrentTime() {
                let date = new Date();
                let hr = padZero(date.getHours());
                let min = padZero(date.getMinutes());
                let sec = padZero(date.getSeconds());
                hour.innerText = hr;
                minute.innerText = min;
                second.innerText = sec;
            }
            setInterval(showCurrentTime, 1000)
        });

        $("#reprint").click(function() {
            var nomor_antrian = $("#nomor_antrian").val();
            var nama_antrian = $("#nama_antrian").val();
            var cetakan = window.open('', '', 'width=400,height=220');
            if (nama_antrian === "undefined") {
                cetakan.document.write(
                    "<center>" +
                    "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                    "<br>" +
                    "<span style='font-size: 80px; line-height: 60px;'>" + nomor_antrian + "</span>" +
                    "<br>" +
                    "<span style='font-size: 10px'>{{ date_format(now(), 'd/m/Y H:i') }}</span>" +
                    "<br>" +
                    "<span style='font-size: 20px'>{{ $antrian->nama }}</span><br>" +
                    "</center>"
                );
            } else {
                cetakan.document.write(
                    "<center>" +
                    "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                    "<br>" +
                    "<span style='font-size: 20px'>" + nama_antrian + "</span>" +
                    "<br>" +
                    "<span style='font-size: 80px; line-height: 60px;'>" + nomor_antrian + "</span>" +
                    "<br>" +
                    "<span style='font-size: 10px'>{{ date_format(now(), 'd/m/Y H:i') }}</span>" +
                    "<br>" +
                    "<span style='font-size: 20px'>{{ $antrian->nama }}</span><br>" +
                    "</center>"
                );
            }
            cetakan.document.close();
            cetakan.print();
            cetakan.close();
        });
    </script>

    @if (session('status'))
        @if ($antrian_id == 2)
            <script>
                var cetakan = window.open('', '', 'width=400,height=220');
                cetakan.document.write(
                    "<center>" +
                    "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                    "<br>" +
                    "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian_detail == 'All' ? '' : session('status')[2]->nama_antrian_detail }}</span>" +
                    "<br>" +
                    "<span style='font-size: 80px; line-height: 60px;'>{{ session('status')[2]->urutan }}{{ session('status')[2]->kode == 0 ? '' : session('status')[2]->kode }}</span>" +
                    "<br>" +
                    "<span style='font-size: 10px'>{{ date_format(now(), 'd/m/Y H:i') }}</span>" +
                    "<br>" +
                    "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian }}</span><br>" +
                    "<p style='font-size: 15px'>Mohon mengambil nomor <br> antrian baru jika nomor <br> antrian telah <strong>terlewat 5 nomor</strong></p>" +
                    "</center>"
                );
                cetakan.document.close();
                cetakan.print();
                cetakan.close();
            </script>
        @else
            @isset(session('status')[2]->nama_pasien)
                <script>
                    var cetakan = window.open('', '', 'width=400,height=220');
                    cetakan.document.write(
                        "<center>" +
                        "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian_detail == 'All' ? '' : session('status')[2]->nama_antrian_detail }}</span>" +
                        "<br>" +
                        "<span style='font-size: 80px; line-height: 60px;'>{{ session('status')[2]->urutan }}{{ session('status')[2]->kode == 0 ? '' : session('status')[2]->kode }}</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_pasien }}</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_pegawai }}</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_bagian }}</span>" +
                        "<br>" +
                        "<span style='font-size: 10px'>{{ date_format(now(), 'd/m/Y H:i') }}</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian }}</span><br>" +
                        "<p style='font-size: 18px'>Jika antrian sudah <br> terlewat <strong>5 nomor</strong> <br> silahkan mengambil obat <br> <strong>pada hari berikutnya</strong></p>" +
                        "</center>"
                    );
                    cetakan.document.close();
                    cetakan.print();
                    cetakan.close();
                </script>
            @else
                <script>
                    var cetakan = window.open('', '', 'width=400,height=220');
                    cetakan.document.write(
                        "<center>" +
                        "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian_detail == 'All' ? '' : session('status')[2]->nama_antrian_detail }}</span>" +
                        "<br>" +
                        "<span style='font-size: 80px; line-height: 60px;'>{{ session('status')[2]->urutan }}{{ session('status')[2]->kode == 0 ? '' : session('status')[2]->kode }}</span>" +
                        "<br>" +
                        "<span style='font-size: 10px'>{{ date_format(now(), 'd/m/Y H:i') }}</span>" +
                        "<br>" +
                        "<span style='font-size: 20px'>{{ session('status')[2]->nama_antrian }}</span><br>" +
                        "</center>"
                    );
                    cetakan.document.close();
                    cetakan.print();
                    cetakan.close();
                </script>
            @endisset
        @endif
    @endif
@endpush
