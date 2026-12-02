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
            margin: 0;
            height: 100%;
        }

        .bg-header {
            background-color: #cfefb2;
        }

        .bg-content {
            background-color: #e6e9e3;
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
                            ANTRIAN FARMASI
                        </div>
                    </div>
                </div>
                <div class="col-12 text-center" style="height: 75%">
                    <div class="row h-100 g-2">
                        <div class="col-6 h-100">
                            <div class="card border-success h-100">
                                <div class="card-header bg-header display-5 fw-bold">OBAT JADI</div>
                                <div class="card-body bg-content d-flex align-items-center justify-content-center flex-column">
                                    <div class="display-3 fw-bold py-0 text-dark" id="pasien_jadi">
                                        {{ $latestCalls['jadi']->nama_pasien ?? '-' }}
                                    </div>
                                    <div class="fw-bold py-2 text-dark" id="urutan_jadi" style="font-size: 200px">
                                        @if ($latestCalls['jadi'])
                                            {{ $latestCalls['jadi']->urutan . ($latestCalls['jadi']->kode ?: '') }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <div class="display-3 fw-bold py-0 text-dark" id="dokter_jadi">
                                        {{ $latestCalls['jadi']->nama_pegawai ?? '-' }}
                                    </div>
                                    <div class="display-3 fw-bold py-0 text-dark" id="klinik_jadi">
                                        {{ $latestCalls['jadi']->nama_bagian ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 h-100">
                            <div class="card border-success h-100">
                                <div class="card-header bg-header display-5 fw-bold">OBAT RACIKAN</div>
                                <div class="card-body bg-content d-flex align-items-center justify-content-center flex-column">
                                    <div class="display-3 fw-bold py-0 text-dark" id="pasien_racikan">
                                        {{ $latestCalls['racikan']->nama_pasien ?? '-' }}
                                    </div>
                                    <div class="fw-bold py-2 text-dark" id="urutan_racikan" style="font-size: 200px">
                                        @if ($latestCalls['racikan'])
                                            {{ $latestCalls['racikan']->urutan . ($latestCalls['racikan']->kode ?: '') }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <div class="display-3 fw-bold py-0 text-dark" id="dokter_racikan">
                                        {{ $latestCalls['racikan']->nama_pegawai ?? '-' }}
                                    </div>
                                    <div class="display-3 fw-bold py-0 text-dark" id="klinik_racikan">
                                        {{ $latestCalls['racikan']->nama_bagian ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 mt-3" style="height: 10%">
                    <div class="row">
                        <div class="col-8 pt-2">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    <strong id="antrian_farmasi">ANTRIAN FARMASI</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 pt-2">
                            <div class="card border-success h-100 h4">
                                <div class="card-body bg-content d-flex align-items-center justify-content-center">
                                    <strong>{{ $tanggal }}</strong>
                                    &nbsp;
                                    <strong id="hour">00</strong>
                                    <span class="colon">:</span>
                                    <strong id="minute">00</strong>
                                    <span class="colon">:</span>
                                    <strong id="second">00</strong>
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
    @foreach (range(1, 19) as $number)
        <audio id="audio_{{ $number }}" src="{{ asset('audio/' . $number . '.mp3') }}"></audio>
    @endforeach
    @foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G'] as $letter)
        <audio id="audio_{{ $letter }}" src="{{ asset('audio/' . strtolower($letter) . '.mp3') }}"></audio>
    @endforeach
    <audio id="audio_puluh" src="{{ asset('audio/puluh.mp3') }}"></audio>
    <audio id="audio_100" src="{{ asset('audio/100.mp3') }}"></audio>
    <audio id="audio_ratus" src="{{ asset('audio/ratus.mp3') }}"></audio>
@endsection

@push('script')
    <script>
        const hour = document.getElementById('hour');
        const minute = document.getElementById('minute');
        const second = document.getElementById('second');
        let isChecking = false;
        let isCalling = false;

        $(document).ready(function() {
            setInterval(showCurrentTime, 1000);
            showCurrentTime();
            check();
            setInterval(check, 6000);
        });

        function padZero(value) {
            return value < 10 ? '0' + value : value;
        }

        function showCurrentTime() {
            const date = new Date();
            hour.innerText = padZero(date.getHours());
            minute.innerText = padZero(date.getMinutes());
            second.innerText = padZero(date.getSeconds());
        }

        function updateCard(call) {
            const suffix = call.jenis_obat === 'Obat Jadi' ? 'jadi' : 'racikan';
            const number = String(call.urutan) + (call.kode && String(call.kode) !== '0' ? call.kode : '');
            document.getElementById('pasien_' + suffix).textContent = call.nama_pasien || '-';
            document.getElementById('urutan_' + suffix).textContent = number;
            document.getElementById('dokter_' + suffix).textContent = call.nama_pegawai || '-';
            document.getElementById('klinik_' + suffix).textContent = call.nama_bagian || '-';
        }

        function check() {
            if (isChecking || isCalling) {
                return;
            }

            isChecking = true;
            $.get("{{ route('antrian_farmasi.tampilan_check') }}")
                .done(function(data) {
                    if (!data.call) {
                        return;
                    }

                    if (data.call.jenis_obat !== 'Obat Jadi' && data.call.jenis_obat !== 'Obat Racikan') {
                        console.error('Jenis obat pada antrean farmasi tidak dikenali:', data.call.jenis_obat);
                        return;
                    }

                    updateCard(data.call);
                    callNumber(data.call);
                })
                .fail(function(xhr) {
                    console.error('Gagal mengambil antrean farmasi:', xhr.status, xhr.statusText);
                })
                .always(function() {
                    isChecking = false;
                });
        }

        function playAudio(id) {
            const audio = document.getElementById(id);
            if (!audio) {
                console.error('Audio antrean tidak ditemukan:', id);
                return;
            }

            audio.currentTime = 0;
            const playPromise = audio.play();
            if (playPromise && playPromise.catch) {
                playPromise.catch(function(error) {
                    audio.pause();
                    audio.currentTime = 0;
                    const retryPromise = audio.play();
                    if (retryPromise && retryPromise.catch) {
                        retryPromise.catch(function(retryError) {
                            console.error('Gagal memutar audio antrean:', id, error, retryError);
                        });
                    }
                });
            }
        }

        function scheduleAudio(id, delay) {
            setTimeout(function() {
                playAudio(id);
            }, delay);
        }

        function callNumber(call) {
            const number = Number(call.urutan);
            if (!Number.isInteger(number) || number < 1 || number >= 1000) {
                console.error('Nomor antrean farmasi tidak valid:', call.urutan);
                return;
            }

            isCalling = true;
            if (window.VideoEdukasi) {
                window.VideoEdukasi.duck();
            }

            let totalTime = 0;
            scheduleAudio('audio_nomor_urut', totalTime);
            totalTime += 1100;

            let remaining = number;
            if (String(remaining).length === 3) {
                const hundreds = Number(String(remaining).charAt(0));
                if (hundreds === 1) {
                    scheduleAudio('audio_100', totalTime);
                    totalTime += 1000;
                } else {
                    scheduleAudio('audio_' + hundreds, totalTime);
                    totalTime += 800;
                    scheduleAudio('audio_ratus', totalTime);
                    totalTime += 800;
                }

                remaining %= 100;
            }

            if (remaining >= 20) {
                const tens = Math.floor(remaining / 10);
                scheduleAudio('audio_' + tens, totalTime);
                totalTime += 800;
                scheduleAudio('audio_puluh', totalTime);
                totalTime += 800;
                remaining %= 10;
            }

            if (remaining > 0) {
                scheduleAudio('audio_' + remaining, totalTime);
                totalTime += 1000;
            }

            if (call.kode && String(call.kode) !== '0') {
                scheduleAudio('audio_' + call.kode, totalTime);
                totalTime += 1000;
            }

            scheduleAudio('audio_mengambil_obat', totalTime);
            totalTime += 1300;

            setTimeout(function() {
                updateCall(call.id);
            }, totalTime);

            if (window.VideoEdukasi) {
                setTimeout(window.VideoEdukasi.unduck, totalTime + 800);
            }
        }

        function updateCall(id) {
            $.post("{{ route('antrian_farmasi.tampilan_update') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            })
                .fail(function(xhr) {
                    console.error('Gagal memperbarui status panggilan farmasi:', xhr.status, xhr.statusText);
                })
                .always(function() {
                    isCalling = false;
                });
        }
    </script>
@endpush
