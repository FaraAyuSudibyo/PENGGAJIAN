<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role',['admin', 'karyawan'])->get();
        // compact()->mengirim data ke blade, nama compact sama dengan nama variable
        return view('admin.user.index', compact('users'));
    }


    public function register(Request $request)
    // request untuk mengambil, memvalidasi, dan memanipulasi semua data dari HTTP yang masuk
    {
        $request->validate([
            'first_name'=>'required|min:3',
            'last_name'=>'required|min:3',
            'email'=>'required|email:dns',
            'password'=>'required|min:8'
        ],[
            'first_name.required'=>'First name wajib diisi',
            'first_name.min'=>'first name minimal 3 karakter',
            'last_name.required'=>'Last name wajib diisi',
            'last_name.min'=>'last name minimal 3 karakter',
            'email.required'=>'Email wajib diisi',
            'password.required'=> 'Password wajib diisi',
            'password.min'=>'Password minimal 8 karakter',


        ]);

        $createData = User::create([
            'name'=>$request->first_name . '' . $request->last_name,
            'email'=>$request->email,
            'password'=> Hash::make($request->password),
            'role' => 'karyawan'
        ]);

        if($createData){
            return redirect()->Route('login')->with('success','Berhasil membuat akun, silahkan login!');
        } else {
            return redirect()->Route('signup')->with('failed', 'Gagal memproses data!, silahkan coba lagi!');
        }
    }

    public function authentication(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'email harus diisi',
            'password.required' => 'password harus diisi'

        ]);
        // tentukan data yg akan digunakan untuk verifikasi
        // mengambil data
        $data = $request->only(['email', 'password']);
        // auth::ettempt()-> emncocokan data email pw/user pw
        // attempt untuk mencocokan
        if (Auth::attempt($data)){
            // jika email pw cock
            if(Auth::user()->role == 'admin'){
                // dicek lagi terkait role nya, kalo admin ke dashboard
                return redirect()->route('admin.dashboard')->with('success','Berhasil login!');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
        } else{
            return redirect()->back()->with('error', 'Gagal! pastikan email dan password benar');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda telah logout! Silahkan
        login kembali untuk akses lengkap');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ],[
            'name.required' => 'Nama harus diisi',
            'email.unique' => 'Email sudah digunakan',
            'password.min' => 'Password harus diisi minimal 8 karakter',
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::Make($request->password),
            'role' => 'karyawan'
        ]);
        if ($createData){
            return redirect()->route('admin.users.index')->with('success','Berhasil membuat data baru!');
        } else{
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(cr $cr)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //edit ($id) => $id dari {id} di route edit
        // user::find() => mencari data di table users berdasarkan id
        // find cari data di user berdasarkan data id yg dia dapat di database
        $user= User::find($id);
        // dd() => cek data sebelum proses data
        // toArray hanya memunculkan data tdk semua
        // dd($user->toArray());
        return view('admin.user.edit', compact('user'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //(Request $request,$id) : Request $request (ambil data form), $id ambil parameter placeholder {id} dari route
        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
        ]);

        // where('id',$id) -> sebelum diupdate wajib cari datanya. untuk mencari salah satunya dengan where
        // format -> where('field_di_fillable', $sumberData)
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data!');
        } else{
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil menghapus data!');
    }


    public function export()
    {
        $fileName = 'data-karyawan.xlsx';
        return Excel::download(new UserExport, $fileName);
    }


      public function trash()
    {
        // onlyTrashed()-> filter data yg sudah dihapus, delete_at Bukan NULL
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id){
        $user = User::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yg sudah dihapus (menghapus nilai tunggal paa delete_at)
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id){
        $user = User::onlyTrashed()->find($id);
        // forceDelete() -> mengahpus data secara permanen, data hilang bahkan dari databasenya
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data seutuhnya!');
    }

}
