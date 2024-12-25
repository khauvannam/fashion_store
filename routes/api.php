<?php

use App\Http\Controllers\Ckeditor5Controller;
use Illuminate\Support\Facades\Route;


Route::post('ckeditor-temp-upload', [Ckeditor5Controller::class, 'uploadTmp']);
