@extends('layouts/app')
@if ($bagian_id == 56)
    <center>
        <table class="text-center text-white">
            <tr>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-402"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-401"></div>
                </td>
            </tr>
            <tr>
                <td class="lorong"></td>
                <td class="text-dark h1" colspan="7">{{ $data_kirim[0]->nama_bagian }}</td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_kecil" id="kamar-405"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-403"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-404"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="nurse_station">
                        <i class="fa-solid fa-user-nurse fa-6x mt-3"></i>
                        <p>Nurse Station</p>
                    </div>
                </td>
                <td></td>
                {{-- <td class="d-flex justify-content-end">
                    <div class="ruangan_kecil d-flex justify-content-center align-items-center" id="kamar-">
                        <i class="fa-solid fa-screwdriver-wrench fa-2xl text-dark"></i>
                    </div>
                </td> --}}
                <td>
                    <div class="ruangan_standar" id="kamar-413"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-410"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-411"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-412"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-406"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar d-flex align-items-center">
                        <table style="width: 100%">
                            <tr>
                                <td class="d-flex justify-content-evenly">
                                    <h1 class="text-dark">Ruang Bersalin</h1>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-407"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-408"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
</style>
@if ($bagian_id == 60)
    <center>
        <table class="text-center text-white">
            <tr>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-503"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-502"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-501"></div>
                </td>
            </tr>
            <tr>
                <td class="lorong"></td>
                <td class="text-dark h1" colspan="7">{{ $data_kirim[0]->nama_bagian }}</td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_kecil" id="kamar-506"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-504"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-505"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-507"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="nurse_station">
                        <i class="fa-solid fa-user-nurse fa-6x mt-3"></i>
                        <p>Nurse Station</p>
                    </div>
                </td>
                <td></td>
                <td class="d-flex justify-content-end">
                    <div class="ruangan_kecil" id="kamar-513"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-512"></div>
                </td>
                <td>
                    <div class="ruangan_lebar d-flex align-items-center">
                        <table style="width: 100%">
                            <tr>
                                <td class="d-flex justify-content-evenly">
                                    <h1 class="text-dark">Hemodialisa</h1>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-508"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-511"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-509"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-510"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
@if ($bagian_id == 61)
    <center>
        <table class="text-center text-white">
            <tr>
                <td>
                    <div class="ruangan_standar" id="kamar-603"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-602"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-601"></div>
                </td>
            </tr>
            <tr>
                <td class="lorong"></td>
                <td class="text-dark h1" colspan="7">{{ $data_kirim[0]->nama_bagian }}</td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_standar" id="kamar-604"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-605"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-606"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="nurse_station">
                        <i class="fa-solid fa-user-nurse fa-6x mt-3"></i>
                        <p>Nurse Station</p>
                    </div>
                </td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-611"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-612"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-613"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-614"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-615"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-616"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-607"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-610"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-608"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-609"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
@if ($bagian_id == 11)
    <center>
        <table class="text-center text-white">
            <tr>
                <td>
                    <h1 class="text-dark">ICU</h1>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_guede" id="kamar-301"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
@if ($bagian_id == 63)
    <center>
        <table class="text-center text-white">
            <tr>
                <td>
                    <h1 class="text-dark">HCU</h1>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_guede" id="kamar-301"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
@if ($bagian_id == 64)
    <center>
        <table class="text-center text-white">
            <tr>
                <td>
                    <h1 class="text-dark">PERINATOLOGI</h1>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_guede" id="kamar-301"></div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_guede" id="kamar-302"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
@if ($bagian_id == 72)
    <center>
        <table class="text-center text-white">
            <tr>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-702"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-701"></div>
                </td>
            </tr>
            <tr>
                <td class="lorong"></td>
                <td class="text-dark h1" colspan="7">{{ $data_kirim[0]->nama_bagian }}</td>
            </tr>
            <tr>
                <td>
                    <div class="ruangan_standar" id="kamar-703"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-704"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-705"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="nurse_station">
                        <i class="fa-solid fa-user-nurse fa-6x mt-3"></i>
                        <p>Nurse Station</p>
                    </div>
                </td>
                <td></td>
                <td class="d-flex justify-content-end">
                    <div class="ruangan_standar" id="kamar-710"></div>
                </td>
                <td>
                    <div class="ruangan_kecil" id="kamar-711"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-712"></div>
                </td>
                <td>
                    <div class="ruangan_standar" id="kamar-713"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-706"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-709"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>
                    <div class="ruangan_standar" id="kamar-707"></div>
                </td>
                <td class="lorong"></td>
                <td>
                    <div class="ruangan_standar" id="kamar-708"></div>
                </td>
            </tr>
        </table>
    </center>
@endif
<center>
    <table class="text-center mt-5" style="width: 60%">
        <tr>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #059725">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Kosong
                    </div>
                </div>
            </td>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #272829">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Perbaikan
                    </div>
                </div>
            </td>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #cebd27">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Pesanan
                    </div>
                </div>
            </td>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #ee0909">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Terisi
                    </div>
                </div>
            </td>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #ec0aa1">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Persiapan Pulang
                    </div>
                </div>
            </td>
            <td>
                <div class="card" style="width: 10rem">
                    <div class="card-body text-white" style="background: #0aa5ec">
                        <i class="fa-solid fa-bed fa-2x"></i>
                    </div>
                    <div class="card-footer">
                        Peralihan
                    </div>
                </div>
            </td>
        </tr>
    </table>
</center>
@push('script')
    @foreach ($data_kirim as $data)
        <script>
            $(document).ready(function() {
                function getBed() {
                    var url = "{{ route('display_bed.visualisasi_get_bed', ['bagian_id' => ':bagian_id', 'jumlah_bed' => ':jumlah_bed', 'no_kamar' => ':no_kamar']) }}"
                        .replace(':bagian_id', {{ $data->bagian_id }})
                        .replace(':jumlah_bed', {{ $data->jumlah_bed }})
                        .replace(':no_kamar', {{ $data->no_kamar }});
                    $.get(url, function(data, status) {
                            $("#kamar-{{ $data->no_kamar }}").html(data);
                        })
                        .fail(function(jqXHR, textStatus, errorThrown) {
                            setTimeout(getBed, 5000);
                        })
                }
                getBed();
            });
        </script>
    @endforeach
    <script>
        $(document).ready(function() {
            $(document).on("ajaxStop", function() {
                const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
                const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
            });
        });
    </script>
@endpush
