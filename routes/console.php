<?php

use App\Models\Booking;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Perawatan status booking - Hafiz
|--------------------------------------------------------------------------
| Jalankan manual:   php artisan bookings:tidy
| Jalan otomatis:    lewat scheduler (lihat docs/deploy.md bagian cron)
*/
Artisan::command('bookings:tidy', function () {
    // Booking sudah lewat tanggal check-out -> selesai
    $completed = Booking::where('status', Booking::STATUS_CONFIRMED)
        ->whereDate('check_out', '<=', today())
        ->update(['status' => Booking::STATUS_COMPLETED]);

    // Booking belum dibayar lebih dari 24 jam -> dibatalkan, unit dilepas
    $expired = Booking::where('status', Booking::STATUS_PENDING)
        ->where('created_at', '<', now()->subDay())
        ->update(['status' => Booking::STATUS_CANCELLED]);

    $this->info("{$completed} booking ditandai selesai, {$expired} booking belum dibayar dibatalkan.");
})->purpose('Tandai booking selesai dan batalkan booking yang tidak dibayar dalam 24 jam');

Schedule::command('bookings:tidy')->hourly();
