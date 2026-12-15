<?php

namespace App\Providers\Fitur;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/** FITUR 5: Akun Pengunjung */
class AkunServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('akun', fn (Request $r) => Limit::perMinute(5)->by('akun|'.$r->ip().'|'.strtolower((string) $r->input('email'))));

        // Pesanan tiket dan keluhan yang dibuat pengunjung yang sedang masuk otomatis tercatat
        // sebagai miliknya, sehingga muncul di halaman Akun Saya. File fitur lain tidak perlu diubah.
        foreach (['App\\Models\\TicketOrder', 'App\\Models\\Complaint'] as $model) {
            if (class_exists($model)) {
                $model::creating(function (Model $record) {
                    $user = Auth::guard('web')->user();
                    if ($user && ! $user->isAdmin() && $record->getAttribute('user_id') === null
                        && Schema::hasColumn($record->getTable(), 'user_id')) {
                        $record->forceFill(['user_id' => $user->id]);
                    }
                });
            }
        }
    }
}
