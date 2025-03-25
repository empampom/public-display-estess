@extends('layouts/app')

@section('content')
    <div class="container-fluid my-3">
        <div class="row mb-2">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header d-flex justify-content-center">
                        <h1 class="fw-bold">Lengkapin Data Antrian</h1>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body border border-primary">
                                        <form action="{{ route('data.action') }}" method="post">
                                            @csrf
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">Periode</label>
                                                <div class="col-sm-5">
                                                    <input class="form-control" id="tgl_awal" name="tgl_awal" type="date">
                                                </div>
                                                <div class="col-sm-5">
                                                    <input class="form-control" id="tgl_akhir" name="tgl_akhir" type="date">
                                                </div>
                                            </div>
                                            <center>
                                                <button class="btn btn-primary" type="submit">Submit</button>
                                            </center>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
