<?php

namespace App\Http\Controllers;

use App\Exports\CinemaExport;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;


class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //model all -> ngambil semua data di model
        $cinemas = Cinema::all();
        // compact() -> mengirim data ke blade, nama compact sama dengan nama variable
        return view('admin.cinema.index', compact('cinemas'));
    }

    public function datatables() {
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)->addIndexColumn()
        ->addColumn('action', function($cinema){
            $btnEdit = '<a href="' .route('admin.cinemas.edit', $cinema->id). '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' .route('admin.cinemas.delete', $cinema->id). '" method="post">
                                ' .@csrf_field() . method_field('DELETE'). '
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete .'</div>';
        })->rawColumns(['action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request ->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop Harus diisi',
            'location.required' => 'lokasi harus diisi',
            'location.min' => 'lokasi harus diisi minimal 8 karakter',
        ]);

        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data baru!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)//edit($id) => $id dari {id} di route edit
    {
        // Cinema::find() => mencari data di route edit cuman 1
        $cinema = Cinema::find($id);
        // dd() => cek data
        // dd($cinema->toArray());

        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //(Request $request, $id)  : Request $request (ambil data form), $id ambil parameter placeholder {id}
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop Harus Diisi',
            'location.required' => 'Lokasi Bioskop Harus Diisi',
            'location.min' => 'Lokasi Bioskok Harus Diisi Minimal 10 Karakter',
        ]);
        //where('id','$id') -> sebelum diupdate wajib cari datanya. untuk mencarinya salah satunya dengan where
        //format -> where('field_di_fillable', $sumberData)
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($updateData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil! mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // count() : menghitung jumlah data yang didapat
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak Dapat Menghapus Data Bioskop!
            Data Tertaut Dengan Jadwal Tayang');
        }


        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $cinemaTrash = Cinema::select('id', 'name', 'location')->onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id) {
        $cinema = Cinema::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $cinema = Cinema::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $cinema->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Bioskop.xlsx";
        // proses download
        return Excel::download(new CinemaExport, $fileName);
    }

    public function cinemaList() {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namarelasi', function($q) {..} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi optional)
        // whereHas('namarelasi -> Movie::whereHas('schedules) mengambil data film hanya yang memiliki relasi (memiliki data) shedules
        // whereHas ('namarelasi, function($q) {..}) -> Schedule::whereHas('movie', function($q) {$q->where('actived', 1)}) mengambil data schedulehanya yang meiliki data
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
