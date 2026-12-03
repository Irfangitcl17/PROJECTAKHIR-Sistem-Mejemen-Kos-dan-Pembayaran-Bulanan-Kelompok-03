<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Jadwal Otomatis KosHaven
|--------------------------------------------------------------------------
*/

// Menerbitkan tagihan bulanan setiap tanggal 25 pukul 01.00.
Schedule::command('tagihan:terbitkan')
    ->monthlyOn(25, '01:00')
    ->withoutOverlapping();

// Memperbarui denda keterlambatan setiap hari pukul 01.10.
Schedule::command('tagihan:perbarui-denda')
    ->dailyAt('01:10')
    ->withoutOverlapping();

// Mengirim pengingat tagihan setiap hari pukul 08.00.
Schedule::command('koshaven:send-tagihan-reminders')
    ->dailyAt('08:00')
    ->withoutOverlapping();
