<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome' , 
    $data = [
        "data1" => "1560",
        "data2" => "100",
        "data3" => "45",
        "data4" => 5
]);
});

Route::get('/news', function () {
    return view('news' , 
        $data = [
        "berita1" => "Duta Safety Riding SMKN 4 Tasikmalaya",
        "berita2" => "Kapolsek Cibeureum Berikan Penyuluhan",
        "berita3" => "Para duta safety riding dan pembina ekstrakulikuler Safety Riding SMKN 4 Tasikmalaya",
        "berita4" => "Upacara Hari Pendidikan Nasional di SMKN 4 Tasikmalaya",
]);
});

Route::get('/profil', function () {
    return view('profil');
});
Route::get('/galery', function () {
    return view('galery');
});
Route::get('/eskul', function () {
    return view('eskul');
});
