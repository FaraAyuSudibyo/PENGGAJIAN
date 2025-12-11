<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AbsentController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalaryTransactionController;

Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/', function() {
    return view('home');
})->name('home');
//untuk halaman admin
//membuat group route dengan middleware isAdmin, route route yang hanya diakses oleh admin
// prefix memberikan pat / awalan, /admin ditulis 1x bisa dipake berkasi kali
Route::middleware(['auth','isAdmin'])->prefix('/admin')->name('admin.')->group(function() {
    Route::get('/salarys/chart', [SalaryController::class, 'chart'])->name('salarys.chart');
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('dashboard'); //admindashboard
    // admin.cinemas.index admin.cinemas.create

    // absen
    Route::prefix('/attendances')->name('attendances.')->group(function() {
        Route::get('/', [AttendanceController::class, 'index'])->name('index'); //admin.Attendances.index
        Route::get('/create', [AttendanceController::class, 'create'])->name('create');
        Route::post('/store', [AttendanceController::class, 'store'])->name('store');
        // parameter placeholder -> {id} :mencari data spesifik
        Route::get('/edit/{id}', [AttendanceController::class, 'edit'])->name('edit');
        // karena edit perlu tau data spesifik, pake id karna data unik nya ada di id
        Route::put('/update/{id}', [AttendanceController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [AttendanceController::class, 'destroy'])->name('delete');
        Route::get('/export', [AttendanceController::class, 'export'])->name('export');
        Route::get('trash',[AttendanceController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [AttendanceController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [AttendanceController::class, 'deletePermanent'])->name('delete_permanent');
    });


     // gaji
        Route::prefix('/salarys')->name('salarys.')->group(function() {
        Route::get('/', [SalaryController::class, 'index'])->name('index');
        Route::get('/create', [SalaryController::class, 'create'])->name('create');
        Route::post('/store', [SalaryController::class, 'store'])->name('store');
         // parameter placeholder -> {id} :mencari data spesifik
        Route::get('/edit/{id}', [SalaryController::class, 'edit'])->name('edit');
        // karena edit perlu tau data spesifik, pake id karna data unik nya ada di id
        Route::put('/update/{id}', [SalaryController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [SalaryController::class, 'destroy'])->name('delete');
        Route::get('/export',[SalaryController::class, 'export'])->name('export');
        Route::get('trash',[SalaryController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [SalaryController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [SalaryController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/pdf/{id}', [SalaryController::class, 'exportPdf'])->name('export_pdf');

    });

     Route::prefix('/users')->name('users.')->group(function() {
        Route::get('/', [UserController::class, 'index'])->name('index'); //admin.Users.index
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
         // parameter placeholder -> {id} :mencari data spesifik
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        // karena edit perlu tau data spesifik, pake id karna data unik nya ada di id
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('trash',[UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/{userId}/pdf', [UserController::class, 'exportPdf'])->name('export_pdf');
    });

    Route::prefix('/profils')->name('profils.')->group(function() {
        Route::get('/', [ProfilController::class, 'index'])->name('index');
        Route::put('/update/{id}', [ProfilController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ProfilController::class, 'edit'])->name('edit');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


// Route::middleware(['isStaff'])->prefix('/staff')->name('staff.')->group(function() {
//     Route::get('/dashboard', function() {
//         return view('staff.dashboard');
//     })->name('dashboard');

//     Route::prefix('/users')->name('users.')->group(function() {
//         Route::get('/', [UserController::class, 'index'])->name('index');
//     });

//     Route::prefix('/salarys')->name('salarys.')->group(function() {
//         Route::get('/', [SalaryController::class, 'index'])->name('index');
//     });

//     Route::prefix('/attendances')->name('attendances.')->group(function() {
//         Route::get('/', [AttendanceController::class, 'index'])->name('index');
//     });

//     Route::prefix('/profils')->name('profils.')->group(function() {
//         Route::get('/', [ProfilController::class, 'index'])->name('index');
//         Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('update');
//         Route::delete('/profil/hapus-foto', [ProfilController::class, 'hapusFoto'])->name('hapus-foto');
//     });
// });


Route::middleware(['isGuest'])->group(function() {
    Route::get('/login', function() {
        return view('auth.login');
    })->name('login');

    Route::get('/signup', function() {
        return view('auth.signup');
    })->name('signup');

    Route::post('/signup', [UserController::class, 'register'])->name('signup.send_data');
    Route::post('/auth', [UserController::class, 'authentication'])->name('auth');
});


Route::middleware(['auth','isUser'])->prefix('/user')->name('user.')->group(function() {
    Route::get('/dashboard', function() {
        return view('user.dashboard');
    })->name('dashboard'); //userdashboard
    // user.cinemas.index user.cinemas.create

    Route::prefix('/transactions')->name('transactions.')->group(function() {
        Route::get('/', [SalaryTransactionController::class, 'index'])->name('index');
        Route::get('/{id}', [SalaryTransactionController::class, 'show'])->name('show');
    });

    Route::prefix('/absents')->name('absents.')->group(function() {
        Route::get('/', [AbsentController::class, 'index'])->name('index');
        Route::post('/store', [AbsentController::class, 'store'])->name('store');
        Route::get('/create', [AbsentController::class, 'create'])->name('create');
        Route::post('/checkout', [AbsentController::class, 'checkout'])->name('checkout');

    });

    Route::prefix('/profils')->name('profils.')->group(function() {
        Route::get('/', [ProfilController::class, 'index'])->name('index');
        Route::put('/profil/{id}', [ProfilController::class, 'update'])->name('update');
        Route::get('/edit/{id}', [ProfilController::class, 'edit'])->name('edit');
    });
});
