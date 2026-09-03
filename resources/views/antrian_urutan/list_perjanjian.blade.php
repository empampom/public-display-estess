<div class="row">
    <div class="col">
        <h1 class="text-center">List Perjanjian</h1>
        <div class="table-responsive">
            <table class="table table-striped" id="datatable1" style="width:100%">
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>No RM</th>
                        <th>Tgl Lahir</th>
                        <th>Asal Order</th>
                        <th>Jenis Pemeriksaan</th>
                        <th>Tanggal Order</th>
                        <th>Tanggal Pemeriksaan</th>
                        <th>Kontrol Selanjutnya</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <th>{{ $item['nama_pasien'] }}</th>
                            <td>{{ $item['no_mr'] }}</td>
                            <td>{{ $item['tgl_lahir'] }}</td>
                            <td>{{ $item['nama_bagian'] }}</td>
                            <td>{!! $item['jenis_periksa_lab'] !!}</td>
                            <td>{{ date('d-m-Y', strtotime($item['input_time'])) }}</td>
                            <td>{{ $item['tgl_pemeriksaan'] }}</td>
                            <td>
                                <table class="table table-striped">
                                    @foreach ($item['kunjungan_selanjutnya'] as $item2)
                                        <tr>
                                            <td>{{ $item2->id }}</td>
                                            <td>{{ $item2->tanggal_masuk }}</td>
                                            <td>{{ $item2->tanggal_pemeriksaan }}</td>
                                            <td>{{ $item2->nama_bagian }}</td>
                                            <td>
                                                <form action="{{ route('antrian_urutan.perjanjian_print') }}" method="GET">
                                                    <input name="nama_pasien" type="hidden" value="{{ $item['nama_pasien'] }}">
                                                    <input name="registrasi_id" type="hidden" value="{{ $item['registrasi_id'] }}">
                                                    <input name="no_mr" type="hidden" value="{{ $item['no_mr'] }}">
                                                    <input name="nama_bagian" type="hidden" value="{{ $item['nama_bagian'] }}">
                                                    <input name="jenis_periksa_lab" type="hidden" value="{{ $item['jenis_periksa_lab'] }}">
                                                    <input name="tgl_order" type="hidden" value="{{ date('d-m-Y', strtotime($item['input_time'])) }}">
                                                    <input name="tgl_kontrol" type="hidden" value="{{ date('d-m-Y', strtotime($item2->tanggal_masuk)) }}">
                                                    @if ($item['nama_bagian'] == $item2->nama_bagian)
                                                        <input class="form-control datepicker-perjanjian" max="{{ $item2->tanggal_masuk }}" min="{{ \Carbon\Carbon::parse($item2->tanggal_masuk)->subDays(3)->format('Y-m-d') }}" name="tanggalnya" placeholder="Pilih Tanggal" required style="background-color: white;" type="text">
                                                        {{-- <a href="" class="badge rounded-pill text-bg-success fw-bold w-100">Perjanjian</a></td> --}}
                                                        <button class="badge rounded-pill text-bg-success fw-bold w-100" type="submit">Perjanjian</button>
                                                    @endif
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Styling hari minggu di kalender */
    .flatpickr-day.hari-minggu:not(.prevMonthDay):not(.nextMonthDay) {
        color: #d9534f !important;
    }

    .flatpickr-day.hari-minggu.disabled:not(.prevMonthDay):not(.nextMonthDay) {
        color: #a94442 !important;
        background-color: #f9f2f2 !important;
    }

    /* Styling libur nasional di kalender */
    .flatpickr-day.libur-nasional:not(.prevMonthDay):not(.nextMonthDay) {
        color: #d9534f !important;
        font-weight: bold !important;
    }

    .flatpickr-day.libur-nasional.disabled:not(.prevMonthDay):not(.nextMonthDay) {
        color: #a94442 !important;
        background-color: #f2dede !important;
        border-color: #ebccd1 !important;
    }

    /* Styling input datepicker agar tidak kepotong */
    .datepicker-perjanjian {
        font-size: 13px !important;
        padding: 5px 8px !important;
        height: auto !important;
        text-align: center;
        min-width: 115px !important;
        display: inline-block !important;
    }
</style>

<script>
    console.log('ok');
    $(document).ready(function() {
        var table = new DataTable('#datatable1', {
            lengthChange: false
        });

        var tanggal_merah = {!! json_encode($tanggal_merah ?? []) !!};

        function initFlatpickr() {
            $(".datepicker-perjanjian:not(.flatpickr-input)").flatpickr({
                dateFormat: "Y-m-d",
                disable: [
                    function(date) {
                        // return true to disable
                        // Disable Sundays (0)
                        if (date.getDay() === 0) {
                            return true;
                        }

                        // Disable holidays
                        var dateString = flatpickr.formatDate(date, "Y-m-d");

                        if (tanggal_merah.includes(dateString)) {
                            return true;
                        }

                        return false;
                    }
                ],
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    var dateString = flatpickr.formatDate(dayElem.dateObj, "Y-m-d");
                    if (tanggal_merah.includes(dateString)) {
                        dayElem.classList.add("libur-nasional");
                    }
                    if (dayElem.dateObj.getDay() === 0) {
                        dayElem.classList.add("hari-minggu");
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    var min = instance.element.getAttribute('min');
                    var max = instance.element.getAttribute('max');
                    if (min) instance.set('minDate', min);
                    if (max) instance.set('maxDate', max);
                }
            });
        }

        // Initialize on first load
        initFlatpickr();

        // Re-initialize on DataTable draw event (pagination, sort, search)
        table.on('draw', function() {
            initFlatpickr();
        });
    });
</script>
