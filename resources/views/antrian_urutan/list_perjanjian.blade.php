@extends('layouts/app')
@push('style')
    <link href="{{ asset('vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
@endpush

<div class="row">
    <div class="col">
        <h1 class="text-center">List Perjanjian</h1>
        <div class="table-responsive">
            <table class="table table-striped" id="datatable1"  style="width:100%">
                <thead> 
                    <tr>
                        <th>Nama Pasien</th>
                        <th>No RM</th>
                        <th>Tgl Lahir</th>
                        <th>Asal Order</th>
                        <th>Jenis Pemeriksaan</th>
                        <th>Tanggal Order</th>
                        <th>Kontrol Selanjutnya</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <th>{{ $item['nama_pasien'] }}</th>
                        <td>{{ $item['no_mr'] }}</td>
                        <td>{{ $item['tgl_lahir'] }}</td>
                        <td>{{ $item['nama_bagian'] }}</td>
                        <td>{!! $item['jenis_periksa_lab'] !!}</td>
                        <td>{{ date('d-m-Y', strtotime($item['input_time'])) }}</td>
                        <td>
                            <table class="table table-striped">
                                @foreach($item['kunjungan_selanjutnya'] as $item2)
                                <tr>
                                    <td>{{ $item2->id }}</td>
                                    <td>{{ $item2->tanggal_masuk }}</td>
                                    <td>{{ $item2->nama_bagian }}</td>
                                    <td>
                                        <form action="{{ route('antrian_urutan.perjanjian_print') }}" method="GET">
                                            <input type="hidden" value="{{ $item['nama_pasien'] }}" name="nama_pasien">
                                            <input type="hidden" value="{{ $item['registrasi_id'] }}" name="registrasi_id">
                                            <input type="hidden" value="{{ $item['no_mr'] }}" name="no_mr">
                                            <input type="hidden" value="{{ $item['nama_bagian'] }}" name="nama_bagian">
                                            <input type="hidden" value="{{ $item['jenis_periksa_lab'] }}" name="jenis_periksa_lab">
                                            <input type="hidden" value="{{ date('d-m-Y', strtotime($item['input_time'])) }}" name="tgl_order">
                                            <input type="hidden" value="{{ date('d-m-Y', strtotime($item2->tanggal_masuk)) }}" name="tgl_kontrol">
                                            <input type="date" class="form-control" name="tanggalnya" min="{{ \Carbon\Carbon::parse($item2->tanggal_masuk)->subDays(3)->format('Y-m-d') }}" max="{{ $item2->tanggal_masuk }}" required>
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