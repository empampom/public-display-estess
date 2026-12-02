<div class="row">
    @foreach ($list_antrian_detail as $antrian_detail)
        <div class="col">
            <h1 class="text-center">{{ $antrian_detail->nama == 'All' ? '' : $antrian_detail->nama }}</h1>
            <div class="table-responsive">
                <table class="table table-striped">
                    <tr>
                        <th>Urutan</th>
                        @if ($antrian->detail == 1)
                            <th>Pasien</th>
                            <th>Tgl. Lahir</th>
                            <th>Klinik</th>
                            <th>Jenis</th>
                        @endif
                        <th>Action</th>
                        <th>Status</th>
                    </tr>
                    @foreach ($list_antrian_urutan as $antrian_urutan)
                        @if ($antrian_urutan->antrian_detail_id == $antrian_detail->id)
                            <tr>
                                <td>{{ $antrian_urutan->urutan }}{{ $antrian_detail->kode == 0 ? '' : $antrian_detail->kode }}</td>
                                @if ($antrian->detail == 1)
                                    <td>{{ $antrian_urutan->no_mr }} || {{ $antrian_urutan->nama_pasien }}</td>
                                    <td>{{ $antrian_urutan->tgl_lahir }}</td>
                                    <td>{{ $antrian_urutan->nama_bagian }}</td>
                                    <td>{{ $antrian_urutan->jenis_obat }}</td>
                                @endif
                                @if ($antrian_urutan->check_out == '')
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="{{ route('antrian_urutan.pemanggilan_lagi', ['antrian_id' => $antrian->id, 'id' => $antrian_urutan->id]) }}">Panggil</a>
                                        <button class="btn btn-secondary btn-sm print_nih" type="button" value="{{ $antrian_urutan->id }}">Cetak</button>
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($antrian_urutan->checkin))
                                            <span class="badge rounded-pill text-bg-success fw-bold">Pasien Sudah Di RS</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-danger fw-bold">Pasien Belum di RS</span>
                                        @endif
                                        <span class="badge rounded-pill text-bg-danger fw-bold">Menunggu</span>
                                    </td>
                                @else
                                    <td>
                                        <a class="btn btn-info btn-sm" href="{{ route('antrian_urutan.pemanggilan_ulang', ['antrian_id' => $antrian->id, 'id' => $antrian_urutan->id]) }}">Panggil Ulang</a>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-success fw-bold">Selesai
                                        </span>
                                        @if (!empty($antrian_urutan->checkin))
                                            <span class="badge rounded-pill text-bg-success fw-bold">Pasien Sudah Di RS</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-danger fw-bold">Pasien Belum di RS</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endif
                    @endforeach
                </table>
            </div>
        </div>
    @endforeach
</div>
