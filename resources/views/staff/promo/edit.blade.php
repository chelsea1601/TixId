@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Edit Bioskop</h5>
        <form method="POST" action="{{ route('staff.promos.update', ['id' => $promos['id']])}}">
            @csrf
            @method('PUT')
            @error('promo_code')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" id="promo_code" class="form-control @error('promo_code') is-invalid
                @enderror" value="{{$promos['promo_code']}}">
            </div>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <label for="type" class="form-label">Tipe Promo</label>
                <select class="form-select mb-3" id="type" name="type">
                    @error('type')
                        is-invalid
                    @enderror
                    <option value="percent" {{ $promos['type'] == 'percent' ? 'selected' : ''}}>%</option>
                    <option value="rupiah" {{ $promos['type'] == 'rupiah' ? 'selected' : ''}}>Rupiah</option>
                </select>
            @error('discount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="discount" class="form-label">Jumlah Promo</label>
                <input type="text" name="discount" id="discount" class="form-control @error('discount') is-invalid
                @enderror" value="{{$promos['discount']}}">
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
