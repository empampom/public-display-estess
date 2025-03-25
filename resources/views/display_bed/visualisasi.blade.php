@extends('layouts/app')

@push('style')
    <link href="{{ asset('custom/bed.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" rel="stylesheet">

    <style>
        body::-webkit-scrollbar {
            display: none;
        }

        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endpush

@section('content')
    <div class="row d-flex justify-content-center">
        <div class="col-6 mt-3">
            <select class="form-select" id="pilihan_bagian" name="bagian_id">
                <option value="">Pilih Ruangan</option>
                @foreach ($list_bagian as $bagian)
                    <option value="{{ $bagian->bagian_id }}">{{ $bagian->nama_bagian }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-3" id="visual-bed"></div>
@endsection

@push('script')
    <script>
        $("#pilihan_bagian").change(function() {
            $.get("{{ route('display_bed.visualisasi_get_room') }}", {
                    _token: "{{ csrf_token() }}",
                    bagian_id: $(this).val()
                },
                function(data, status) {
                    $("#visual-bed").html(data);
                });
        });
    </script>
@endpush
