<?php

namespace App\Providers;

use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Services\StockTransactionService;
use App\Services\TransaksiMasuk;
use App\Services\TransaksiKeluar;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Saat BarangMasukController di-resolve → injeksikan TransaksiMasuk
        $this->app->when(BarangMasukController::class)
            ->needs(StockTransactionService::class)
            ->give(fn() => new StockTransactionService(new TransaksiMasuk()));

        // Saat BarangKeluarController di-resolve → injeksikan TransaksiKeluar
        $this->app->when(BarangKeluarController::class)
            ->needs(StockTransactionService::class)
            ->give(fn() => new StockTransactionService(new TransaksiKeluar()));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Rate limiter login: max 5 percobaan per menit per (id_pegawai + IP)
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->input('id_pegawai', '') . '|' . $request->ip())
                ->response(function () {
                    return back()
                        ->withErrors(['id_pegawai' => 'Too many login attempts. Please try again in a minute.'])
                        ->withInput(request()->only('id_pegawai'));
                });
        });
    }
}