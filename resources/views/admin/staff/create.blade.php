@extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Buat Data Staff</h5>
        <form method="POST" action="{{route('admin.staffs.store')}}">
            @csrf
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid
                @enderror">
            </div>
            @error('email')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid
                @enderror">
            </div>
            @error('password')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <div class="mb-3">
                <label for="Password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid
                @enderror">
            </div>
            <div class="col">
                <label for="role" class="form-label">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="" disabled selected>Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                    <option value="user">User</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
