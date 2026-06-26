<?php

namespace App\Providers;

use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Services\StockTransactionService;
use App\Services\IncomingTransaction;
use App\Services\OutgoingTransaction;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Inject IncomingTransaction when resolving BarangMasukController
        $this->app->when(BarangMasukController::class)
            ->needs(StockTransactionService::class)
            ->give(fn() => new StockTransactionService(new IncomingTransaction()));

        // Inject OutgoingTransaction when resolving BarangKeluarController
        $this->app->when(BarangKeluarController::class)
            ->needs(StockTransactionService::class)
            ->give(fn() => new StockTransactionService(new OutgoingTransaction()));
    }

    public function boot(): void
    {
        // Max 5 login attempts per minute per employee ID + IP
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
