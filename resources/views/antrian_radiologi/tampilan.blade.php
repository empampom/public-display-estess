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
                            <h2 class="text-danger" id="antrian_farmasi">ANTRIAN FARMASI SAAT INI ADALAH 0</h2></td>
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
    <audio id="audio_silahkan_ke_loket" src="{{ asset('audio/silahkan_ke_loket.mp3') }}"></audio>
    <audio id="audio_silahkan_memasuki_ruang_pemeriksaan" src="{{ asset('audio/silahkan_memasuki_ruang_pemeriksaan.mp3') }}"></audio>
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
@endsection

@push('script')
    <script>
        const hour = document.getElementById('hour');
        const minute = document.getElementById('minute');
        const second = document.getElementById('second');

        $(document).ready(function() {
            setInterval(showCurrentTime, 1000);
            setInterval(check, 5000);
            setInterval(function() {
                checkAntrianFarmasi();
            }, 6000);
            refresh();
        });

        function padZero(i) {
            if (i < 10) {
                i = "0" + i
            }
            return i;
        }
        function checkAntrianFarmasi() {
            $.get("{{ route('antrian_urutan.antrian_terakhir', ['antrian_id' => 1]) }}", function(data) {
                // console.log(data.urutan);
                document.getElementById('antrian_farmasi').innerHTML = "ANTRIAN FARMASI SAAT INI ADALAH "+ data.urutan;
            });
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
            $.get("{{ route('antrian_radiologi.tampilan_list_panggil') }}", function(data) {
                $("#list_panggil").html(data);
            });

            $.get("{{ route('antrian_radiologi.tampilan_list_pasien') }}", function(data) {
                $("#list_pasien").html(data);
            });
        }

        function check() {
            $.get("{{ route('antrian_radiologi.tampilan_check') }}", function(data) {
                if (data.panggil == 1) {
                    panggil_nomor(data.urutan, data.klinik);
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
            $.get("{{ route('antrian_radiologi.tampilan_update') }}" + '?id=' + id);
        }

        function panggil_nomor(nomor, klinik) {
            total_waktu = 0;
            if (window.VideoEdukasi) window.VideoEdukasi.duck();
            setTimeout(function() {
                play('audio_pasien_selanjutnya');
            }, total_waktu);
            total_waktu = total_waktu + 1500;
            if (nomor == 1) {
                setTimeout(function() {
                    play('audio_silahkan_ke_loket');
                }, total_waktu);
                total_waktu = total_waktu + 1500;
            } else {
                setTimeout(function() {
                    play('audio_silahkan_memasuki_ruang_pemeriksaan');
                }, total_waktu);
                total_waktu = total_waktu + 1500;
            }
            // setTimeout(function() {
            //     play('silahkan_ke_loket');
            // }, total_waktu);
            // total_waktu = total_waktu + 1700;

            // setTimeout(function() {
            //     play('audio_bag_' + klinik);
            // }, total_waktu);

            if (window.VideoEdukasi) setTimeout(window.VideoEdukasi.unduck, total_waktu + 1500);
        }
    </script>
@endpush
