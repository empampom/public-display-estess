@extends('layouts/app')
@push('style')
    <link href="{{ asset('vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
@endpush

<div class="row">
    <div class="col">
        <h1 class="text-center">List Perjanjian Radiologi</h1>
        <div class="table-responsive">
            <table class="table table-striped" id="datatable1"  style="width:100%">
                <thead> 
                    <tr>
                        <th>Nama Pasien</th>
                        <th>No RM</th>
                        <th>Tgl Lahir</th>
                        <th>Asal Pasien Poli</th>
                        <th>Bagian Tindakan</th>
                        <th>Jenis Pemeriksaan</th>
                        <th>Tanggal Order</th>
                        <th>Whatsapp</th>
                        <th>Kontrol Selanjutnya</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                    @php
                        $nomornya = strval(Str::substr($item['no_hp'], 0, 1) == 0 ? Str::replaceFirst('0', '62', $item['no_hp']) : $item['no_hp']);
                        $link = "https://api.whatsapp.com/send/?phone=".$nomornya."&text=Salam%20Sehat%20%0ASalam%20Sejahtera%20kepada%20Bapak%20%2F%20Ibu%20%2F%20Keluarga%20dari%20".$item['nama_pasien']."%20%20Bagaimana%20Kabar%20nya%20hari%20ini%3F%20Semoga%20senantiasa%20sehat%20dan%20bersemangat%20selalu.%0A%20%0Akami%20dari%20Radiologi%20RSU%20Pekerja%20menginformasikan%2C%20bahwa%20pelaksanaan%20".$item['jenis_periksa_rad']."%20pada%20%3A%0A*Hari%20.....%2C%20Tgl%20 ...%202024%20Jam%3A%20...%20WIB*%20sudah%20menunggu%20di%20RS.%0A%0APersiapan%20yang%20harus%20dilakukan%20yaitu%20%3A%0A1.%E2%81%A0%20%E2%81%A0Tidak%20perlu%20puasa%20makan%2Fminum%0A2.%E2%81%A0%20%E2%81%A0Tahan%20BAK%20(kencing)%20dari%20jam%20 .... %20%2C%20apabila%20tidak%20sanggup%20menahan%2C%20boleh%20BAK%20kemudian%20minum%20air%20putih%20lagi%20yang%20banyak.%0A3.%E2%81%A0%20%E2%81%A0Langsung%20datang%20ke%20bagian%20radiologi%2C%20tanpa%20mendaftar%20lagi.%0A%20%0ANote%3A%0AMohon%20maaf%20apabila%20ada%20keterlambatan%20waktu%20yang%20tidak%20bisa%20kami%20prediksi.%0AHasil%20usg%20diambil%20keesokan%20hari%2Fsaat%20kontrol%20ke%20poli%0ASekian%20terimakasih.%20%F0%9F%99%8F";
                    @endphp
                    <tr>
                        <th>{{ $item['nama_pasien'] }}</th>
                        <td>{{ $item['no_mr'] }}</td>
                        <td>{{ $item['tgl_lahir'] }}</td>
                        <td>{{ $item['nama_bagian'] }}</td>
                        <td>{{ $item['bagian_tindakan'] }}</td>
                        <td>{!! $item['jenis_periksa_rad'] !!}</td>
                        <td><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="btn btn-success">{{ $item['no_hp'] }}</a></td>
                        <td>{{ date('d-m-Y', strtotime($item['input_time'])) }}</td>
                        <td>
                            <table class="table table-striped">
                                @foreach($item['kunjungan_selanjutnya'] as $item2)
                                <tr>
                                    <td>{{ $item2->tgl_masuk }}</td>
                                    <td>{{ $item2->nama_bagian }}</td>
                                    <td>
                                        <form action="{{ route('antrian_urutan.perjanjian_print_radiologi') }}" method="GET">
                                            <input type="hidden" value="{{ $item['nama_pasien'] }}" name="nama_pasien">
                                            <input type="hidden" value="{{ $item['no_mr'] }}" name="no_mr">
                                            <input type="hidden" value="{{ $item['nama_bagian'] }}" name="nama_bagian">
                                            <input type="hidden" value="{{ $item['jenis_periksa_rad'] }}" name="jenis_periksa_rad">
                                            <input type="hidden" value="{{ date('d-m-Y', strtotime($item['input_time'])) }}" name="tgl_order">
                                            <input type="hidden" value="{{ date('d-m-Y', strtotime($item2->tgl_masuk)) }}" name="tgl_kontrol">
                                            <input type="date" class="form-control" name="tanggalnya" required>
                                            {{-- <a href="" class="badge rounded-pill text-bg-success fw-bold w-100">Perjanjian</a></td> --}}
                                            <button type="submit" class="badge rounded-pill text-bg-success fw-bold w-100">Perjanjian</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@push('script')

<script src="{{ asset('vendor/DataTables/datatables.min.js') }}"></script>
    <script>
        console.log('ok');
        $(document).ready(function() {
            // $('#datatable1').DataTable();
            new DataTable('#datatable1', {
                lengthChange: false
            });
        });
    </script>
@endpush