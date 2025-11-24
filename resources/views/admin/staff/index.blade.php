@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.staffs.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.staffs.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.staffs.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Admin & Staff)</h5>
        <table class="table table-bordered" id="staffTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody></tbody>
            {{-- @foreach ($staffs as $index => $item)
                <tr>
                    <th>{{ $index+1}}</th>
                    <th>{{ $item['name']}}</th>
                    <th>{{ $item['email']}}</th>
                    <th>@if ($item['role'] == 'admin')
                        <span class="badge badge-success">{{$item['role']}}</span>
                        @else($item['role'] == 'staff')
                        <span class="badge badge-danger">{{$item['role']}}</span>
                    @endif</th>
                    <th class="d-flex">
                        <a href="{{ route('admin.staffs.edit', ['id' => $item['id']]) }}" class="btn btn-secondary me-3">Edit</a>
                        <form action="{{ route('admin.staffs.delete', ['id' => $item['id']]) }}" method="post">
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
            $('#staffTable').DataTable({
                processing: true,
                // data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                // routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.staffs.datatables') }}",
                // urutan column (td), pastikan urutan sesuai th
                // data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field dari model fillable
                columns: [
                    { data: 'DT_RowIndex', name:'DT_RowIndex', orderable:false, searchable: false},
                    { data: 'name', name:'name', orderable:true, searchable: true},
                    { data: 'email', name:'email', orderable:false, searchable: false},
                    { data: 'role_badge', name:'role', orderable:true, searchable: true},
                    { data: 'action', name:'action', orderable:false, searchable: false},
                ]
            })
        })
</script>
@endpush
