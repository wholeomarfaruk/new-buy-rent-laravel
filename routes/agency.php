<?php

use App\Http\Controllers\Agency\DashboardController;
use App\Http\Controllers\Agency\EnquiriesController;
use App\Http\Controllers\Agency\ListingController;
use App\Http\Controllers\Agency\ManagementController;
use App\Http\Controllers\Agency\ProfileController;
use App\Http\Controllers\Agency\RevisePlanController;
use App\Http\Controllers\Agency\LocationController;
use Illuminate\Support\Facades\Route;


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//Properties Listings
Route::get('/listings', [ListingController::class, 'index'])->name('listings');
Route::post('/listings/fetch/{filter}', [ListingController::class, 'fetch'])->name('listings.fetch');
Route::get('/listings/active', [ListingController::class, 'activeListings'])->name('active.listings');
Route::post('/listings/active/fetch/{filter}', [ListingController::class, 'fetchActiveListings'])->name('active.listings.fetch');
Route::get('/listings/not-assigned', [ListingController::class, 'notAssignedListings'])->name('not.assigned.listings');
Route::post('/listings/not-assigned/fetch/{filter}', [ListingController::class, 'fetchNotAssignedListings'])->name('not.assigned.listings.fetch');
Route::get('/listing/add', [ListingController::class, 'create'])->name('listing.add');
Route::post('/listing/store', [ListingController::class, 'store'])->name('listing.store');
Route::post('/listing/image', [ListingController::class, 'storeImage'])->name('listing.image.store');
Route::get('/listing/{id}', [ListingController::class, 'edit'])->name('listing.edit');
Route::put('/listing/{id}', [ListingController::class, 'update'])->name('listing.update');
Route::post('/listings/delete', [ListingController::class, 'destroy'])->name('listings.destroy');
Route::delete('/listing/{id}', [ListingController::class, 'singleDelete'])->name('listing.destroy');
Route::post('/listing/{id}', [ListingController::class, 'complete'])->name('listing.complete');

Route::get('/subcategories/{category_id}', [ListingController::class, 'getSubcategories'])->name('subcategories');
//Agency Management
Route::get('/management', [ManagementController::class, 'show'])->name('management');
Route::put('/management', [ManagementController::class, 'update'])->name('management.update');
Route::post('add/document', [ManagementController::class, 'storeDocument'])->name('document.store');
Route::get('/management/agents', [ManagementController::class, 'agents'])->name('management.agents');
Route::post('/management/agents/fetch', [ManagementController::class, 'fetchAgents'])->name('management.agents.fetch');
Route::put('/management/agent-update/status/{id}', [ManagementController::class, 'updateAgentStatus'])->name('management.agent.update.status');
Route::get('/management/agent/add', [ManagementController::class, 'addAgent'])->name('management.agent.add');
Route::post('/management/agent/store', [ManagementController::class, 'storeAgent'])->name('management.agent.store');
Route::get('/management/agents/{id}', [ManagementController::class, 'editAgent'])->name('management.agent.edit');
Route::put('/management/agents/{id}', [ManagementController::class, 'updateAgent'])->name('management.agent.update');
Route::post('/management/agents/delete', [ManagementController::class, 'destroy'])->name('management.agents.destroy');
Route::delete('/management/agents/{id}', [ManagementController::class, 'singleDelete'])->name('management.agent.destroy');
Route::get('/management/agency/{agency}/agent/{agent}', [ManagementController::class, 'showAgent'])->name('agency.agent.show');


//Revise Plan
Route::get('/revise-plan', [RevisePlanController::class, 'show'])->name('revise.plan');
Route::get('/revise-plan/request', [RevisePlanController::class, 'request'])->name('revise.plan.request');
Route::post('/revise-plan/request', [RevisePlanController::class, 'store'])->name('revise.plan.request.store');

// Enquiries
Route::get('/enquiries', [EnquiriesController::class, 'index'])->name('enquiries');
Route::post('/enquiries/fetch', [EnquiriesController::class, 'fetch'])->name('enquiries.fetch');
Route::get('/enquiries/{id}', [EnquiriesController::class, 'show'])->name('enquiry.show');
Route::get('/enquiries/{id}/delete', [EnquiriesController::class, 'destroy'])->name('enquiry.delete');
Route::post('/enquiries/bulk-delete', [EnquiriesController::class, 'bulkDelete'])->name('enquiries.bulk.delete');


//location
Route::get('/cities/getcities', [LocationController::class, 'getCitiesByCountry'])->name('cities.getcities');
Route::get('/areas/getareas', [LocationController::class, 'getAreasByCity'])->name('areas.getareas');

// Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');


