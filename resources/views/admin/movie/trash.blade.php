@extends('templates.app')

@section('content')
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index')}}" class="btn btn-secondary me-2">Kembali</a>
        </div>
        <h5 class="mb-3">Data Sampah Film</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>poster</th>
                <th>Judul FIlm</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $index => $item)
                <tr class="align-middle">
                    <th>{{ $index+1}}</th>
                    <th><img src="{{asset('storage/'. $item ['poster'])}}" alt="" style="width: 150px; height: auto;"></th>
                    <th>{{ $item['title']}}</th>
                    <th>
                        <div class="d-flex">
                            <form action="{{ route('admin.movies.restore', ['id' => $item['id']]) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-danger me-2">Kembali</button>
                            </form>
                            <form action="{{ route('admin.movies.delete_permanent', ['id' => $item['id']]) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger me-2">Hapus</button>
                            </form>
                        </div>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
