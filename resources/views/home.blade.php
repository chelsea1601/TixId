@extends('templates.app')

@section('content')
@if (Session::get('success'))
{{-- Auth::user() : mengambil data user yang login --}}
<div class="alert alert-success">{{ Session::get('success')}} <b>Selamat Datang {{ Auth::user()->name }}</b></div>
@endif
@if (Session::get('logout'))
<div class="alert alert-warning">{{ Session::get('logout')}}</div>
@endif
<div class="dropdown">
  <button
    class="btn btn-secondary w-100 text-start dropdown-toggle" type="button" id="dropdownMenuButton"
    data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
  <i class="fa-solid fa-location-dot"></i>
    Bogor
  </button>
  <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
    <li><a class="dropdown-item" href="#">Jakarta</a></li>
    <li><a class="dropdown-item" href="#">Bandung</a></li>
    <li><a class="dropdown-item" href="#">Depok</a></li>
  </ul>
</div>
<!-- Carousel wrapper -->
<div id="carouselBasicExample" class="carousel slide carousel-fade" data-mdb-ride="carousel" data-mdb-carousel-init>
  <!-- Indicators -->
  <div class="carousel-indicators">
    <button
      type="button"
      data-mdb-target="#carouselBasicExample"
      data-mdb-slide-to="0"
      class="active"
      aria-current="true"
      aria-label="Slide 1"
    ></button>
    <button
      type="button"
      data-mdb-target="#carouselBasicExample"
      data-mdb-slide-to="1"
      aria-label="Slide 2"
    ></button>
    <button
      type="button"
      data-mdb-target="#carouselBasicExample"
      data-mdb-slide-to="2"
      aria-label="Slide 3"
    ></button>
  </div>

  <!-- Inner -->
  <div class="carousel-inner">
    <!-- Single item -->
    <div class="carousel-item active">
      <img style="height: 600px" src="https://asset.tix.id/microsite_v2/4bdd2c55-fbaa-4081-afe6-8f127cd4963a.webp" class="d-block w-100" alt="Sunset Over the City"/>
      <div class="carousel-caption d-none d-md-block">
      </div>
    </div>

    <!-- Single item -->
    <div class="carousel-item">
      <img style="height: 600px" src="https://asset.tix.id/microsite_v2/31b7c5fb-2326-4bc3-a377-3a1a47ffb90e.webp" class="d-block w-100" alt="Canyon at Nigh"/>
      <div class="carousel-caption d-none d-md-block">
      </div>
    </div>

    <!-- Single item -->
    <div class="carousel-item">
      <img style="height: 600px" src="https://asset.tix.id/microsite_v2/c5522809-a764-4734-bc24-3446ce05a02a.webp" class="d-block w-100" alt="Cliff Above a Stormy Sea"/>
      <div class="carousel-caption d-none d-md-block">
      </div>
    </div>
  </div>
  <!-- Inner -->

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-mdb-target="#carouselBasicExample" data-mdb-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<!-- Carousel wrapper -->

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center">
        {{-- konten kiri --}}
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-clapperboard"></i>
            <h5 class="ms-2 pt-2">Sedang Tayang</h5>
        </div>
        {{-- konten kanan --}}
        <div>
            <a href="{{ route('home.movies.all')}}" class="btn btn-warning rounded-pill">Semua</a>
        </div>
    </div>
</div>

<div class="container d-flex gap-2">
    {{-- gap-2 : jarak antar komponen --}}
    <button type="button" class="btn btn-outline-primary rounded-pill">Primary</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill">XX1</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill">Cinepolis</button>
    <button type="button" class="btn btn-outline-secondary rounded-pill">Imax</button>
</div>

<div class="container d-flex gap-5 mt-4 justify-content-center" style="padding: 0 !important; text-align: center ;">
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

<footer class="bg-body-tertiary text-center text-lg-start mt-5">
  <!-- Copyright -->
  <div class="text-center p-3" style="background-color: rgba(51, 36, 226, 0.05);">
    © 2020 Copyright:
    <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>
@endsection
