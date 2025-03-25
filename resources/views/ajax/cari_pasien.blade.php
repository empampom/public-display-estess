@foreach ($list_pasien as $pasien)
    <option value="{{ $pasien->no_mr }} || {{ $pasien->nama_pasien }}">
@endforeach