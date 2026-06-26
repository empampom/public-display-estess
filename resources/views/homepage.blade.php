<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="empampom&mzfa">
    <title>{{ env('APP_NAME_PUBLIC_DISPLAY') }}</title>
    <link type="image/png" href="{{ asset(env('URL_LOGO') ?? 'images/logo/favicon.png') }}" rel="icon">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container my-3">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Antrian Poliklinik</h1>
                    </div>
                    <div class="card-body">
                        <div class="mx-auto">
                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                                @foreach ($list_antrian_dokter as $item)
                                    <a class="btn btn-primary btn-lg" href="{{ route('antrian_poliklinik.tampilan',$item->id) }}">Tampilan {{ $item->nama }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Bed Management</h1>
                    </div>
                    <div class="card-body">
                        <div class="mx-auto">
                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                                <a class="btn btn-primary btn-lg" href="{{ route('display_bed.tampilan') }}">Tampilan</a>
                                <a class="btn btn-secondary btn-lg" href="{{ route('display_bed.visualisasi') }}">Visualisasi</a>
                                <a class="btn btn-info btn-lg" href="{{ route('display_bed.visualisasi_display') }}">Display</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Antrian Radiologi</h1>
                    </div>
                    <div class="card-body">
                        <div class="mx-auto">
                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                                <a class="btn btn-primary btn-lg" href="{{ route('antrian_radiologi.tampilan') }}">Tampilan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @foreach ($list_antrian as $antrian)
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card border-primary">
                        <div class="card-header">
                            <h1 class="display-4 fw-bold">Antrian {{ $antrian->nama }}</h1>
                        </div>
                        <div class="card-body">
                            <div class="mx-auto">
                                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                                    <a class="btn btn-danger btn-lg" href="{{ route('antrian_urutan.penomoran', ['antrian_id' => $antrian->id]) }}">Penomoran</a>
                                    <a class="btn btn-success btn-lg" href="{{ route('antrian_urutan.pemanggilan', ['antrian_id' => $antrian->id]) }}">Pemanggilan</a>
                                    <a class="btn btn-primary btn-lg" href="{{ route('antrian_urutan.tampilan', ['antrian_id' => $antrian->id]) }}">Tampilan</a>
                                    <a class="btn btn-secondary btn-lg" href="{{ route('antrian_urutan.laporan_form', ['antrian_id' => $antrian->id]) }}">Laporan</a>
                                    @if ($antrian->id == 3)
                                        <a class="btn btn-warning btn-lg" href="{{ route('antrian_urutan.perjanjian', ['antrian_id' => $antrian->id]) }}">Perjanjian</a>
                                    @endif
                                    @if ($antrian->id == 4)
                                        <a class="btn btn-warning btn-lg" href="{{ route('antrian_urutan.perjanjian_radiologi', ['antrian_id' => $antrian->id]) }}">Perjanjian</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header">
                        <h1 class="display-4 fw-bold">Konfigurasi</h1>
                    </div>
                    <div class="card-body">
                        <div class="mx-auto">
                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                                <a class="btn btn-primary btn-lg" href="{{ route('konfigurasi.index') }}">Antrian</a>
                                <a class="btn btn-info btn-lg" href="{{ route('video_edukasi.index') }}">Video Edukasi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
