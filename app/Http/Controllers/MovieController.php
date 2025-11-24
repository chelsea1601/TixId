<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }
    public function chart() {
        $filmActive = Movie::where('actived', 1)->count();
        $filmNonActive = Movie::where('actived', 0)->count();
        $data = [$filmActive,$filmNonActive];
        return  response()->json([
            'data' => $data
        ]);
    }

    public function datatables() {
        // DataTables::of($movies) => mengambil data dari query model movie, keseluruhan field
        // addColumn -> menambahkan column yang bukan bagian dari field movies, biasanya digunakan untuk button atau field yang akan diolah/manipulasi
        // addIndexColumn -> mengambil index data, mulai dari 1
        $movies = Movie::query();
        return DataTables::of($movies)->addIndexColumn()->addColumn('poster_img', function($movie){
            $url = asset('storage/'. $movie->poster);
            return '<img src="'. $url .'" width="150">';
        })
        ->addColumn('actived_badge', function($movie){
            if ($movie->actived){
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Non Aktif</span>';
            }
        })
        ->addColumn('action', function($movie){
            $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal('. json_encode($movie) .')\'>Detail</button>';
            $btnEdit = '<a href="' .route('admin.movies.edit', $movie->id). '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' .route('admin.movies.delete', $movie->id). '" method="post">
                                ' .@csrf_field() . method_field('DELETE'). '
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>';
            $btnNonAktif = '';
            $btnAktif = '';
            if ($movie->actived) {
                $btnNonAktif = '<form action="' .route('admin.movies.deactive', $movie->id). '" method="POST">
                                ' .@csrf_field() . method_field('PUT'). '
                                <button type="submit" class="btn btn-warning">Non-Aktif Film</button>
                            </form>';
            } else {
                $btnAktif = '<form action="' .route('admin.movies.active', $movie->id). '" method="POST">
                                ' .@csrf_field() . method_field('PUT'). '
                                <button type="submit" class="btn btn-success">Aktifkan Film</button>
                            </form>';
            }

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . $btnAktif .'</div>';
        })->rawColumns(['poster_img', 'actived_badge', 'action'])->make(true);
        // rawColumns -> mendaftarkan column yang baru dibuat pada addColumn
    }

    public function home(){
        // where('field', 'operator', 'value') : mencari data
        // operator : = / < / <= / > / >= / <> / !=
        // orderBy('field', 'ASC/DESC') mengurutkan data
        // ASC : a - z, 0 - 9, terlama-terbaru, DESC : 9-0, terbaru-terlama
        // limit (angka) : mengambil hanya beberapa data
        // get() : ambil hasil proses filter
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'ASC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function deactive($id){
        Movie::where('id',$id)->update(['actived' => 0]);
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil menonaktifkan film');
    }

    public function active($id){
        Movie::where('id', $id)->update(['actived' => 1]);
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengaktifkan film');
    }

    public function homeMovies(Request $request){
        // ambil $request dari input search
        $nameMovie = $request->search_movie;
        // cek jika input name="search_movie" tidak kosong
        if ($nameMovie != ""){
            // like : mencari data yang mengandung teks tertentu
            // % didepan : mencari kata belakang , % dibelakang : mencari kata di depan % depanbelakang : mencari data depan tengah belakang
            $movies = Movie::where('title', 'LIKE', '%'.$nameMovie.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }

    public function movieSchedule($movie_id, Request $request){
        $sortPrice = $request->sort_price;

        if ($sortPrice) {
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function($q)
            use($sortPrice) {
                // karna mau mengurutkan price, price di schedules, schedules itu ada di relasi jd gunakan fungsi anonim
                // $q : query eloquent, mewakilkan model relasi (model schedule)
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }

        $sortAlfabet = $request->sort_alfabet;

        if ($sortAlfabet == 'ASC') {
            // sort_alfabet akan mengurutkan dari name yang ada di cinema, pada $movie cinema ada di relasi 'schedules.cinema'
            // posisi cinema sebagai relasi kedua. gunakan collection $movie untuk melakukan filter di relasi ke dua
             $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name;
             })->values();
        } elseif ($sortAlfabet == 'DESC') {
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;
            })->values();
        }
        // ambil data movie bersama schedule dan cinema
        // karena cinema adanya relasi dengan schedule bukan movie, jadi gunakan schedules.cinema
        // schehref="?sort_price=ASC"dules : mengambil relasi schedules
        // schedules.cinema : ambil relasi cinema dari schedules
        // first() : karna mau ambil film
        return view('schedule.detail', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

       $request -> validate([
        'title' => 'required',
        'duration' => 'required',
        'genre' => 'required',
        'director' => 'required',
        'age_rating' => 'required',
        'poster' => 'required|mimes:jpg,png,svg,webp,jpeg',
        'description' => 'required|min:10'
       ],[
        'title.required' => 'Judul Wajib Diisi',
        'duration.required' => 'Durasi Wajib Diisi',
        'genre.required' => 'Genre Wajib Diisi',
        'director.required' => 'Sutradara Wajib Diisi',
        'age_rating.required' => 'Minimal Usia Wajib Diisi',
        'poster.required' => 'Poster Wajib Diisi',
        'poster.mimes' => 'Poster Harus Berupa JPG, PNG, SVG, WEBP, JPEG',
        'description.required' => 'Sinopsis Wajib Diisi',
        'description.min' => "Sinopsis Minimal 10 Karakter"
       ]);
    //    ambil file dari input : $request -> file ('name_input')
       $poster = $request->file('poster');
    //    buat nama baru untuk file nya
    //    format file baru yang diharapkan : <acak>-poster.jpg
    //    getClientOriginalExtension() : mengambil esktensi file yang diupload
       $namaFile = Str::random(10) . "-poster." . $poster->getClientOriginalExtension();
    //    simpan file ke folder storage : storeAs("namasubfolder", namafile, "visibility")
       $path = $poster->storeAs("poster", $namaFile, "public");
       $createData = Movie::create([
        'title' => $request->title,
        'duration' => $request->duration,
        'genre' => $request->genre,
        'director' => $request->director,
        'age_rating' => $request->age_rating,
        // poster diisi dengan hasil sotreAs(), Hasil penyimpanan file di storage sebelumnya
        'poster' => $path,
        'description' => $request->description,
        'actived' => 1
       ]);
       if ($createData){
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil! Menambahkan Data');
       } else {
        return redirect()->back()->with('error', 'Gagal! Membuat Data');
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //(Request $request, $id)  : Request $request (ambil data form), $id ambil parameter placeholder {id}
        $request -> validate([
        'title' => 'required',
        'duration' => 'required',
        'genre' => 'required',
        'director' => 'required',
        'age_rating' => 'required',
        'poster' => 'required|mimes:jpg,png,svg,webp,jpeg',
        'description' => 'required|min:10'
       ],[
        'title.required' => 'Judul Wajib Diisi',
        'duration.required' => 'Durasi Wajib Diisi',
        'genre.required' => 'Genre Wajib Diisi',
        'director.required' => 'Sutradara Wajib Diisi',
        'age_rating.required' => 'Minimal Usia Wajib Diisi',
        'poster.required' => 'Poster Wajib Diisi',
        'poster.mimes' => 'Poster Harus Berupa JPG, PNG, SVG, WEBP, JPEG',
        'description.required' => 'Sinopsis Wajib Diisi',
        'description.min' => "Sinopsis Minimal 10 Karakter"
       ]);

       $movie = Movie::find($id);

       if($request->hasFile('poster')){
            $filePath = storage_path('app/public'. $movie->poster);
            if (file_exists($filePath)){
                unlink($filePath);
            }
            $file = $request->file('poster');
            $fileName = 'poster-' . Str::random(10) . '.'.
            $file->getClientOriginalExtension();
            $path = $file->storeAs('poster', $fileName, 'public');
       }

       $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $request->hasFile('poster') ? $path : $movie->poster,
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($updateData){
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil! mengubah data');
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
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak Dapat Menghapus Data Bioskop!
            Data Tertaut Dengan Jadwal Tayang');
        }

        Movie::where('id', $id)->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $movieTrash = Movie::select('id', 'poster', 'title')->onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id) {
        $movie = Movie::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $movie = Movie::onlyTrashed()->find($id);
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)){
            Storage::disk( 'public')->delete($movie->poster);
        }

        if ($movie) {
            $movie->forceDelete();
            return redirect()->back()->with('success', 'jadwal berhasil dihapus seutuhnya!');
        } else {
            return redirect()-back()-with('error', 'Film Tidak ditemukan di trash');
        }
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-film.xlsx";
        // proses download
        return Excel::download(new MovieExport, $fileName);
    }
}
