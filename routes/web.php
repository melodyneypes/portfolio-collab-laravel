<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Motto;

Route::get('/neypes-motto', [Motto::class,'neypesMotto']);
Route::get('/neypes-about', [Motto::class, 'neypesAbout']);
Route::get('/neypes-educ', [Motto::class, 'neypesEduc']);
Route::get('/neypes-skill', [Motto::class, 'neypesSkill']);
Route::get('/neypes', [Motto::class, 'neypes']);

Route::get('/casipit-motto', [Motto::class,'casipitMotto']);
Route::get('/casipit-about', [Motto::class, 'casipitAbout']);
Route::get('/casipit-educ', [Motto::class, 'casipitEduc']);
Route::get('/casipit-skill', [Motto::class, 'casipitSkill']);
Route::get('/casipit', [Motto::class, 'casipit']);

Route::get('/', [Motto::class, 'welcome']);
