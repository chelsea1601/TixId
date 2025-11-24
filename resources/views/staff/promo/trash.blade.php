@extends('templates.app')

@section('content')
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index')}}" class="btn btn-success">kembali</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $index => $item)
                <tr>
                    {{-- $index dari 0, biar muncul dr 1-> +1 --}}
                    <th>{{ $index+1}}</th>
                    {{-- name, location dari fillable model cinema --}}
                    <th>{{ $item['promo_code']}}</th>
                    <th>
                        @if ($item['type'] == 'percent')
                        <span>{{$item['discount']}}%</span>
                        @else
                        {{-- Menggunakan number_format() untuk memformat angka --}}
                        <span>Rp.{{ number_format($item['discount'], 0, ',', '.') }}</span>
                        @endif
                    </th>
                    <th class="d-flex">
                        {{-- ['id' => $item['id']] : mengirimkan $item['id'] ke route {id} --}}
                        <form action="{{ route('staff.promos.restore', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete_permanent', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
