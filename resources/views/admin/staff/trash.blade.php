@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staffs.index')}}" class="btn btn-success">Kembali</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            @foreach ($staffTrash as $index => $item)
                <tr>
                    {{-- $index dari 0, biar muncul dr 1-> +1 --}}
                    <th>{{ $index+1}}</th>
                    {{-- name, location dari fillable model cinema --}}
                    <th>{{ $item['name']}}</th>
                    <th>{{ $item['email']}}</th>
                    <th>
                    @if ($item['role'] == 'admin')
                        <span class="badge badge-success">{{$item['role']}}</span>
                        @else($item['Role'] == 'staff')
                        <span class="badge badge-danger">{{$item['role']}}</span>
                    @endif
                    </th>
                    <th class="d-flex">
                        {{-- ['id' => $item['id']] : mengirimkan $item['id'] ke route {id} --}}
                        <form action="{{ route('admin.staffs.restore', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success me-2">Kembalikan</button>
                         </form>
                        <form action="{{ route('admin.staffs.delete_permanent', ['id' => $item['id']]) }}" method="post">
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
