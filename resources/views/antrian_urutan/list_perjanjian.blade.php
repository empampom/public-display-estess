@extends('layouts/app')
@push('style')
    <link href="{{ asset('vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
@endpush

<div class="row">
    <div class="col">
        <h1 class="text-center">List Perjanjian</h1>
        <div class="table-responsive">
            <table class="table table-striped" id="datatable1" style="width:100%">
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
                                    @foreach ($item['kunjungan_selanjutnya'] as $item2)
                                        <tr>
                                            <td>{{ $item2->id }}</td>
                                            <td>{{ $item2->tanggal_masuk }}</td>
                                            <td>{{ $item2->nama_bagian }}</td>
                                            <td>
                                                <form action="{{ route('antrian_urutan.perjanjian_print') }}" method="GET">
                                                    <input name="nama_pasien" type="hidden" value="{{ $item['nama_pasien'] }}">
                                                    <input name="registrasi_id" type="hidden" value="{{ $item['registrasi_id'] }}">
                                                    <input name="no_mr" type="hidden" value="{{ $item['no_mr'] }}">
                                                    <input name="nama_bagian" type="hidden" value="{{ $item['nama_bagian'] }}">
                                                    <input name="jenis_periksa_lab" type="hidden" value="{{ $item['jenis_periksa_lab'] }}">
                                                    <input name="tgl_order" type="hidden" value="{{ date('d-m-Y', strtotime($item['input_time'])) }}">
                                                    <input name="tgl_kontrol" type="hidden" value="{{ date('d-m-Y', strtotime($item2->tanggal_masuk)) }}">
                                                    @php
                                                        if ($item['nama_bagian'] == $item2->nama_bagian) {
                                                            $status_disabled = '';
                                                        } else {
                                                            $status_disabled = 'disabled';
                                                        }
                                                    @endphp
                                                    <input {{ $status_disabled }} class="form-control" max="{{ $item2->tanggal_masuk }}" min="{{ \Carbon\Carbon::parse($item2->tanggal_masuk)->subDays(3)->format('Y-m-d') }}" name="tanggalnya" required type="date">
                                                    {{-- <a href="" class="badge rounded-pill text-bg-success fw-bold w-100">Perjanjian</a></td> --}}
                                                    <button class="badge rounded-pill text-bg-success fw-bold w-100" type="submit">Perjanjian</button>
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
