<div class="card">
    <div class="card-body border {{ $border }}">
        <form class="needs-validation" action="{{ $action }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            <input name="id" type="hidden" value="{{ $video->id ?? 0 }}">
            <div class="mb-3">
                <label class="form-label">Judul Video</label>
                <input class="form-control" name="judul" type="text" value="{{ $video->judul ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tipe Sumber</label>
                <select class="form-select" name="tipe" id="tipe_video" required>
                    <option value="youtube" @selected(($video->tipe ?? 'youtube') == 'youtube')>Link YouTube</option>
                    <option value="file" @selected(($video->tipe ?? '') == 'file')>Upload File</option>
                </select>
            </div>
            <div class="mb-3" id="wrap_youtube">
                <label class="form-label">Link YouTube</label>
                <input class="form-control" name="url" id="input_url" type="text"
                    placeholder="https://www.youtube.com/watch?v=..."
                    value="{{ ($video->tipe ?? '') == 'youtube' ? ($video->url ?? '') : '' }}">
                <small class="text-muted">Tempel URL YouTube (watch, youtu.be, atau embed).</small>
            </div>
            <div class="mb-3" id="wrap_file">
                <label class="form-label">File Video (mp4/webm)</label>
                <input class="form-control" name="file" id="input_file" type="file" accept="video/mp4,video/webm">
                @if (($video->tipe ?? '') == 'file' && !empty($video->url))
                    <small class="text-muted d-block mt-1">File saat ini:
                        <a href="{{ asset($video->url) }}" target="_blank">{{ basename($video->url) }}</a>.
                        Kosongkan jika tidak ingin mengganti.</small>
                @endif
            </div>
            <div class="mb-3">
                <label class="form-label">Urutan Tampil</label>
                <input class="form-control" name="urutan" type="number" min="0" value="{{ $video->urutan ?? 0 }}">
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" name="flag_aktif" type="checkbox" value="1" role="switch" @checked($video->flag_aktif ?? 1)>
                <label class="form-check-label">Aktif (tampil di display antrian)</label>
            </div>
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>
</div>

<script src="{{ asset('custom/form.js') }}"></script>
<script>
    (function() {
        const tipe = document.getElementById('tipe_video');
        const wrapYoutube = document.getElementById('wrap_youtube');
        const wrapFile = document.getElementById('wrap_file');
        const inputUrl = document.getElementById('input_url');
        const inputFile = document.getElementById('input_file');
        const isEdit = {{ !empty($video->id) ? 'true' : 'false' }};

        function toggle() {
            if (tipe.value === 'file') {
                wrapFile.style.display = '';
                wrapYoutube.style.display = 'none';
                inputUrl.required = false;
                // saat edit file lama sudah ada, jadi file tidak wajib
                inputFile.required = isEdit ? false : true;
            } else {
                wrapFile.style.display = 'none';
                wrapYoutube.style.display = '';
                inputUrl.required = true;
                inputFile.required = false;
            }
        }
        tipe.addEventListener('change', toggle);
        toggle();
    })();
</script>
