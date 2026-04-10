<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Aspirasi;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Custom route model binding for non-standard primary keys
        Route::bind('siswa', fn($value) => Siswa::where('nis', $value)->firstOrFail());
        Route::bind('kategori', fn($value) => Kategori::where('id_kategori', $value)->firstOrFail());
        Route::bind('aspirasi', fn($value) => Aspirasi::where('id_pelaporan', $value)->firstOrFail());
    }
}
