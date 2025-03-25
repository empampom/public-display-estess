@extends('layouts/app')

@push('style')
    <link rel="stylesheet" href="{{ asset('custom/bed.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">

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
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($list_bagian as $data)
                @if ($loop->first)
                    <div class="carousel-item active">
                        <div class="d-block w-100" id="ruang-{{ $data->bagian_id }}"></div>
                    </div>
                @else
                    <div class="carousel-item">
                        <div class="d-block w-100" id="ruang-{{ $data->bagian_id }}"></div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endsection

@push('script')
    @foreach ($list_bagian as $data)
        <script>
            $(document).ready(function() {
                function getRoom() {
                    var url = "{{ route('display_bed.visualisasi_get_room', ['bagian_id' => 'param']) }}".replace('param', {{ $data->bagian_id }});

                    $.get(url, function(data, status) {
                            $("#ruang-{{ $data->bagian_id }}").html(data);
                        })
                        .fail(function(jqXHR, textStatus, errorThrown) {
                            setTimeout(getRoom, 5000);
                        })
                }
                getRoom();
            });
        </script>
    @endforeach
@endpush

@push('script')
    <script>
        $(document).ready(function() {
            const myCarouselElement = document.querySelector('#myCarousel')
            const carousel = new bootstrap.Carousel(myCarouselElement, {
                interval: 10000
            })

            $(document).ready(function() {
                setTimeout(() => {
                    window.location.reload(true);
                }, 100000);
            });
        });
    </script>
@endpush
