<div class="card">
    <div class="card-body border {{ $border }}">
        <form class="needs-validation" action="{{ $action }}" method="post" novalidate>
            @csrf
            <input name="id" type="hidden" value="{{ $antrian->id ?? 0 }}">
            <div class="mb-3">
                <label class="form-label">Nama Antrian</label>
                <input class="form-control" name="nama" type="text" value="{{ $antrian->nama ?? '' }}" required>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" name="detail" type="checkbox" value="1" role="switch" @checked($antrian->detail ?? null)>
                <label class="form-check-label">Detail Pasien</label>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" name="flag_aktif" type="checkbox" value="1" role="switch" @checked($antrian->flag_aktif ?? null)>
                <label class="form-check-label">Flag Aktif</label>
            </div>
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>
</div>

<script src="{{ asset('custom/form.js') }}"></script>
