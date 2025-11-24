@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Tambah Data Bioskop</h5>
        <form method="POST" action="{{ route('staff.promos.store')}}">
            @csrf
            @error('promo_code')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" id="promo_code" class="form-control @error('promo_code') is-invalid
                @enderror">
            </div>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <label for="type" class="form-label">Tipe Promo</label>
                <select class="form-select mb-3" id="type" name="type">
                    @error('type')
                        is-invalid
                    @enderror
                    <option value="" disabled selected>Pilih Tipe</option>
                    <option value="percent">%</option>
                    <option value="rupiah">Rupiah</option>
                </select>
            @error('discount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Promo</label>
                <input type="text" name="discount" id="discount" class="form-control @error('discount') is-invalid
                @enderror">
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
