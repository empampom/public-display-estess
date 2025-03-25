@extends('layouts/app')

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
                            <label class="col-sm-2 col-form-label">Tanggal</label>
                            <div class="col-sm-3">
                                <input class="form-control" id="tgl_awal" type="date">
                            </div>
                            <div class="col-sm-3">
                                <input class="form-control" id="tgl_akhir" type="date">
                            </div>
                            <div class="col-sm-4">
                                <select name="bagian" id="bagian" class="form-control">
                                    <option value="ALL">ALL</option>
                                    @foreach ($bagian as $item)
                                        <option value="{{ $item->bagian_id }}">{{ $item->nama_bagian }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3" id="export">
                            <button class="btn btn-secondary" type="button" onclick="return data()">Filter</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">List Perjanjian Radiologi</h1>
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
            $.get("{{ route('antrian_urutan.perjanjian_radiologi_refresh') }}", function(data, status) {
                $("#list_pasien").html(data);
            });
        }
        function data() {
            let tgl_awal = $('#tgl_awal').val();
            let tgl_akhir = $('#tgl_akhir').val();
            let bagian = $('#bagian').val();
            $.get("{{ url('antrian_urutan/perjanjian_radiologi_refresh') }}"+"?tgl_awal="+tgl_awal+"&tgl_akhir="+tgl_akhir+"&bagian="+bagian, function(data, status) {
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
                "<span class='text-danger' style='font-size: 15px'>RUMAH SAKIT UMUM PEKERJA</span>" +
                "<br>" +
                "<span style='font-size: 20px'>PERJANJIAN RADIOLOGI</span><br><hr>" +
                "</center>" +
                "<table width='100%' border='0.2'>" +
                "<tr><td align='right'>Nama Pasien</td><td>:</td><td align='left'>{{ session('status')[2]['nama_pasien'] }}</td></tr>" +
                "<tr><td align='right'>No. MR</td><td>:</td><td align='left'>{{ session('status')[2]['no_mr'] }}</td></tr>" +
                "<tr><td align='right'>Asal Poli</td><td>:</td><td align='left'>{{ session('status')[2]['nama_bagian'] }}</td></tr>" +
                "<tr><td align='right'>Tgl Order</td><td>:</td><td align='left'>{{ session('status')[2]['tgl_order'] }}</td></tr>" +
                "<tr><td align='right'>Tgl Kontrol</td><td>:</td><td align='left'>{!! session('status')[2]['tgl_kontrol'] !!}</td></tr>" +
                "<tr><th colspan='3'><hr><h2>JADWAL TINDAKAN RADIOLOGI</h2><hr></th></tr>" +
                "<tr><td colspan='3'><h2>SYARAT PUASA 10 - 12 JAM</h2></td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'><strong>Puasa / Tidak Puasa</strong></td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'>Puasa mulai dari jam 21.00 MALAM <strong>(WAJIB MAKAN)</strong> </td></tr>" +
                "<tr><td align='left' colspan='3' style='font-size: 20px'><br>Ke Radiologi Jam 08.00 PAGI</td></tr>" +
                "<tr><td align='left' colspan='3'><h2>Dihari : {{ session('status')[2]['tanggalnya'] }}</h2></td></tr>" +
                "<tr><td align='left' colspan='3'><strong>Jenis Pemeriksaan : {{ session('status')[2]['jenis_periksa_rad'] }}</strong></td></tr>" +
                "</table>" +
                "<br>" +
                "<center>" +
                "<p style='font-size: 20px'>Harap dibawa ketika <br> <strong> ke ruangan radiologi dan <br> mengambil nomor antrian<br> WA : 0857 6557 5932</strong></p>" +
                "</center>" +
                "<br>"
            );
            cetakan.document.close();
            cetakan.print();
            cetakan.close();
        </script>
    @endif
@endpush
