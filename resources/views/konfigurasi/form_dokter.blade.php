<div class="card">
    <div class="card-body border {{ $border }}">
        <form class="needs-validation" action="{{ $action }}" method="post" novalidate>
            @csrf
            <input name="id" type="hidden" value="{{ $antrian->id ?? 0 }}">
            <div class="mb-3">
                <label class="form-label">Nama Antrian</label>
                <input class="form-control" name="nama" type="text" value="{{ $antrian->nama ?? '' }}" required>
            </div>
            <div class="mb-3">
                <label class="form-check-label">Detail Dokter</label>
                <select name="detail[]" id="detail[]" class="form-control js-example-basic-single" multiple>
                    @php
                        $detail_dokter = explode('|', $antrian->detail ?? null);
                    @endphp
                    @foreach ($dokter as $item)
                        <option value="{{ $item->id }}" @if (in_array($item->id,$detail_dokter)) selected @endif >{{ $item->nama }}</option>
                    @endforeach
                </select>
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
<script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
    </script>

