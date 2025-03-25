@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-2">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-between">
                        <button class="btn btn-secondary btn-sm kembali">Kembali</button>
                        <h1 class="fw-bold">Konfigurasi Antrian {{ $antrian }}</h1>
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
                                            <th>Nama</th>
                                            <th>Kode</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($list_antrian_detail as $antrian_detail)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $antrian_detail->nama }}</td>
                                                    <td>{{ $antrian_detail->kode }}</td>
                                                    <td>
                                                        <button class="btn btn-warning btn-sm edit" value="{{ $antrian_detail->id }}">Edit</button>
                                                        <button class="btn btn-danger btn-sm hapus" value="{{ $antrian_detail->id }}">Hapus</button>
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
            window.location.href = "{{ route('konfigurasi.index') }}";
        });
        $(".tambah").click(function() {
            $.post("{{ route('konfigurasi.form_detail') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'create',
                    antrian_id: "{{ $antrian_id }}"
                },
                function(data) {
                    $("#form").html(data);
                });
        });
        $(".edit").click(function() {
            $.post("{{ route('konfigurasi.form_detail') }}", {
                    _token: "{{ csrf_token() }}",
                    action: 'edit',
                    id: $(this).val(),
                    antrian_id: "{{ $antrian_id }}"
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
                    var id = document.createElement("input");
                    var back = document.createElement("input");
                    form.method = "post";
                    form.action = "{{ route('konfigurasi.destroy_detail') }}";
                    csrf.type = "hidden";
                    csrf.name = "_token";
                    csrf.value = "{{ csrf_token() }}";
                    id.type = "hidden";
                    id.name = "id";
                    id.value = $(this).val();
                    back.type = "hidden";
                    back.name = "antrian_id";
                    back.value = "{{ $antrian_id }}";
                    form.appendChild(csrf);
                    form.appendChild(id);
                    form.appendChild(back);
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        });
    </script>
@endpush
