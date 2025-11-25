<?php 
use Illuminate\Support\Facades\Route;
Route :: get('/user', function() {
    return config('config.test');
}) ;