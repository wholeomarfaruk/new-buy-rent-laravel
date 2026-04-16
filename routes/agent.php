<?php

use App\Http\Controllers\Agent\LocationController;
use App\Http\Controllers\Agent\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\ListingController;
use App\Http\Controllers\Agent\DashboardController;
use App\Http\Controllers\Agent\EnquiriesController;


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/recent-listings/fetch/{filter}', [DashboardController::class, 'fetch'])->name('recent.listings.fetch');

//Properties Listings
Route::get('/listings', [ListingController::class, 'index'])->name('listings');
Route::post('/listings/fetch/{filter}', [ListingController::class, 'fetch'])->name('listings.fetch');
Route::get('/listing/add', [ListingController::class, 'create'])->name('listing.add');
Route::post('/listing/store', [ListingController::class, 'store'])->name('listing.store');
Route::post('/listing/image', [ListingController::class, 'storeImage'])->name('listing.image.store');
Route::get('/listing/{id}', [ListingController::class, 'edit'])->name('listing.edit');
Route::put('/listing/{id}', [ListingController::class, 'update'])->name('listing.update');
Route::delete('/listings/delete', [ListingController::class, 'destroy'])->name('listings.destroy');
Route::delete('/listing/{id}', [ListingController::class, 'singleDelete'])->name('listing.destroy');


// Enquiries
Route::get('/enquiries', [EnquiriesController::class, 'index'])->name('enquiries');
Route::post('/enquiries/fetch', [EnquiriesController::class, 'fetch'])->name('enquiries.fetch');
Route::get('/enquiries/{id}', [EnquiriesController::class, 'show'])->name('enquiry.show');
Route::get('/enquiries/{id}/delete', [EnquiriesController::class, 'destroy'])->name('enquiry.delete');
Route::post('/enquiries/bulk-delete', [EnquiriesController::class, 'bulkDelete'])->name('enquiries.bulk.delete');

Route::get('/subcategories/{category_id}', [ListingController::class, 'getSubcategories']);
//location
Route::get('/cities/getcities', [LocationController::class, 'getCitiesByCountry'])->name('cities.getcities');
Route::get('/areas/getareas', [LocationController::class, 'getAreasByCity'])->name('areas.getareas');


// Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

