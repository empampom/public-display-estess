@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-2">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-between">
                        <button class="btn btn-secondary btn-sm kembali">Kembali</button>
                        <h1 class="fw-bold">Konfigurasi Antrian</h1>
                        <button class="btn btn-primary btn-sm tambah">Tambah</button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div id="form"></div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <th>#</th>
                                            <th>Nama Antrian</th>
                                            <th>Detail Pasien</th>
                                            <th>Aktif</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($list_antrian as $antrian)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $antrian->nama }}</td>
                                                    <td>
                                                        @if ($antrian->detail == 1)
                                                            <svg class="bi bi-check text-success" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                                            </svg>
                                                        @else
                                                            <svg class="bi bi-x text-danger" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                                            </svg>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($antrian->flag_aktif == 1)
                                                            <svg class="bi bi-check text-success" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                                            </svg>
                                                        @else
                                                            <svg class="bi bi-x text-danger" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                                            </svg>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm detail" value="{{ route('konfigurasi.detail', ['antrian_id' => $antrian->id]) }}">Detail</button>
                                                        <button class="btn btn-success btn-sm loket" value="{{ route('konfigurasi.loket', ['antrian_id' => $antrian->id]) }}">Loket</button>
                                                        <button class="btn btn-warning btn-sm edit" value="{{ $antrian->id }}">Edit</button>
                                                        <button class="btn btn-danger btn-sm hapus" value="{{ $antrian->id }}">Hapus</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-between">
                        <button class="btn btn-secondary btn-sm kembali">Kembali</button>
                        <h1 class="fw-bold">Konfigruasi Antrian Dokter</h1>
                        <button class="btn btn-primary btn-sm tambah-antrian-dokter">Tambah</button>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div id="form"></div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <th>#</th>
                                            <th>Nama Antrian</th>
                                            <th>Detail Dokter</th>
                                            <th>Aktif</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($list_antrian_dokter as $antrian)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $antrian->nama }}</td>
                                                    <td>
                                                        @php
                                                            $list_dokter = explode('|', $antrian->detail);
                                                        @endphp
                                                        <ul>
                                                            @foreach ($list_dokter as $item)
                                                                <li>{{ $dokter[$item] }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </td>
                                                    <td>
                                                        @if ($antrian->flag_aktif == 1)
                                                            <svg class="bi bi-check text-success" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                                            </svg>
                                                        @else
                                                            <svg class="bi bi-x text-danger" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z" />
                                                            </svg>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-warning btn-sm editDokter" value="{{ $antrian->id }}">Edit</button>
                                                        <button class="btn btn-danger btn-sm hapusDokter" value="{{ $antrian->id }}">Hapus</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
    <script>
        $(".kembali").click(function() {
            window.location.href = "{{ route('home') }}";
        });
        $(".tambah").click(function() {
            $.post("{{ route('konfigurasi.form') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'create'
                },
                function(data) {
                    $("#form").html(data);
                });
        });
        $(".tambah-antrian-dokter").click(function() {
            $.post("{{ route('konfigurasi.formDokter') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'create'
                },
                function(data) {
                    $("#form").html(data);
                });
        });
        $(".detail").click(function() {
            window.location.href = $(this).val();
        });
        $(".loket").click(function() {
            window.location.href = $(this).val();
        });
        $(".edit").click(function() {
            $.post("{{ route('konfigurasi.form') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'edit',
                    id: $(this).val()
                },
                function(data) {
                    $("#form").html(data);
                });
        });
        $(".editDokter").click(function() {
            $.post("{{ route('konfigurasi.formDokter') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'edit',
                    id: $(this).val()
                },
                function(data) {
                    $("#form").html(data);
                });
        });
        $(".hapus").click(function() {
            Swal.fire({
                title: 'Yakin ingin menghapus data?',
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yakin',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    var form = document.createElement("form");
                    var csrf = document.createElement("input");
                    var input = document.createElement("input");
                    form.method = "post";
                    form.action = "{{ route('konfigurasi.destroy') }}";
                    csrf.type = "hidden";
                    csrf.name = "_token";
                    csrf.value = "{{ csrf_token() }}";
                    input.type = "hidden";
                    input.name = "id";
                    input.value = $(this).val();
                    form.appendChild(csrf);
                    form.appendChild(input);
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        });
    </script>
@endpush
