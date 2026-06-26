{{-- Panel video edukasi untuk display antrian.
     Membutuhkan variabel $list_video_edukasi (collection: tipe, url).
     Memutar playlist campuran (YouTube + file) secara berurutan dan berulang. --}}
<div class="card border-success h-100">
    <div class="card-header bg-header display-6 fw-bold text-center">VIDEO EDUKASI</div>
    <div class="card-body bg-content p-1 d-flex align-items-center justify-content-center"
        style="position: relative; overflow: hidden;">
        <div id="ve_youtube" style="width: 100%; height: 100%; display: none;"></div>
        <video id="ve_file" muted playsinline autoplay
            style="width: 100%; height: 100%; display: none; object-fit: contain; background: #000;"></video>
        <div id="ve_empty" class="text-muted fs-4">Belum ada video edukasi</div>
        <button id="ve_sound_btn" type="button"
            class="btn btn-warning btn-sm fw-bold shadow"
            style="position: absolute; top: 10px; right: 10px; z-index: 5; display: none;">
            🔊 Aktifkan Suara
        </button>
    </div>
</div>

@php
    $ve_data = ($list_video_edukasi ?? collect())->map(function ($v) {
        return ['tipe' => $v->tipe, 'url' => $v->tipe === 'file' ? asset($v->url) : $v->url];
    })->values();
@endphp

<script>
    window.VE_PLAYLIST = @json($ve_data);

    (function() {
        var playlist = window.VE_PLAYLIST || [];
        var emptyEl = document.getElementById('ve_empty');
        var fileEl = document.getElementById('ve_file');
        var ytEl = document.getElementById('ve_youtube');
        var soundBtn = document.getElementById('ve_sound_btn');

        if (!playlist.length) return;
        if (emptyEl) emptyEl.style.display = 'none';

        var idx = 0;
        var ytPlayer = null;
        var ytReady = false;
        var pendingYT = null;
        var single = playlist.length === 1;

        // soundEnabled: user sudah mengaktifkan suara (klik tombol).
        // ducked: sedang diredam sementara karena ada panggilan antrian.
        var soundEnabled = false;
        var ducked = false;

        // Mulai mute supaya browser mengizinkan autoplay tanpa interaksi user.
        fileEl.muted = true;
        // Satu video file: cukup andalkan atribut loop (tanpa reload, bebas kedip).
        fileEl.loop = single && playlist[0].tipe === 'file';

        // Terapkan kondisi mute ke semua player. Mute jika suara belum diaktifkan
        // ATAU sedang diredam karena panggilan antrian.
        function applyMute() {
            var m = (!soundEnabled) || ducked;
            fileEl.muted = m;
            if (ytReady && ytPlayer) {
                if (m) ytPlayer.mute();
                else ytPlayer.unMute();
            }
        }

        function enableSound() {
            soundEnabled = true;
            applyMute();
            if (soundBtn) soundBtn.style.display = 'none';
        }

        // Tampilkan tombol aktifkan suara (browser butuh 1x klik untuk unmute).
        if (soundBtn) {
            soundBtn.style.display = '';
            soundBtn.addEventListener('click', enableSound);
        }

        // API untuk modul display: redam suara video saat panggilan antrian.
        window.VideoEdukasi = {
            duck: function() { ducked = true; applyMute(); },
            unduck: function() { ducked = false; applyMute(); },
            enableSound: enableSound
        };

        function hasYoutube() {
            return playlist.some(function(v) { return v.tipe === 'youtube'; });
        }

        function ytId(url) {
            var m = String(url).match(/(?:youtu\.be\/|v=|\/embed\/|\/shorts\/)([A-Za-z0-9_-]{11})/);
            return m ? m[1] : String(url).trim();
        }

        // Coba play file, retry kalau autoplay sempat ditolak browser.
        function playFile() {
            var p = fileEl.play();
            if (p && p.catch) {
                p.catch(function() {
                    fileEl.muted = true;
                    setTimeout(function() {
                        var r = fileEl.play();
                        if (r && r.catch) r.catch(function() {});
                    }, 300);
                });
            }
        }

        function next() {
            idx = (idx + 1) % playlist.length;
            play();
        }

        function play() {
            var item = playlist[idx];
            if (item.tipe === 'file') {
                ytEl.style.display = 'none';
                if (ytPlayer && ytPlayer.stopVideo) ytPlayer.stopVideo();
                fileEl.style.display = '';
                fileEl.src = item.url;
                fileEl.load();
                applyMute();
                playFile();
            } else {
                fileEl.style.display = 'none';
                fileEl.pause();
                ytEl.style.display = '';
                var id = ytId(item.url);
                if (ytReady && ytPlayer) {
                    ytPlayer.loadVideoById(id);
                    applyMute();
                } else {
                    pendingYT = id;
                }
            }
        }

        // Pindah video berikutnya saat video file selesai (loop antar playlist).
        fileEl.addEventListener('ended', function() { if (!fileEl.loop) next(); });
        fileEl.addEventListener('error', next);

        if (hasYoutube()) {
            window.onYouTubeIframeAPIReady = function() {
                ytPlayer = new YT.Player('ve_youtube', {
                    width: '100%',
                    height: '100%',
                    playerVars: {
                        autoplay: 1,
                        controls: 0,
                        rel: 0,
                        modestbranding: 1,
                        mute: 1,
                        playsinline: 1,
                        loop: single ? 1 : 0
                    },
                    events: {
                        'onReady': function(e) {
                            ytReady = true;
                            if (pendingYT) {
                                e.target.loadVideoById(pendingYT);
                                pendingYT = null;
                            }
                            applyMute();
                            e.target.playVideo();
                        },
                        'onStateChange': function(e) {
                            if (e.data === YT.PlayerState.ENDED) {
                                // Single video YouTube -> ulang sendiri; playlist -> lanjut.
                                if (single) {
                                    ytPlayer.seekTo(0);
                                    ytPlayer.playVideo();
                                } else {
                                    next();
                                }
                            }
                        },
                        'onError': function() { next(); }
                    }
                });
            };
            var tag = document.createElement('script');
            tag.src = 'https://www.youtube.com/iframe_api';
            document.head.appendChild(tag);
        }

        // Lanjutkan video yang sedang aktif tanpa mengulang dari awal.
        function resume() {
            var item = playlist[idx];
            if (item.tipe === 'file') {
                if (fileEl.paused && !fileEl.ended && fileEl.readyState >= 2) playFile();
            } else if (ytReady && ytPlayer && ytPlayer.getPlayerState) {
                var st = ytPlayer.getPlayerState();
                // -1 unstarted, 2 paused, 5 cued -> dorong play lagi.
                if (st === -1 || st === 2 || st === 5) {
                    applyMute();
                    ytPlayer.playVideo();
                }
            }
        }

        // Watchdog: pastikan video tetap jalan (mis. autoplay sempat tertahan).
        setInterval(resume, 5000);

        // Jaring pengaman: kalau autoplay sempat diblok, mulai saat ada interaksi.
        ['click', 'touchstart', 'keydown'].forEach(function(ev) {
            document.addEventListener(ev, function once() {
                resume();
                document.removeEventListener(ev, once);
            }, { once: true });
        });

        play();
    })();
</script>
