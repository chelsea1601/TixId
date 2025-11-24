@extends('templates.app')

@section('content')
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error')}}</div>
        @endif
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.movies.create')}}" class="btn btn-success">
                Tambah Data
            </a>
        </div>
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered" id="moviesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>poster</th>
                    <th>Judul FIlm</th>
                    <th>Status Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
            {{-- @foreach ($movies as $index => $item)
                <tr class="align-middle">
                    <th>{{ $index+1}}</th>
                    <th><img src="{{asset('storage/'. $item ['poster'])}}" alt="" style="width: 150px; height: auto;"></th>
                    <th>{{ $item['title']}}</th>
                    <th>
                        @if ($item['actived']==1)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non Aktif</span>
                        @endif
                    </th>
                    <th>
                        <div class="d-flex">
                            <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>
                            <a href="{{ route('admin.movies.edit', ['id' => $item['id']])}}" class="btn btn-primary me-2">Edit</a>
                            <form action="{{ route('admin.movies.delete', ['id' => $item['id']]) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger me-2">Hapus</button>
                            </form>
                            @if ($item['actived'] == 1)
                            <form action="{{ route('admin.movies.deactive', ['id' => $item['id']])}}" method="POST">
                                @method('PUT')
                                @csrf
                                <button class="btn btn-warning">Non-Aktif Film</button>
                            </form>
                            @else
                            <form action="{{ route('admin.movies.active', ['id' => $item['id']])}}" method="POST">
                                @method('PUT')
                                @csrf
                                <button class="btn btn-success">Aktifkan Film</button>
                            </form>
                            @endif
                        </div>
                    </th>
                </tr>
            @endforeach --}}
        </table>

        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalDetailBody">
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
        </div>
    </div>
@endsection

{{-- mengisi stack --}}
@push('script')
    <script>

        $(function (){
            $('#moviesTable').DataTable({
                processing: true,
                // data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                // routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.movies.datatables') }}",
                // urutan column (td), pastikan urutan sesuai th
                // data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field dari model fillable
                columns: [
                    { data: 'DT_RowIndex', name:'DT_RowIndex', orderable:false, searchable: false},
                    { data: 'poster_img', name:'poster_img', orderable:false, searchable: false},
                    { data: 'title', name:'title', orderable:true, searchable: true},
                    { data: 'actived_badge', name:'actived_badge', orderable:false, searchable: false},
                    { data: 'action', name:'action', orderable:false, searchable: false},
                ]
            })
        })


        function showModal(item){
            // console.log(item)
            // pengambilan gambar di public
            let image = "{{ asset('storage/') }}" + "/" + item.poster;
            // membuat konten yang akan ditambahkan
            // backlip (diatas tab) : menulis string lebih dari 1 baris
            let content =`
                <img src="${image}" width="120" class="d-block mx-auto my-3">
                <ul>
                    <li>Judul : ${item.title}</li>
                    <li>Durasi : ${item.duration}</li>
                    <li>Genre : ${item.genre}</li>
                    <li>Sutradara : ${item.director}</li>
                    <li>Usia Minimal : <span class="badge badge-danger">${item.age_rating}</span></li>
                    <li>Sinopsis : ${item.description}</li>
                </ul>
            `;
                // mengambil element html yang akan disimpan di konten di atas : document.querySelector()
                let modalDetailBody = document.querySelector("#modalDetailBody");
                // isi html diatas ke id = "modalDetailBody"
                modalDetailBody.innerHTML = content;
                let modalDetail = document.querySelector("#modalDetail");
                // munculkan modal bootstrap
                new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush
