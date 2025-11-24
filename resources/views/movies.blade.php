@extends('templates.app')

@section('content')
    <div class="container my-5">
        <h5 class="mb-5">Seluruh Film Sedang Tayang</h5>
        {{-- form untuk mencari menggunakan GET & action dikosongkan --}}
        <form class="row mb-3" method="GET" action="">
            @csrf
            <div class="col-3">
                <input type="text" name="search_movie" placeholder="Cari Judul Film..." class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>
        <div class="container d-flex flex-wrap gap-5 mt-4" style="padding: 0 !important; text-align: center ;">
            @foreach ($movies as $index => $item)
            <div class="card" style="width: 18rem;">
                <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Sunset Over the Sea" style="height: 400px; object-fit: cover;"/>
                <div class="card-body  text-dark" style="padding: 0; background-color: rgb(2, 2, 48); border-radius: 0 0 9px 9px;">
                <p class="card-text" style="padding: 0 !important; text-align: center; font-weight: bold;">
                    <a href="{{ route('schedules.detail', $item['id'])}}" class="text-light">BELI TIKET</a>
                </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection
