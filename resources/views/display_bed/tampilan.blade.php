@extends('layouts/app')

@push('style')
    <style>
        body {
            background-image: url({{ asset('images/background/bg_poliklinik.jpg') }});
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: 100% 100%;
        }

        body::-webkit-scrollbar {
            display: none;
        }

        body {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .bg-header {
            background-color: #cfefb2;
        }

        .bg-content {
            background-color: #e6e9e3;
        }

        .bg-red {
            background-color: #f5abc0 !important;
        }

        .bg-green {
            background-color: #acf1c1 !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid" id="list_bed"></div>
@endsection

@push('script')
    <script>
        function refresh() {
            $.get("{{ route('display_bed.tampilan_refresh') }}", function(data, status) {
                $("#list_bed").html(data);
            });
        }

        $(document).ready(function() {
            refresh();
            setInterval(refresh, 30000);
        });
    </script>
@endpush
