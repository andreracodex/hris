@extends('layouts.backend.base')
@section('styles')
@endsection

@push('script')
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Loan Employee for : <br></h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('view loan')
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Pinjaman : @if($loan->jenis_pinjaman == 0)Perusahaan</h5>@elseif($loan->jenis_pinjaman == 1)Koperasi</h5>@endif
                    <hr>
                </div>
                {{-- <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Peminjam</label>
                                <input class="form-control text text-primary lead" name="name" value="{{ $detail->name }}" type="text" readonly aria-readonly="true">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Department</label>
                                <input class="form-control" name="department" value="{{ $detail->nama_department }}" type="text" readonly aria-readonly="true">
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Divisions</label>
                                <input class="form-control" name="division" value="{{ $detail->nama_divisions }}" type="text" readonly aria-readonly="true">
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="card-body">
                    <div class="row">
                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Nama :</h6></label>
                            <div class="col-sm-8">
                                <span class="text text-primary inline-block-sm"><h6>{{ $detail->name }}</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Department :</h6></label>
                            <div class="col-sm-8">
                                <span class="text text-primary inline-block-sm"><h6>{{ $detail->nama_department }}</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Divisions :</h6></label>
                            <div class="col-sm-8">
                                <span class="text text-primary inline-block-sm"><h6>{{ $detail->nama_divisions }}</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Jumlah Cicilan/Bulan :</h6></label>
                            <div class="col-sm-6">
                                <span class="text text-primary inline-block-sm"><h6>{{ rupiah($loan->jumlah_cicilan) }} / {{ $loan->banyak_cicilan }} Bulan</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Bulan Terbayar :</h6></label>
                            <div class="col-sm-6">
                                <span class="text text-danger inline-block-sm"><h6>( {{ ($loan->cicilan) }} ) Bulan / <i class="text text-primary">{{ ($loan->banyak_cicilan) }} Bulan </i></h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Jumlah Pinjaman :</h6></label>
                            <div class="col-sm-6">
                                <span class="text text-primary text-end inline-block-sm"><h6>Rp</h6></span>
                            </div>
                            <div class="col-sm-2">
                                <span class="text text-primary text-end inline-block-sm"><h6>{{ rupiah_angka($loan->jumlah_pinjaman_awal) }}</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Total Pinjaman Sudah Dibayar :</h6></label>
                            <div class="col-sm-6">
                                <span class="text text-primary text-end inline-block-sm"><h6>Rp</h6></span>
                            </div>
                            <div class="col-sm-2">
                                <span class="text text-primary text-end inline-block-sm flex-end"><h6>{{ rupiah_angka($loan->jumlah_pinjaman_terbayar) }}</h6></span>
                            </div>
                        </div>

                        <div class="mb-2 row">
                            <label class="col-sm-4 col-form-label" for="inputEmail3"><h6>Total Pinjaman Belum Lunas :</h6></label>
                            <div class="col-sm-6">
                                <span class="text text-danger text-end inline-block-sm"><h6>Rp</h6></span>
                            </div>
                            <div class="col-sm-2">
                                <span class="text text-danger text-end inline-block-sm"><h6>@if($loan->jumlah_pinjaman_terbayar > $loan->jumlah_pinjaman_awal) 
                                                                                                {{rupiah_angka(abs($loan->jumlah_pinjaman_awal - $loan->jumlah_pinjaman_terbayar)) }} 
                                                                                            @else 
                                                                                                - {{rupiah_angka(($loan->jumlah_pinjaman_awal - $loan->jumlah_pinjaman_terbayar)) }}
                                                                                            @endif</h6></span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
