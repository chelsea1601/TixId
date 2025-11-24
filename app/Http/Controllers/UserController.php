<?php

namespace App\Http\Controllers;

use Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $staffs = User::whereIn('role', ['admin', 'staff'])->get();
    //    $staffs = User::all();
       return view('admin.staff.index', compact('staffs'));
    }

    public function datatables() {
        $users = User::query()->whereIn('role', ['admin', 'staff']);
        return DataTables::of($users)->addIndexColumn()
        ->addColumn('role_badge', function($user) {
            if ($user->role == 'admin') {
                return '<span class="badge badge-success">'. $user->role .'</span>';
            } elseif ($user->role == 'staff') {
                return '<span class="badge badge-danger">'. $user->role .'</span>';
            }
        })
        ->addColumn('action', function($user){
            $btnEdit = '<a href="' .route('admin.staffs.edit', $user->id). '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' .route('admin.staffs.delete', $user->id). '" method="post">
                                ' .@csrf_field() . method_field('DELETE'). '
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete .'</div>';
        })->rawColumns(['role_badge','action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function register(Request $request) //Request $request untuk mengambil, memvalidasi,
    // dan memanipulasi semua data dari http yang masuk
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name'=> 'required|min:3',
            'email'=> 'required|email:dns',
            'password'=> 'required|min:8',
        ],[
            'first_name.required' => 'First name wajib diisi',
            'first_name.min'=> 'Wajib minimal 3 karakter',
            'last_name.required'=> 'Last name wajib diisi',
            'last_name.min'=> 'Wajib minimal 3 karakter',
            'email.required'=> 'Email wajib diisi',
            'email.email'=> 'Emal tidak valid',
            'password.required'=> 'Password wajib diisi',
            'password.min'=> 'Wajib minimal 8 karakter',
        ]);

        $createData = User::create([
            'name' => $request->first_name. ' '.$request->last_name,
            'email'=> $request->email,
            'password' => Hash::make( $request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success','Berhasil !');
        }else{
            return redirect()->route('login')->with('fail','Gagal Memproses Data !, silahkan coba lagi !');
        }

    }

    public function authentication(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ],[
            'email.required' => 'Email harus di isi',
            'password.required' => 'Password harus di isi'
        ]);
        //data yang akan digunakan untuk verifikasi
        $data = $request->only(['email', 'password']);
        //Auth::attempt()-> mencocokan data (email-pw / username-pw)
        if (Auth::attempt($data)){
            if (Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
            } elseif (Auth::user()->role == 'staff'){
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login!');
            }
            else {
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
        } else{
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password sesuai');
        }
    }

    public function create(){
        return view('admin.staff.create');
    }

    public function logout(){
        //logout()-> menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda telah logout! silahkan login kembali untuk akses lengkap');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request -> validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
            'role' => 'required',
        ],[
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Wajib minimal 8 karakter',
            'role.required' => 'role wajib diisi'
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make( $request->password),
            'role' => $request->role
        ]);
        if ($createData){
            return redirect()->route('admin.staffs.index')->with('success', 'Berhasil membuat data baru!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Cinema::find() => mencari data di route edit cuman 1
        $staff = User::find($id);
        // dd() => cek data
        // dd($user->toArray());

        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request ->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:8',
        ],[
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email Wajib diisi',
            'email.email' => 'email tidak valid',
            'password.min' => 'Minimal 8 karakter',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')){
            $data['password'] = Hash::make($request->password);
        }

        //where('id','$id') -> sebelum diupdate wajib cari datanya. untuk mencarinya salah satunya dengan where
        //format -> where('field_di_fillable', $sumberData)
        $updateData = User::where('id', $id)->update($data);
        if ($updateData){
            return redirect()->route('admin.staffs.index')->with('success', 'Berhasil! mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.staffs.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $staffTrash = User::select('id', 'name', 'email', 'role')->onlyTrashed()->get();
        return view('admin.staff.trash', compact('staffTrash'));
    }

    public function restore($id) {
        $staff = User::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $staff->restore();
        return redirect()->route('admin.staffs.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $staff = User::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $staff->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

     public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-User.xlsx";
        // proses download
        return Excel::download(new UserExport, $fileName);
    }
}
