<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'index'])->name('home');

// توليد البطاقة بالذكاء الاصطناعي — محدود: 5 مرات بالدقيقة لكل جهاز (يحمي التكلفة)
Route::post('/ticket', [TicketController::class, 'generate'])
    ->middleware('throttle:5,1')
    ->name('ticket.generate');

Route::post('/gif', [TicketController::class, 'upload'])->middleware('throttle:10,1')->name('ticket.upload');
Route::get('/og-ticket.png', fn (\Illuminate\Http\Request $r) => response(\App\Support\OgTicket::png(mb_substr((string) $r->query('name', ''), 0, 32) ?: null), 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'public, max-age=86400']))->name('og.ticket');
Route::get('/m/{file}', [TicketController::class, 'media'])->name('ticket.media');
Route::get('/t/{id}', [TicketController::class, 'saved'])->name('ticket.saved');
Route::get('/ticket', [TicketController::class, 'show'])->name('ticket.show');
