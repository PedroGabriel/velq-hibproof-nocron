<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\LoadTestController;
use Illuminate\Support\Facades\Route;

// The live guestbook: post + list messages (DB), attach an image (Files/R2),
// dispatch async processing (Queue), and broadcast each post live (WebSockets).
Route::get('/', [GuestbookController::class, 'index'])->name('guestbook');
Route::post('/messages', [GuestbookController::class, 'store'])->name('messages.store');

// Minimal session auth (signup sends a welcome email over SMTP/mailpit).
Route::get('/auth', [AuthController::class, 'show'])->name('auth');
Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Epic 10 load-test harness ONLY (crossbox/loadtest-quota-cgroup.sh).
// /loadtest/burn?ms=N    -> busy-loop burning CPU for N ms (self-bounded, cap 60000)
// /loadtest/iowrite?mb=M -> write+fsync M MiB to a temp file on /data then delete it
//                           (self-bounded, cap 600, default 500)
// These drive real CPU/IO pressure so the per-DO cgroup caps can be proven on the box.
// They do not exist in a real app; remove them if the example-app ships beyond Epic 10.
Route::get('/loadtest/burn', [LoadTestController::class, 'burn'])->name('loadtest.burn');
Route::get('/loadtest/iowrite', [LoadTestController::class, 'iowrite'])->name('loadtest.iowrite');
