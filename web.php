<?php
// filepath: routes/web.php
Route::get('/admin', [AdminController::class, 'index'])->name('admin');