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

        html,
        body {
            padding: 10px;
            margin: 0px;
            height: 100%;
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
    @php
        $hasVideo = ($list_video_edukasi ?? collect())->isNotEmpty();
    @endphp
    <div class="row h-100">
        <div class="{{ $hasVideo ? 'col-8' : 'col-12' }} h-100">
            <div class="row h-100">
                <div class="col-12 text-center fw-bold" style="height: 15%">
                    <div class="card border-success">
                        <div class="card-body bg-header" style="font-size: 65px">
                            ANTRIAN {{ Str::upper($antrian->nama) }}
                        </div>
                    </div>
                </div>
                <div class="col-12 text-center" id="list_panggil" style="height: 75%">
                    <div class="row h-100">
                        @if (count($list_antrian_loket) == 1)
                            @foreach ($list_antrian_loket as $antrian_loket)
                                <div class="col h-100">
                                    <div class="card border-success h-100">
                                        <div class="card-body bg-content d-flex align-items-center justify-content-center flex-column">
                                            @if ($antrian->detail == 1)
                                                <div class="display-3 fw-bold py-0 text-dark" id="pasien{{ $antrian_loket->id }}">-</div>
                                                <div class="fw-bold py-2 text-dark" id="urutan{{ $antrian_loket->id }}" style="font-size: 200px">-</div>
                                                <div class="display-3 fw-bold py-0 text-dark" id="dokter{{ $antrian_loket->id }}">-</div>
                                                <div class="display-3 fw-bold py-0 text-dark" id="klinik{{ $antrian_loket->id }}">-</div>
                                            @else
                                                <div class="fw-bold py-2 text-dark" id="urutan{{ $antrian_loket->id }}" style="font-size: 300px">-</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            @foreach ($list_antrian_loket as $antrian_loket)
                                <div class="col h-100">
                                    <div class="card border-success h-100">
                                        <div class="card-header bg-header display-5 fw-bold">
                                            @if ($antrian->id != 3)
                                                LOKET
                                            @endif
                                            {{ $antrian_loket->nama }}
                                        </div>
                                        <div class="card-body bg-content d-flex align-items-center justify-content-center flex-column">
                                            @if ($antrian->detail == 1)
                                                <div class="display-3 fw-bold py-0 text-dark" id="pasien{{ $antrian_loket->id }}">-</div>
                                                <div class="fw-bold py-2 text-dark" id="urutan{{ $antrian_loket->id }}" style="font-size: 200px">-</div>
                                                <div class="display-3 fw-bold py-0 text-dark" id="dokter{{ $antrian_loket->id }}">-</div>
                                                <div class="display-3 fw-bold py-0 text-dark" id="klinik{{ $antrian_loket->id }}">-</div>
                                            @else
                                                <div class="fw-bold py-2 text-dark" id="urutan{{ $antrian_loket->id }}" style="font-size: 300px">-</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="col-12 mt-3" style="height: 10%">
                    <div class="row">
                        <div class="col-8 pt-2">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    {{-- <img src="{{ asset('images/background/baaaaa.jpeg') }}" width="400vw"> --}}
                                    @if ($antrian->id == 4)
                                        <h2 class="text-danger" id="antrian_farmasi">ANTRIAN FARMASI SAAT INI ADALAH 0</h2>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-4 pt-2">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    <strong>{{ $tanggal }}</strong>
                                    &nbsp;
                                    <strong id='hour'>00</strong>
                                    <span class="colon">:</span>
                                    <strong id='minute'>00</strong>
                                    <span class="colon">:</span>
                                    <strong id='second'>00</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($hasVideo)
            <div class="col-4 h-100">
                @include('partials.video_edukasi')
            </div>
        @endif
    </div>
    <audio id="audio_nomor_urut" src="{{ asset('audio/nomor_urut.mp3') }}"></audio>
    <audio id="audio_mengambil_obat" src="{{ asset('audio/mengambil_obat.mp3') }}"></audio>
    <audio id="audio_pengambilan_darah" src="{{ asset('audio/pengambilan_darah.mp3') }}"></audio>
    <audio id="audio_perjanjian" src="{{ asset('audio/perjanjian.mp3') }}"></audio>
    <audio id="audio_ke_loket" src="{{ asset('audio/ke_loket.mp3') }}"></audio>
    <audio id="audio_A" src="{{ asset('audio/a.mp3') }}"></audio>
    <audio id="audio_B" src="{{ asset('audio/b.mp3') }}"></audio>
    <audio id="audio_C" src="{{ asset('audio/c.mp3') }}"></audio>
    <audio id="audio_D" src="{{ asset('audio/d.mp3') }}"></audio>
    <audio id="audio_E" src="{{ asset('audio/e.mp3') }}"></audio>
    <audio id="audio_F" src="{{ asset('audio/f.mp3') }}"></audio>
    <audio id="audio_G" src="{{ asset('audio/g.mp3') }}"></audio>
    <audio id="audio_1" src="{{ asset('audio/1.mp3') }}"></audio>
    <audio id="audio_2" src="{{ asset('audio/2.mp3') }}"></audio>
    <audio id="audio_3" src="{{ asset('audio/3.mp3') }}"></audio>
    <audio id="audio_4" src="{{ asset('audio/4.mp3') }}"></audio>
    <audio id="audio_5" src="{{ asset('audio/5.mp3') }}"></audio>
    <audio id="audio_6" src="{{ asset('audio/6.mp3') }}"></audio>
    <audio id="audio_7" src="{{ asset('audio/7.mp3') }}"></audio>
    <audio id="audio_8" src="{{ asset('audio/8.mp3') }}"></audio>
    <audio id="audio_9" src="{{ asset('audio/9.mp3') }}"></audio>
    <audio id="audio_10" src="{{ asset('audio/10.mp3') }}"></audio>
    <audio id="audio_11" src="{{ asset('audio/11.mp3') }}"></audio>
    <audio id="audio_12" src="{{ asset('audio/12.mp3') }}"></audio>
    <audio id="audio_13" src="{{ asset('audio/13.mp3') }}"></audio>
    <audio id="audio_14" src="{{ asset('audio/14.mp3') }}"></audio>
    <audio id="audio_15" src="{{ asset('audio/15.mp3') }}"></audio>
    <audio id="audio_16" src="{{ asset('audio/16.mp3') }}"></audio>
    <audio id="audio_17" src="{{ asset('audio/17.mp3') }}"></audio>
    <audio id="audio_18" src="{{ asset('audio/18.mp3') }}"></audio>
    <audio id="audio_19" src="{{ asset('audio/19.mp3') }}"></audio>
    <audio id="audio_puluh" src="{{ asset('audio/puluh.mp3') }}"></audio>
    <audio id="audio_100" src="{{ asset('audio/100.mp3') }}"></audio>
    <audio id="audio_ratus" src="{{ asset('audio/ratus.mp3') }}"></audio>
@endsection
@push('script')
    <script>
        const hour = document.getElementById('hour');
        const minute = document.getElementById('minute');
        const second = document.getElementById('second');
        $(document).ready(function() {
            setInterval(showCurrentTime, 1000);
            setInterval(function() {
                check();
            }, 6000);
            if ('{{ $antrian->id }}' == 4) {
                setInterval(function() {
                    checkAntrianFarmasi();
                }, 6000);
            }
        });

        function padZero(i) {
            if (i < 10) {
                i = "0" + i
            }
            return i;
        }

        function showCurrentTime() {
            let date = new Date();
            let hr = padZero(date.getHours());
            let min = padZero(date.getMinutes());
            let sec = padZero(date.getSeconds());
            hour.innerText = hr;
            minute.innerText = min;
            second.innerText = sec;
        }

        function checkAntrianFarmasi() {
            $.get("{{ route('antrian_urutan.antrian_terakhir', ['antrian_id' => 1]) }}", function(data) {
                // console.log(data.urutan);
                document.getElementById('antrian_farmasi').innerHTML = "ANTRIAN FARMASI SAAT INI ADALAH " + data.urutan;
            });
        }

        function check() {
            $.get("{{ route('antrian_urutan.tampilan_check', ['antrian_id' => $antrian->id]) }}", function(data) {
                if (data.panggil == 1) {
                    $("#pasien" + data.antrian_loket_id).text(data.nama_pasien);
                    if (data.kode == 0) {
                        $("#urutan" + data.antrian_loket_id).text(data.urutan);
                    } else {
                        $("#urutan" + data.antrian_loket_id).text(data.urutan + data.kode);
                    }
                    $("#dokter" + data.antrian_loket_id).text(data.nama_pegawai);
                    $("#klinik" + data.antrian_loket_id).text(data.nama_bagian);
                    panggil_nomor(data.id, data.urutan, data.kode, data.loket);
                }
            });
        }

        function update(id) {
            $.post("{{ route('antrian_urutan.tampilan_update') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            });
        }

        function play(id) {
            const playPromise = document.getElementById(id).play();
            if (playPromise !== null) {
                playPromise.catch(() => {
                    document.getElementById(id).pause();
                    document.getElementById(id).currentTime = 0;
                    document.getElementById(id).play();
                })
            }
        }

        function panggil_nomor(id, nomor, kode, loket) {
            var total_waktu = 0;
            var antrian = '{{ Str::lower($antrian->nama) }}';
            if (nomor < 1000 && nomor > 0) {
                if (window.VideoEdukasi) window.VideoEdukasi.duck();
                setTimeout(function() {
                    play('audio_nomor_urut');
                }, total_waktu);
                total_waktu = total_waktu + 1100;
                if (nomor.toString().length == 3) {
                    if (nomor.toString().substr(0, 1) == 1) {
                        setTimeout(function() {
                            play('audio_100');
                        }, total_waktu);
                        total_waktu = total_waktu + 1000;
                    } else {
                        let angka_depan = nomor.toString().substr(0, 1);
                        setTimeout(function() {
                            play('audio_' + angka_depan);
                        }, total_waktu);
                        total_waktu = total_waktu + 800;
                        setTimeout(function() {
                            play('audio_ratus');
                        }, total_waktu);
                        total_waktu = total_waktu + 800;
                    }
                    if (nomor % 100 != 0) {
                        nomor = parseInt(nomor.toString().substr(1, 2));
                    }
                }
                if (nomor.toString().length == 2 && nomor >= 20) {
                    let angka_depan = nomor.toString().substr(0, 1);
                    setTimeout(function() {
                        play('audio_' + angka_depan);
                    }, total_waktu);
                    total_waktu = total_waktu + 800;
                    setTimeout(function() {
                        play('audio_puluh');
                    }, total_waktu);
                    total_waktu = total_waktu + 800;
                    if (nomor % 10 != 0) {
                        nomor = nomor.toString().substr(1, 1);
                    }
                }
                if (nomor <= 19) {
                    setTimeout(function() {
                        play('audio_' + nomor);
                    }, total_waktu);
                    total_waktu = total_waktu + 1000;
                }
                if (kode != 0) {
                    setTimeout(function() {
                        play('audio_' + kode);
                    }, total_waktu);
                    total_waktu = total_waktu + 1000;
                }
                switch (antrian) {
                    case 'farmasi':
                        setTimeout(function() {
                            play('audio_mengambil_obat');
                        }, total_waktu);
                        total_waktu = total_waktu + 1300;
                        break;
                    case 'laboratorium':
                        if (loket == 'PERJANJIAN') {
                            setTimeout(function() {
                                play('audio_perjanjian');
                            }, total_waktu);
                            total_waktu = total_waktu + 1300;
                            break;
                        } else {
                            setTimeout(function() {
                                play('audio_pengambilan_darah');
                            }, total_waktu);
                            total_waktu = total_waktu + 1300;
                            break;
                        }
                    default:
                        setTimeout(function() {
                            play('audio_ke_loket');
                        }, total_waktu);
                        total_waktu = total_waktu + 1300;
                        setTimeout(function() {
                            play('audio_' + loket);
                        }, total_waktu);
                        total_waktu = total_waktu + 500;
                }
                setTimeout(update(id), total_waktu);
                if (window.VideoEdukasi) setTimeout(window.VideoEdukasi.unduck, total_waktu + 800);
            }
        }
    </script>
@endpush
