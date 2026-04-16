<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaCenterController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RegisterFormController;
use App\Http\Controllers\EnquiriesController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PaymentPlanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// In routes/web.php
Route::get('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('custom.logout');


Route::get('/sitemap.xml', function () {
    $properties = \App\Models\Property::all();
    $agencies = \App\Models\Agency::all();
    $agents = \App\Models\Agent::all();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Homepage
    $xml .= '<url><loc>' . url('/') . '</loc><changefreq>daily</changefreq><priority>1.0</priority></url>';

    // Static pages
    $pages = ['about-us', 'contact-us', 'properties', 'agencies', 'media-center'];
    foreach ($pages as $page) {
        $xml .= '<url><loc>' . url($page) . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>';
    }

    // Properties
    foreach ($properties as $property) {
        $xml .= '<url><loc>' . route('property.detail', $property) . '</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>';
    }

    // Agencies
    foreach ($agencies as $agency) {
        $xml .= '<url><loc>' . route('agency.detail', $agency) . '</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>';
    }

    // Agents
    foreach ($agents as $agent) {
        $xml .= '<url><loc>' . route('agent.detail', $agent) . '</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>';
    }

    $xml .= '</urlset>';

    return response($xml)->header('Content-Type', 'application/xml');
});

Route::get('/clear-cache', function () {
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize');
    return '✅ All caches cleared!';
});

Route::get('/logs', function () {
    $logFile = storage_path('logs/laravel.log');
    if (!file_exists($logFile)) {
        return 'No log file found';
    }
    $lines = file($logFile);
    $lastLines = array_slice($lines, -100); // Last 100 lines
    return '<pre>' . implode('', $lastLines) . '</pre>';
});

Route::get('/files', function () {
    $files = [];
    $path = public_path();

    function scanDir($dir, $basePath) {
        $items = [];
        if (is_dir($dir)) {
            $contents = scandir($dir);
            foreach ($contents as $item) {
                if ($item != '.' && $item != '..') {
                    $fullPath = $dir . DIRECTORY_SEPARATOR . $item;
                    $relativePath = str_replace($basePath . DIRECTORY_SEPARATOR, '', $fullPath);
                    if (is_dir($fullPath)) {
                        $items[] = '[DIR] ' . str_replace('\\', '/', $relativePath);
                        $items = array_merge($items, scanDir($fullPath, $basePath));
                    } else {
                        $items[] = '[FILE] ' . str_replace('\\', '/', $relativePath);
                    }
                }
            }
        }
        return $items;
    }

    $allItems = scanDir($path, $path);

    return '<h2>Public Directory Contents</h2><pre>' . implode("\n", $allItems) . '</pre>';
});

Route::get(
    '/git-pull',
    function () {
        $output = shell_exec('git fetch; git pull origin main');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/optimize',
    function () {
        $output = shell_exec('cd ..; php artisan optimize:clear');
        return "<pre>$output</pre>";
    }
);
Route::get(
    '/migrate-fresh-seed',
    function () {
        $output = shell_exec('cd ..; php artisan migrate:fresh --seed --force');
        return "<pre>$output</pre>";
    }
);


Route::get(
    '/migrate',
    function () {
        try {
            Artisan::call('migrate', ['--force' => true]);
            return '<pre>' . Artisan::output() . '</pre>';
        } catch (\Exception $e) {
            return '<pre>Error: ' . $e->getMessage() . '</pre>';
        }
    }
);

Route::post('/track-wa', function () {
    try {
        $data = request()->validate([
            'property_id' => 'required',
            'agent_id' => 'nullable'
        ]);

        \DB::table('whatsapp_clicks')->insert([
            'property_id' => $data['property_id'],
            'agent_id' => $data['agent_id'] ?? null,
            'ip_address' => request()->ip(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get(
    '/migrate-whatsapp',
    function () {
        $output = shell_exec('php artisan migrate --path=database/migrations/2025_12_24_120227_create_whatsapp_clicks_table.php --force');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/db-wipe',
    function () {
        $output = shell_exec('cd ..; php artisan db:wipe --force');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/seed',
    function () {
        $output = shell_exec('cd ..; php artisan db:seed --force');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/composer-update',
    function () {
        //set exe time
        set_time_limit(3000);
        $output = shell_exec('cd ..; composer update');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/composer-dump-autoload',
    function () {
        //set exe time
        set_time_limit(3000);
        $output = shell_exec('cd ..; composer dump-autoload');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/git-status',
    function () {
        $output = shell_exec('git status');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/git-discard',
    function () {
        $output = shell_exec('git restore .');
        return "<pre>$output</pre>";
    }
);

Route::get(
    '/git-clean',
    function () {
        $output = shell_exec('git clean -f');
        return "<pre>$output</pre>";
    }
);

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile.index');
});
Route::get('/media-blogs', [MediaController::class, 'frontendIndex'])->name('media-blogs.index');
Route::get('/blog/{slug}', [MediaController::class, 'show'])->name('media.detail');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [HomeController::class, 'about'])->name('about');
Route::get('/contact-us', [HomeController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [HomeController::class, 'terms'])->name('terms');

//Auth
// Route::get('/login', [AuthController::class, 'login'])->name('login');
// Route::get('/register', [AuthController::class, 'register'])->name('register');
// Route::get('/forget-password', [AuthController::class, 'forgotPassword'])->name('forgot.password');

//Properties
Route::get('/properties', [PropertyController::class, 'index'])->name('properties');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('property.detail');
Route::get('/properties-ajax', [PropertyController::class, 'getPropertiesByCategory'])->name('PropertiesByCategory');

Route::get('/loadproperties/load-more', [HomeController::class, 'loadMoreProperties'])->name('loadproperties.loadMore');



//Agencies
Route::get('/agencies', [AgencyController::class, 'index'])->name('agencies');
Route::get('/load-more-agencies', [AgencyController::class, 'loadMore'])->name('load-more-agencies');
Route::get('/agencies/{agency}', [AgencyController::class, 'show'])->name('agency.detail');

//Agents
Route::get('/agents/{agent}', [AgentController::class, 'show'])->name('agent.detail');

//Meida Center
Route::get('/media-center', [MediaCenterController::class, 'index'])->name('media.center');
// Route::get('/media-center/{media}', [MediaCenterController::class, 'show'])->name('media.detail');

//Language Switcher
Route::get('/lang/{locale}', [HomeController::class, 'languageSwitcher'])->name('lang');

//Enquiries
Route::post('/enquiry/store', [EnquiriesController::class, 'store'])->name('enquiry.store')->middleware('throttle:5,1');

//WhatsApp Tracking
Route::post('/track-wa', [\App\Http\Controllers\WhatsappTrackingController::class, 'track'])->name('whatsapp.track');

//location
Route::get('/cities/getcities', [LocationController::class, 'getCitiesByCountry'])->name('cities.getcities');
Route::get('/areas/getareas', [LocationController::class, 'getAreasByCity'])->name('areas.getareas');


Route::get('/payment-plans', [PaymentPlanController::class, 'index'])->name('payment-plans');
Route::post('/payment-plans/fetch', [PaymentPlanController::class, 'fetchPlans'])->name('payment.plan.fetch');
Route::get('/payment-plan', [PaymentPlanController::class, 'create'])->name('payment.plan.create');
Route::post('/payment-plan', [PaymentPlanController::class, 'store'])->name('payment.plan.store');
Route::get('/payment-plan/{id}/edit', [PaymentPlanController::class, 'edit'])->name('payment.plan.edit');
Route::put('/payment-plan/{id}', [PaymentPlanController::class, 'update'])->name('payment.plan.update');
Route::delete('/payment-plan/{id}', [PaymentPlanController::class, 'singleDelete'])->name('payment.plan.destroy');


require __DIR__ . '/auth.php';
