@extends('templates.app')

@section('content')
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promos.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promos.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered" id="promosTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Promo</th>
                    <th>Total Potongan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            {{-- @foreach ($promos as $index => $item)
                <tr>
                    <th>{{ $index+1}}</th>
                    <th>{{ $item['promo_code']}}</th>
                    <th>
                        @if ($item['type'] == 'percent')
                        <span>{{$item['discount']}}%</span>
                        @else
                        <span>Rp.{{ number_format($item['discount'], 0, ',', '.') }}</span>
                        @endif
                    </th>
                    <th class="d-flex">
                        <a href="{{ route('staff.promos.edit', ['id' => $item['id']]) }}" class="btn btn-secondary me-3">Edit</a>
                        <form action="{{ route('staff.promos.delete', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach --}}
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function (){
            $('#promosTable').DataTable({
                processing: true,
                // data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                // routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('staff.promos.datatables') }}",
                // urutan column (td), pastikan urutan sesuai th
                // data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field dari model fillable
                columns: [
                    { data: 'DT_RowIndex', name:'DT_RowIndex', orderable:false, searchable: false},
                    { data: 'promo_code', name:'promo_code', orderable:true, searchable: true},
                    { data: 'promo_type', name:'promo_type', orderable:false, searchable: false},
                    { data: 'action', name:'action', orderable:false, searchable: false},
                ]
            })
        })
</script>
@endpush
