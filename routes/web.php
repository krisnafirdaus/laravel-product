<?php

use App\Http\Controllers\LatihanController;
use Illuminate\Support\Facades\Route;


// Route::get('/sapain', function () {
//     return 'Halo';
// });

// Route::get('/json', function () {
//     return response()->json([
//         'status' => 'ok'
//     ]);
// });

// Route::get('/maintenance', function () {
//     return redirect('/');
// });

// Route::get('/user/{id}', function ($id) {
//     return 'User ' . $id;
// });

// Route::get('/user/{id}/{name}', function ($id, $name) {
//     return 'User ' . $id . $name ;
// });

// Route::get('/users/{umur?}', function ($umur = 10){
//     return 'Umur ' . $umur;
// });

// Route::get('/productsi', function () {
//     return 'products';
// })->name('products.index');


// Route::controller(ProductController::class)->group(function() {
//     Route::get('/products', 'index');
//     Route::get('/products/{id}', 'show');
//     Route::post('/products', 'store');
//     Route::put('/products/{id}', 'update');
// });

// Route::prefix('admin')->group(function() {
//     Route::get('/dashboard', function () {
//         return 'admin dashboard';
//     });

//     Route::get('/user', function () {
//         return 'admin user';
//     });
// });

// // middleware untuk user itu harus login dulu
// Route::middleware(['auth'])->group(function() {
//     Route::get('/dashboard', function () {
//         return 'admin dashboard';
//     });
// });

// //nested api
// Route::prefix('api')->group(function(){
//     Route::prefix('admin')->group(function() {
//         Route::get('/dashboard', function () {
//             return 'admin dashboard';
//         });

//         Route::get('/user', function () {
//             return 'admin user';
//         });
//     });
// });

// Route::post('/sapa', return view('sapaan'));

// Route::delete('/sapain', return view('sapaan'));