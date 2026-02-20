<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Landing Page
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('welcome');

// Dashboard - Direct access for UI development
Route::get('/dashboard', function () {
    return Inertia::render('home/Dashboard'); 
})->name('dashboard');

// Add these so you can test your other pages too
Route::get('/products', function () {
    return Inertia::render('home/Products/Index'); 
})->name('products');

Route::get('/suppliers', function () {
    return Inertia::render('home/Suppliers/Index'); 
})->name('suppliers');