<div class="card">
    <div class="card-body border {{ $border }}">
        <form class="needs-validation" action="{{ $action }}" method="post" novalidate>
            @csrf
            <input name="id" type="hidden" value="{{ $antrian_detail->id ?? 0 }}">
            <input name="antrian_id" type="hidden" value="{{ $antrian_id }}">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input class="form-control" name="nama" type="text" value="{{ $antrian_detail->nama ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input class="form-control" name="kode" type="text" value="{{ $antrian_detail->kode ?? '' }}" required>
            </div>
            <button class="btn btn-primary" type="submit">Submit</button>
        </form>
    </div>
</div>

<script src="{{ asset('custom/form.js') }}"></script>
