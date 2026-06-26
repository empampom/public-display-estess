@extends('layouts/app')

@push('style')
        <!-- Modal Bootstrap untuk Login -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
                .modal-backdrop.show { opacity: 0.8; }
        </style>
@endpush

@section('modal')
<!-- Modal Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loginModalLabel">Login Konfigurasi</h5>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="passwordKonfigurasi" class="form-label">Password</label>
                    <input type="password" class="form-control" id="passwordKonfigurasi" autocomplete="off">
                    <div class="invalid-feedback" id="loginError">Password salah. Silakan coba lagi.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btnLoginKonfigurasi">Login</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-2">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <button class="btn btn-secondary btn-sm kembali">Kembali</button>
                        </div>
                        <h1 class="fw-bold mb-0">Konfigurasi Antrian</h1>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-primary btn-sm tambah">Tambah</button>
                            <form method="POST" action="{{ route('logout.konfigurasi') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Logout dari konfigurasi?')">
                                    Logout
                                </button>
                            </form>
                        </div>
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
                                                                <li>{{ $dokter[$item] ?? null }}</li>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Modal login muncul saat halaman dibuka
        $(document).ready(function() {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
                backdrop: 'static',
                keyboard: false
            });
            loginModal.show();

            let attempt = 0;
            const maxAttempt = 3;
            const passwordBenar = "@lay_konfigurasi";

            function resetInput() {
                $('#passwordKonfigurasi').val("").removeClass('is-invalid');
                $('#loginError').hide();
            }

            $('#btnLoginKonfigurasi').click(function() {
                const input = $('#passwordKonfigurasi').val();
                if (input === passwordBenar) {
                    loginModal.hide();
                    resetInput();
                } else {
                    attempt++;
                    $('#passwordKonfigurasi').addClass('is-invalid');
                    $('#loginError').show();
                    if (attempt >= maxAttempt) {
                        alert('Password anda salah silahkan menghubungi IT');
                        window.location.href = "{{ url('/') }}";
                    }
                }
            });

            $('#passwordKonfigurasi').on('input', function() {
                $(this).removeClass('is-invalid');
                $('#loginError').hide();
            });
        });

        // ...existing code...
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
