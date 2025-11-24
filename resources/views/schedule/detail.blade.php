@extends('templates.app')

@section('content')
<!-- Background image -->
<div
  class="bg-image"
  style="
    background-image: url({{ asset('storage/' . $movie['poster'])}});
    height: 70vh;
  "
>
  <div class="mask" style="background-color: rgba(0, 0, 0, 0.6);">
    <div class="d-flex justify-content-center align-items-center h-75">
      <div class="container pt-5 ">
    <div class="w-80 d-block m-auto mt-5">
        <div class="d-flex">
            <div style="width: 150px; height: 200px;">
                <img src="{{ asset('storage/' . $movie['poster'])}}" alt=""
                class="w-100">
            </div>
                <div class="ms-5 mt-4">
                    <h3 class="text-light">{{ $movie['title'] }}</h3>
                    <table>
                        <tr>
                            <td><b class="text-light">Genre</b></td>
                            <td class="px-3"></td>
                            <td class="text-light">{{ $movie['genre'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-light">Durasi</b></td>
                            <td class="px-3"></td>
                            <td class="text-light">{{ $movie['duration']}}</td>
                        </tr>
                        <tr>
                            <td><b class="text-light">Sutradara</b></td>
                            <td class="px-3"></td>
                            <td class="text-light">{{ $movie['director'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-light">Rating Umur</b></td>
                            <td class="px-3"></td>
                            <td><span class="badge badge-dark text-light">{{ $movie['age_rating'] }}+</span></td>
                        </tr>
                    </table>
                </div>
        </div>
        <div class="w-100 mt-5 d-flex justify-content-center">
            <div class="col-6 pe-5 d-flex flex-column align-items-end">
                <div class="d-flex  justify-content-end align-items-end">
                    <h3 class="text-warning me-2">9.5</h3>
                    <i class="fas fa-star text-warning mb-3"></i>
                    <i class="fas fa-star text-warning mb-3"></i>
                    <i class="fas fa-star text-warning mb-3"></i>
                    <i class="fas fa-star text-warning mb-3"></i>
                    <i class="fas fa-star text-secondary mb-3"></i>
                </div>
                <small class="text-light">7.672 Vote</small>
            </div>
            <div class="col-6 ps-5 text-light d-flex flex-column align-items-start" style="border-left: 2px solid#c7c7c7">
                <div class="d-flex align-items-center">
                    <div class="fas fa-heart text-danger me-2"></div>
                    <b>Masukan Watchlist</b>

                </div>
                <Small class="mt-3">7.000 Orang</Small>
            </div>
        </div>

    </div>
</div>
    </div>
  </div>
</div>
<!-- Background image -->


<div class="w-75 m-auto mt-4 ">
    <div class="d-flex m-auto bg-light mt-3">
        <div class="dropdown">
            <button class="btn btn-light w-100 text-start dropdown-toggle"
                type="button" id="dropdownMenuButton"
                data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                Bioskop
            </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    @foreach ($movie['schedules'] as $schedule)
                    <li><a href="" class="dropdown-item">{{ $schedule['cinema']['name'] }}</a></li>
                    @endforeach
                </ul>
        </div>
        @php
            // request()->get('name_query') : memanggil query params (?) di url
            // jika ? nilainya ASC ubah jadi DESC
            if (request()->get('sort_price') == 'ASC') {
                $sortPrice = 'DESC';
            } elseif (request()->get('sort_price') == 'DESC') {
                $sortPrice = 'ASC';
            } else {
                $sortPrice = 'ASC';
            }

            if (request()->get('sort_alfabet') == 'ASC') {
                $sortAlfabet = 'DESC';
            } elseif (request()->get('sort_alfabet') == 'DESC') {
                $sortAlfabet = 'ASC';
            } else {
                $sortAlfabet = 'ASC';
            }
        @endphp
        <div class="dropdown">
            <button class="btn btn-light w-100 text-start dropdown-toggle"
                type="button" id="dropdownMenuButton"
                data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                Sortir
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <li><a class="dropdown-item" href="?sort_price={{  $sortPrice }}">Harga</a></li>
                <li><a class="dropdown-item" href="?sort_alfabet={{ $sortAlfabet }}">Alfabet</a></li>
            </ul>
        </div>
    </div>
    <div class="mb-5">
        @foreach ($movie['schedules'] as $schedule)
        <div class="w-100 my-3 mt-3">
            <div class="d-flex justify-content-between">
                {{-- kanan --}}
                <div>
                    <i class="fa-solid fa-building"></i><b class="ms-2">{{ $schedule['cinema']['name'] }}</b>
                    <br>
                    <small class="ms-3">{{ $schedule['cinema']['location']}}</small>
                </div>
                {{-- kiri --}}
                <div>
                    <b>Rp. {{ number_format($schedule['price'],0, ',', '.') }}</b>
                </div>
            </div>
            <div class="d-flex gap-3 ps-3 my-2">
                @foreach ($schedule['hours'] as $index => $hours)
                {{-- argumen pada fungsi SelectedHour --}}
                {{-- 1. $schedule->id : mengambil detail schedule yang akan dibeli
                     2. $index : mengambil index dari array hours untuk mengetahui jam berapa tiket akan di pesan
                     3. this : mengambil elemen html yang diklik secara penuh untuk diakses javascript    --}}
                <div class="btn btn-outline-secondary"
                style="cursor: pointer" onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">{{ $hours}}</div>
                @endforeach
            </div>
        </div>
        <hr>
        @endforeach
    </div>
    <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
            {{-- javascript:void(0) = buat nonaktifin href --}}
            <a href="javascript:void(0)" id="btnOrder">
                <i class="fa-solid fa-ticket"></i>
                BELI TIKET
            </a>
    </div>
</div>


@endsection
@push('script')
    <script>
        let selectedScheduleId = null;
        let selectedHourIndex = null;
        let lastClicked = null;

        function selectedHour(scheduleId, hourIndex, el) {
            selectedScheduleId = scheduleId;
            selectedHourIndex = hourIndex;

            if (lastClicked) {
                lastClicked.style.backgroundColor = "";
                lastClicked.style.color = "";
                lastClicked.style.borderColor = "";
            }

            // ubah warna kotak yang di klik
            // el di ambil dari parameter fungsi, dengan nilai argumen this di HTML nya
            el.style.backgroundColor = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";

            lastClicked = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            // hapus class (claslist.remove)
            wrapBtn.classList.remove("bg-light");
            wrapBtn.style.backgroundColor = '#112646';
            // memanggil route di web.php di js
            // .replace() mengganti/mengisi path dinamis {scheduleId} di web.php
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
            .replace(':scheduleId', scheduleId).replace(':hourId', hourIndex);
            let btnOrder = document.querySelector("#btnOrder");
            btnOrder.href = url;
            btnOrder.style.color = "white";
        }
    </script>
@endpush
