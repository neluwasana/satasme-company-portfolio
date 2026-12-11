<?php

// ==========================================================================
// WEB ROUTES
// ==========================================================================

// Import Laravel's Route facade for registering HTTP web routes
use Illuminate\Support\Facades\Route;

// Serve the main SATASME portfolio landing page at the root URL ('/')
Route::get('/', function () {
    // Render resources/views/welcome.blade.php
    return view('welcome');
});
