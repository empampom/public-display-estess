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
        <div class="{{ $hasVideo ? 'col-9' : 'col-12' }} h-100">
            <div class="row h-100">
                <div class="col-4 h-100 text-center">
                    <div class="row h-100" id="list_panggil">
                    </div>
                </div>
                <div class="col-8 h-100">
                    <div class="row h-100">
                        <div class="col-12 pb-2" id="list_pasien" style="height: 90%">
                        </div>
                        <div class="col-8 pt-2" style="height: 10%">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    <table class="table table-borderless pb-0 mb-0">
                                        <tr>
                                            <td class="bg-green"></td>
                                            <td>Masih Praktek</td>
                                            <td class="bg-red"></td>
                                            <td>Selesai Praktek</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 pt-2" style="height: 10%">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    <strong>{{ date('d F Y') }}</strong>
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
            <div class="col-3 h-100">
                @include('partials.video_edukasi')
            </div>
        @endif
    </div>
    <audio id="audio_nomor_urut" src="{{ asset('audio/nomor_urut.mp3') }}"></audio>
    <audio id="audio_memasuki_klinik" src="{{ asset('audio/memasuki_klinik.mp3') }}"></audio>
    <audio id="audio_pasien_selanjutnya" src="{{ asset('audio/pasien_selanjutnya.mp3') }}"></audio>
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
    <audio id="audio_bag_28" src="{{ asset('audio/bag_28.mp3') }}"></audio>
    <audio id="audio_bag_29" src="{{ asset('audio/bag_29.mp3') }}"></audio>
    <audio id="audio_bag_34" src="{{ asset('audio/bag_34.mp3') }}"></audio>
    <audio id="audio_bag_35" src="{{ asset('audio/bag_35.mp3') }}"></audio>
    <audio id="audio_bag_36" src="{{ asset('audio/bag_36.mp3') }}"></audio>
    <audio id="audio_bag_37" src="{{ asset('audio/bag_37.mp3') }}"></audio>
    <audio id="audio_bag_38" src="{{ asset('audio/bag_38.mp3') }}"></audio>
    <audio id="audio_bag_39" src="{{ asset('audio/bag_39.mp3') }}"></audio>
    <audio id="audio_bag_40" src="{{ asset('audio/bag_40.mp3') }}"></audio>
    <audio id="audio_bag_41" src="{{ asset('audio/bag_41.mp3') }}"></audio>
    <audio id="audio_bag_42" src="{{ asset('audio/bag_42.mp3') }}"></audio>
    <audio id="audio_bag_45" src="{{ asset('audio/bag_45.mp3') }}"></audio>
    <audio id="audio_bag_46" src="{{ asset('audio/bag_46.mp3') }}"></audio>
    <audio id="audio_bag_47" src="{{ asset('audio/bag_47.mp3') }}"></audio>
    <audio id="audio_bag_51" src="{{ asset('audio/bag_51.mp3') }}"></audio>
    <audio id="audio_bag_65" src="{{ asset('audio/bag_65.mp3') }}"></audio>
    <audio id="audio_bag_89" src="{{ asset('audio/bag_89.mp3') }}"></audio>
    <audio id="audio_peg_44" src="{{ asset('audio/peg_44.mp3') }}"></audio>
    <audio id="audio_peg_449" src="{{ asset('audio/peg_449.mp3') }}"></audio>
@endsection
@push('script')
    <script>
        const hour = document.getElementById('hour');
        const minute = document.getElementById('minute');
        const second = document.getElementById('second');
        $(document).ready(function() {
            setInterval(showCurrentTime, 1000);
            setInterval(check, 5000);
            refresh();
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

        function refresh() {
            $.get("{{ route('antrian_poliklinik.tampilan_list_panggil', $kode) }}", function(data) {
                $("#list_panggil").html(data);
            });
            $.get("{{ route('antrian_poliklinik.tampilan_list_pasien', $kode) }}", function(data) {
                $("#list_pasien").html(data);
            });
        }

        function check() {
            $.get("{{ route('antrian_poliklinik.tampilan_check', $kode) }}", function(data) {
                if (data.panggil == 1) {
                    panggil_nomor(data.urutan, data.klinik, data.pegawai);
                    setTimeout(function() {
                        update(data.id);
                    }, 4000);
                    setTimeout(function() {
                        refresh();
                    }, 5000);
                }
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

        function update(id) {
            $.get("{{ route('antrian_poliklinik.tampilan_update', $kode) }}" + '?id=' + id);
        }

        function panggil_nomor(nomor, klinik, pegawai) {
            total_waktu = 0;
            if (window.VideoEdukasi) window.VideoEdukasi.duck();
            if (nomor < 1000 && nomor > 0) {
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
            } else {
                setTimeout(function() {
                    play('audio_pasien_selanjutnya');
                }, total_waktu);
                total_waktu = total_waktu + 1500;
            }
            setTimeout(function() {
                play('audio_memasuki_klinik');
            }, total_waktu);
            total_waktu = total_waktu + 1700;
            setTimeout(function() {
                play('audio_bag_' + klinik);
            }, total_waktu);
            total_waktu = total_waktu + 1500;
            setTimeout(function() {
                play('audio_peg_' + pegawai);
            }, total_waktu);
            if (window.VideoEdukasi) setTimeout(window.VideoEdukasi.unduck, total_waktu + 2000);
        }
    </script>
@endpush
