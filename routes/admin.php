<?php

use App\Http\Controllers\Admin\AgencyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\Admin\ManagementController;
use App\Http\Controllers\Admin\PaymentPlanController;
use App\Http\Controllers\Admin\EnquiriesController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\RevisePlanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebsiteController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\SetupRolePermissionController;
use App\Http\Controllers\Admin\BannerSliderController;
use App\Models\Agent;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// routes/web.php

Route::get('/banner-slider', [BannerSliderController::class, 'index'])->name('banner_slider.index');
// Admin logout fallback (GET) to ensure users can always sign out from admin
// Route::get('/logout', function () {
//     Auth::logout();
//     request()->session()->invalidate();
//     request()->session()->regenerateToken();
//     return redirect()->route('login');
// })->name('admin.logout');





Route::post('/banner-slider', [BannerSliderController::class, 'store'])->name('banner_slider.store');
Route::delete('/sliders/{id}', [BannerSliderController::class, 'destroy'])->name('sliders.destroy');

// Show roles
Route::get('/roles', [UserRoleController::class, 'roles'])->name('roles')->middleware('auth');

// Roles CRUD
Route::get('/roles/create', [UserRoleController::class, 'create'])->name('roles.create');
Route::post('/roles/store', [UserRoleController::class, 'store'])->name('roles.store');
Route::post('/roles/fetch', [UserRoleController::class, 'fetchRoles'])->name('roles.fetch');
Route::get('/roles/{id}/edit', [UserRoleController::class, 'edit'])->name('roles.edit');
Route::put('/roles/{id}', [UserRoleController::class, 'update'])->name('roles.update');
Route::delete('/roles/{id}', [UserRoleController::class, 'destroy'])->name('roles.destroy');
Route::post('roles.bulk.delete', [UserRoleController::class, 'bulkDelete'])->name('roles.bulk.delete');

Route::post('subscribers.bulk.delete', [UserController::class, 'bulkDeleteSubs'])->name('subscribers.bulk.delete');


Route::get('/permissions', [SetupRolePermissionController::class, 'indexPermissions'])->name('permissions.index');
// Add permission
Route::get('/permissions/create', [SetupRolePermissionController::class, 'create'])->name('permissions.create');
Route::post('/permissions/store', [SetupRolePermissionController::class, 'storePermission'])->name('permissions.store');

// Delete permission
Route::delete('/permissions/{id}', [SetupRolePermissionController::class, 'deletePermission'])->name('permissions.delete');
Route::get('userslist', [UserRoleController::class, 'index'])->name('userslist')->middleware('auth');
Route::post('user-roles/update', [UserRoleController::class, 'assignRole'])->name('user-roles.update')->middleware('auth');
// Userslist edit/update
Route::get('users/{id}/edit', [UserRoleController::class, 'editUser'])->name('users.edit')->middleware('auth');
Route::put('users/{id}', [UserController::class, 'updateUser'])->name('users.update')->middleware('auth');


Route::get('roles/permissions', [UserRoleController::class, 'showRolePermissions'])->name('roles.permissions')->middleware('auth');
Route::post('roles/permissions/update', [UserRoleController::class, 'updateRolePermissions'])->name('roles.permissions.updateAll')->middleware('auth');


Route::resource('media-blog', \App\Http\Controllers\Admin\MediaController::class)->middleware('auth');
Route::post('media-blog', [\App\Http\Controllers\Admin\MediaController::class, 'store'])->name('media-blog.store');
Route::post('media.bulk.delete', [\App\Http\Controllers\Admin\MediaController::class, 'bulkDelete'])->name('media.bulk.delete');
Route::get('/media/{id}/delete', [MediaController::class, 'destroy'])->name('media.delete');

// WhatsApp Clicks
Route::get('/whatsapp-clicks', [\App\Http\Controllers\Admin\WhatsappClickController::class, 'index'])->name('whatsapp.clicks');



Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/get-properties-by-type', [DashboardController::class,'getPropertiesByType'])->name('getPropertiesByType');

//Agencies
Route::get('/agencies', [AgencyController::class, 'index'])->name('agencies');
Route::post('/agencies/fetch/{filter}', [AgencyController::class, 'fetch'])->name('agencies.fetch');
Route::get('/agencies/{agency}', [AgencyController::class, 'show'])->name('agency.show');
Route::get('/agencies/{agency}/agent/{agent}', [AgencyController::class, 'showAgent'])->name('agency.agent.show');
Route::delete('/agencies/delete/{id}', [AgencyController::class, 'singleDelete'])->name('agency.delete');
Route::get('/agencies-requests', [AgencyController::class, 'requests'])->name('agencies.requests');
Route::post('/agencies-requests/fetch', [AgencyController::class, 'fetchRequests'])->name('agencies.requests.fetch');
Route::get('/agencies-requests/{id}', [AgencyController::class, 'requestDetail'])->name('agency.request.detail');
Route::put('/agency-request/status/{id}', [AgencyController::class, 'updateRequestStatus'])->name('agency.request.update.status');
Route::put('/agency-request/approve/{id}', [AgencyController::class, 'approveRequest'])->name('agency.request.approve');
Route::post('/agencies-requests/delete', [AgencyController::class, 'destroy'])->name('agencies.requests.destroy');
Route::delete('/agency-request/{id}', [AgencyController::class, 'singleDelete'])->name('agency.request.destroy');

Route::get('/agencies-active', [AgencyController::class, 'activeList'])->name('agencies.active');
Route::post('/agencies-active/fetch', [AgencyController::class, 'fetchActiveList'])->name('agencies.active.fetch');

Route::get('/agencies-disabled', [AgencyController::class, 'disabledList'])->name('agencies.disabled');
Route::post('/agencies-disabled/fetch', [AgencyController::class, 'fetchDisabledList'])->name('agencies.disabled.fetch');
Route::delete('/agency/agent/{id}/delete', [AgencyController::class, 'agentSingleDestroy'])->name('agency.agent.destroy');
Route::put('/agency/{id}/seo', [AgencyController::class, 'updateSeo'])->name('admin.agency.seo.update');
Route::put('/agency/{id}/seo', [AgencyController::class, 'updateSeo'])->name('agency.seo.update');

// Management
Route::get('/management', [ManagementController::class, 'index'])->name('management');
Route::get('/home', [ManagementController::class, 'home'])->name('home');
Route::get('/properties', [ManagementController::class, 'properties'])->name('properties');
Route::get('/agencie', [ManagementController::class, 'agencie'])->name('agencie');
Route::get('/about', [ManagementController::class, 'about'])->name('about');
Route::get('/contact', [ManagementController::class, 'contact'])->name('contact');
Route::get('/media', [ManagementController::class, 'media'])->name('media');
Route::get('/login', [ManagementController::class, 'login'])->name('login');

//upload
Route::post('/website/image/{id}', [WebsiteController::class, 'updateImage'])->name('website.image.update');
Route::post('/website/image/delete/{id}', [WebsiteController::class, 'deleteImage'])->name('website.image.delete');
Route::post('/website/images/{id}', [WebsiteController::class, 'updateImages'])->name('website.images.update');
Route::post('/website/images/delete/{id}', [WebsiteController::class, 'deleteImages'])->name('website.images.delete');

//Payments
Route::get('/payment-plans', [PaymentPlanController::class, 'index'])->name('payment-plans');
Route::post('/payment-plans/fetch', [PaymentPlanController::class, 'fetchPlans'])->name('payment.plan.fetch');
Route::get('/payment-plan', [PaymentPlanController::class, 'create'])->name('payment.plan.create');
Route::post('/payment-plan', [PaymentPlanController::class, 'store'])->name('payment.plan.store');
Route::get('/payment-plan/{id}/edit', [PaymentPlanController::class, 'edit'])->name('payment.plan.edit');
Route::put('/payment-plan/{id}', [PaymentPlanController::class, 'update'])->name('payment.plan.update');
Route::get('/payment-plan/{id}', [PaymentPlanController::class, 'singleDelete'])->name('payment.plan.destroy');
route::post('payment-plans/bulk-delete',[PaymentPlanController::class,'bulkDelete'])->name('payment.plan.bulk.delete');

//Revise plans
Route::get('request-plans', [RevisePlanController::class,'index'])->name('request.plans');
Route::post('request-plans/fetch/{filter}', [RevisePlanController::class,'fetch'])->name('request.plans.fetch');
Route::get('request-plans/{id}', [RevisePlanController::class,'show'])->name('request.plan.show');
Route::delete('request-plans/delete/{id}', [RevisePlanController::class,'destroy'])->name('request.plan.destroy');
Route::put('request-plans/update-status/{id}', [RevisePlanController::class, 'updateRequestStatus'])->name('request.plan.update.status');
Route::put('request-plans/update-approve-status/{id}', [RevisePlanController::class, 'approveRequest'])->name('request.plan.approve');
route::post('request-plans/bulk-delete',[RevisePlanController::class,'bulkDelete'])->name('request.plan.bulk.delete');

//Listings Request
Route::get('/listing-requests', [ListingController::class, 'index'])->name('listings');
Route::post('/listing-requests/fetch/{filter1}/{filter2}', [ListingController::class, 'fetch'])->name('listings.fetch');
Route::get('/listing-request/{id}', [ListingController::class, 'show'])->name('listing.show');
Route::put('/listing-request/{id}', [ListingController::class, 'update'])->name('listing.update');
Route::delete('/listing-request/delete/{id}', [ListingController::class, 'singleDelete'])->name('listing.destroy');
Route::post('/listing-request/bulk-delete', [ListingController::class, 'bulkDelete'])->name('listing.bulk.delete');


// Enquiries
Route::get('/enquiries', [EnquiriesController::class, 'index'])->name('enquiries');
Route::post('/enquiries/fetch', [EnquiriesController::class, 'fetch'])->name('enquiries.fetch');
Route::get('/enquiries/{id}', [EnquiriesController::class, 'show'])->name('enquiry.show');
Route::get('/enquiries/{id}/delete', [EnquiriesController::class, 'destroy'])->name('enquiry.delete');
Route::post('/enquiries/bulk-delete', [EnquiriesController::class, 'bulkDelete'])->name('enquiries.bulk.delete');

// Location --Country
Route::get('/countries', [LocationController::class, 'countries'])->name('countries');
Route::post('/countries/fetch', [LocationController::class, 'fetchCountriesDataTable'])->name('countries.fetch');
Route::get('/countries/add', [LocationController::class, 'addCountry'])->name('country.add');
Route::post('/countries/store', [LocationController::class, 'storeCountry'])->name('country.store');
Route::get('/countries/{id}/edit', [LocationController::class, 'editCountry'])->name('country.edit');
Route::put('/countries/{id}/update', [LocationController::class, 'updateCountry'])->name('country.update');
Route::delete('/countries/{id}/delete', [LocationController::class, 'destroyCountry'])->name('country.destroy');
Route::delete('/countries/bulk-delete-countries', [LocationController::class, 'bulkDeleteCountry'])->name('countries.bulk.destroy');

// Location --City
Route::get('/cities', [LocationController::class, 'cities'])->name('cities');
Route::post('/cities/fetch', [LocationController::class, 'fetchCitiesDataTable'])->name('cities.fetch');
Route::get('/cities/getcities', [LocationController::class, 'getCitiesByCountry'])->name('cities.getcities');
Route::get('/cities/add', [LocationController::class, 'addCity'])->name('city.add');
Route::post('/cities/store', [LocationController::class, 'storeCity'])->name('city.store');
Route::get('/cities/{id}/edit', [LocationController::class, 'editCity'])->name('city.edit');
Route::put('/cities/{id}/update', [LocationController::class, 'updateCity'])->name('city.update');
Route::delete('/cities/{id}/delete', [LocationController::class, 'destroyCity'])->name('city.destroy');
Route::delete('/cities/bulk-delete-cities', [LocationController::class, 'bulkDeleteCity'])->name('cities.bulk.destroy');

//Location --Area
Route::get('/areas', [LocationController::class, 'areas'])->name('areas');
Route::post('/areas/fetch', [LocationController::class, 'fetchAreasDataTable'])->name('areas.fetch');
Route::get('/areas/add', [LocationController::class, 'addArea'])->name('area.add');
Route::post('/areas/store', [LocationController::class, 'storeArea'])->name('area.store');
Route::get('/areas/{id}/edit', [LocationController::class, 'editArea'])->name('area.edit');
Route::put('/areas/{id}/update', [LocationController::class, 'updateArea'])->name('area.update');
Route::delete('/areas/{id}/delete', [LocationController::class, 'destroyArea'])->name('area.destroy');
Route::delete('/areas/bulk-delete-areas', [LocationController::class, 'bulkDeleteArea'])->name('areas.bulk.destroy');


// Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.index');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');



//Users
Route::get('/users', [UserController::class, 'index'])->name('users');
Route::post('/users/fetch', [UserController::class, 'fetch'])->name('users.fetch');
Route::get('/users/delete/{id}', [UserController::class, 'singleDelete'])->name('user.delete');
Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
Route::post('/users/store', [UserController::class, 'store'])->name('admin.users.store');

// SEO Management
Route::get('/seo', [\App\Http\Controllers\Admin\SeoController::class, 'index'])->name('seo.index');
Route::get('/seo/create', [\App\Http\Controllers\Admin\SeoController::class, 'create'])->name('seo.create');
Route::post('/seo', [\App\Http\Controllers\Admin\SeoController::class, 'store'])->name('seo.store');
Route::get('/seo/{id}/edit', [\App\Http\Controllers\Admin\SeoController::class, 'edit'])->name('seo.edit');
Route::put('/seo/{id}', [\App\Http\Controllers\Admin\SeoController::class, 'update'])->name('seo.update');
Route::delete('/seo/{id}', [\App\Http\Controllers\Admin\SeoController::class, 'destroy'])->name('seo.destroy');

// Route::get('/setup-role-permission', [SetupRolePermissionController::class, 'setup']);

// Language Management Routes
Route::resource('languages', \App\Http\Controllers\Admin\LanguageController::class);
Route::get('translations', [\App\Http\Controllers\Admin\LanguageController::class, 'translationsIndex'])->name('translations.index');
Route::get('languages/{language}/translations', [\App\Http\Controllers\Admin\LanguageController::class, 'translations'])->name('languages.translations');
Route::post('languages/{language}/translations', [\App\Http\Controllers\Admin\LanguageController::class, 'storeTranslation'])->name('languages.translations.store');
Route::put('translations/{translation}', [\App\Http\Controllers\Admin\LanguageController::class, 'updateTranslation'])->name('translations.update');





