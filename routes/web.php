<?php
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Sendy Prayogo',
        'kelas'=> 'TSM-00',
        'nim' => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', function () {
    $product = [
        ['Risol mayo', '10', '10.000' ],
        ['Cipung', '19', '5.000'],
        ['Sushi', '5', '15.000']
    ];

    return view('pages.product', ['product' => $product]);
});

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});
// Menampilkan detail produk
Route::get('/product/{id}', [ProductController::class, 'show']);

// Menampilkan halaman edit
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// Menyimpan perubahan produk
Route::put('/product/{id}', [ProductController::class, 'update']);

// Menghapus produk
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// Route kategori
Route::resource('/category', CategoryController::class);