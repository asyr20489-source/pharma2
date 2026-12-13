<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/admin-preview', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin-user', function () {
    return view('admin.users.index');
})->name('admin.users.index');

Route::get('/admin-pharmacies', function () {
    return view('admin.pharmacies.pharmacies');
})->name('admin.pharmacies.pharmacies');


Route::get('/admin-pharmacies-requests', function () {
    return view('admin.pharmacies.requests');
})->name('admin.pharmacies.requests');

Route::get('/admin-medicines-index', function () {
    return view('admin.medicines.index');
})->name('admin.medicines.index');

Route::get('/admin.categories.index', function () {
    return view('admin.categories.index');
})->name('admin.categories.index');

Route::get('/admin.ingredients.index', function () {
    return view('admin.ingredients.index');
})->name('admin.ingredients.index');

Route::get('/admin.ads.packages', function () {
    return view('admin.ads.packages');
})->name('admin.ads.packages');

Route::get('/admin.ads.payments', function () {
    return view('admin.ads.payments');
})->name('admin.ads.payments');

Route::get('/admin.ads.advertisements', function () {
    return view('admin.ads.advertisements');
})->name('admin.ads.advertisements');

Route::get('/admin.complaints.complaints', function () {
    return view('admin.complaints.complaints');
})->name('admin.complaints.complaints');

Route::get('/admin.notifications.notifications', function () {
    return view('admin.notifications.notifications');
})->name('admin.notifications.notifications');

Route::get('/admin.reports.reports', function () {
    return view('admin.reports.reports');
})->name('admin.reports.reports');

Route::get('/admin.system.logs', function () {
    return view('admin.system.logs');
})->name('admin.system.logs');

Route::get('/admin.system.backups', function () {
    return view('admin.system.backups');
})->name('admin.system.backups');

Route::get('/admin.system.settings', function () {
    return view('admin.system.settings');
})->name('admin.system.settings');

Route::get('/admin.profiles.profile', function () {
    return view('admin.profiles.profile');
})->name('admin.profiles.profile');

Route::get('/admin.profiles.password', function () {
    return view('admin.profiles.password');
})->name('admin.profiles.password');

Route::get('/', function () {
    return view('admin.auth.login');
})->name('admin.auth.login');

Route::get('/admin.auth.forgot-password', function () {
    return view('admin.auth.forgot-password');
})->name('admin.auth.forgot-password');

Route::get('/admin.auth.verify-otp', function () {
    return view('admin.auth.verify-otp');
})->name('admin.auth.verify-otp');

Route::get('/admin.auth.pending-approval', function () {
    return view('admin.auth.pending-approval');
})->name('admin.auth.pending-approval');

// -----------pharmacy---------

Route::get('/pharmacy.dashboard', function () {
    return view('pharmacy.dashboard');
})->name('pharmacy.dashboard');

Route::get('/pharmacy.sales.pos', function () {
    return view('pharmacy.sales.pos');
})->name('pharmacy.sales.pos');

Route::get('/pharmacy.medicines.index', function () {
    return view('pharmacy.medicines.index');
})->name('pharmacy.medicines.index');

Route::get('/pharmacy.medicines.partials.create', function () {
    return view('pharmacy.medicines.partials.create');
})->name('pharmacy.medicines.partials.create');

Route::get('/pharmacy.stocktaking.index', function () {
    return view('pharmacy.stocktaking.index');
})->name('pharmacy.stocktaking.index');

Route::get('/pharmacy.search.index', function () {
    return view('pharmacy.search.index');
})->name('pharmacy.search.index');

route::get('/pharmacy.sales.details_sales.invoices', function () {
    return view('pharmacy.sales.details_sales.invoices');
})->name('pharmacy.sales.details_sales.invoices');

route::get('/pharmacy.sales.details_sales.partials.print', function () {
    return view('pharmacy.sales.details_sales.partials.print');
})->name('pharmacy.sales.details_sales.partials.print');

route::get('/pharmacy.purchases.purchases', function () {
    return view('pharmacy.purchases.purchases');
})->name('pharmacy.purchases.purchases');

route::get('/pharmacy.purchases.partials.print', function () {
    return view('pharmacy.purchases.partials.print');
})->name('pharmacy.purchases.partials.print');

route::get('/pharmacy.returns.returns', function () {
    return view('pharmacy.returns.returns');
})->name('pharmacy.returns.returns');

route::get('/pharmacy.returns.partials.print', function () {
    return view('pharmacy.returns.partials.print');
})->name('pharmacy.returns.partials.print');

route::get('/pharmacy.customers.index', function () {
    return view('pharmacy.customers.index');
})->name('pharmacy.customers.index');

route::get('/pharmacy.suppliers.index', function () {
    return view('pharmacy.suppliers.index');
})->name('pharmacy.suppliers.index');

route::get('/pharmacy.shifts.index', function () {
    return view('pharmacy.shifts.index');
})->name('pharmacy.shifts.index');

route::get('/pharmacy.cashbox.index', function () {
    return view('pharmacy.cashbox.index');
})->name('pharmacy.cashbox.index');

route::get('/pharmacy.chats.index', function () {
    return view('pharmacy.chats.index');
})->name('pharmacy.chats.index');

route::get('/pharmacy.offers.index', function () {
    return view('pharmacy.offers.index');
})->name('pharmacy.offers.index');

route::get('/pharmacy.offers.pharmacy_offers', function () {
    return view('pharmacy.offers.pharmacy_offers');
})->name('pharmacy.offers.pharmacy_offers');

route::get('/pharmacy.ads.index', function () {
    return view('pharmacy.ads.index');
})->name('pharmacy.ads.index');

route::get('/pharmacy.package_subscriptions.index', function () {
    return view('pharmacy.package_subscriptions.index');
})->name('pharmacy.package_subscriptions.index');