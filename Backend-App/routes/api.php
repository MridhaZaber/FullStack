<?php

use App\Http\Controllers\Backend\AboutPageController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\GatewayController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


///Slider Api////

Route::get('/sliders',[SliderController::class,'ApiAllSlider']);
///Services Api////

Route::get('/services',[ServiceController::class,'AllServices']);
Route::get('/service/{slug}', [ServiceController::class, 'ShowService']);

///GatewayOne Api////
Route::get('/gatewayone',[GatewayController::class,'ApiGatewayOne']);
Route::get('/gatewaytwo',[GatewayController::class,'ApiGatewayTwo']);

//Testimonial Api

Route::get('/gettestimoial',[TestimonialController::class,'ApiTestimonial']);
//Blog Category  Api

Route::get('/blogcat',[BlogController::class,'ApiBlogCat']);

//Blog Post  Api

Route::get('/allblog',[BlogController::class,'ApiAllBlog']);
Route::get('/allblog/{slug}',[BlogController::class,'ApiAllBlogSlug']);

// Api sitesetting
Route::get('/sitesetting',[SettingController::class,'ApiSiteSetting']);


//Aboutus Api
Route::get('/aboutpage',[AboutPageController::class,'ApiAboutPage']);
