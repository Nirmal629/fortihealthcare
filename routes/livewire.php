<?php

use Livewire\Livewire;
use Illuminate\Support\Facades\Route;

// Register root-relative Livewire endpoints; Laravel strips any subdirectory base URL automatically
// on incoming requests, and AppServiceProvider prefixes client script/update URIs when needed.
Livewire::setScriptRoute(function ($handle) {
  return Route::get('/livewire/livewire.js', $handle);
});

Livewire::setUpdateRoute(function ($handle) {
  return Route::post('/livewire/update', $handle);
});
