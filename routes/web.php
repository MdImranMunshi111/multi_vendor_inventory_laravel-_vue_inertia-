<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\sessionauthentication;
use App\Http\Middleware\TokenVerificationMiddleware;
use Illuminate\Support\Facades\Route;


// Laravel Vue Page Routing For User
Route::get('/', [HomeController::class, 'HomePage'])->name('HomePage');
Route::get('/LoginPage', [UserController::class, 'LoginPage'])->name('LoginPage');
Route::get('/RegistrationPage', [UserController::class, 'RegistrationPage'])->name('RegistrationPage');
Route::get('/ResetPasswordPage', [UserController::class, 'ResetPasswordPage'])->name('ResetPasswordPage');
Route::get('/SendOtpPage', [UserController::class, 'SendOtpPage'])->name('SendOtpPage');
Route::get('/VerifyOtpPage', [UserController::class, 'VerifyOtpPage'])->name('VerifyOtpPage');


// Laravel Vue Page Routing For User Dashboard
Route::get('/DashboardPage', [DashboardController::class, 'DashboardPage'])->name('DashboardPage')->middleware([sessionauthentication::class]);
Route::get('/CategoryPage', [CategoryController::class, 'CategoryPage'])->name('CategoryPage')->middleware([sessionauthentication::class]);
Route::get('/CategorySavePage', [CategoryController::class, 'CategorySavePage'])->name('CategorySavePage')->middleware([sessionauthentication::class]);




Route::get('/CustomerPage', [CustomerController::class, 'CustomerPage'])->name('CustomerPage')->middleware([sessionauthentication::class]);
Route::get('/ProductPage', [ProductController::class, 'ProductPage'])->name('ProductPage')->middleware([sessionauthentication::class]);
Route::get('/SalePage', [InvoiceController::class, 'SalePage'])->name('SalePage')->middleware([sessionauthentication::class]);
Route::get('/InvoiceListPage', [InvoiceController::class, 'InvoiceListPage'])->name('InvoiceListPage')->middleware([sessionauthentication::class]);
Route::get('/InvoiceListPage', [InvoiceController::class, 'InvoiceListPage'])->name('InvoiceListPage')->middleware([sessionauthentication::class]);
Route::get('/ProfilePage', [UserController::class, 'ProfilePage'])->name('ProfilePage')->middleware([sessionauthentication::class]);





//Test purpose
Route::get('/Home1',[HomeController::class,'HomePage']);


// Laravel Vue Page Routing


// Route::get('/', [HomeController::class, 'HomePage'])->name('HomePage');





// user
Route::post('/user-registration', [UserController::class, 'userRegistration'])->name('userRegistration');
Route::post('/user-login', [UserController::class, 'userLogin'])->name('userLogin');
Route::get('/logout', [UserController::class, 'userLogout'])->name('userLogout');
Route::post('/send-otp', [UserController::class, 'SendOTPCode'])->name('SendOTPCode');
Route::post('/verify-otp', [UserController::class, 'VerifyOTP'])->name('VerifyOTP');
Route::post('/reset-password',[UserController::class,'ResetPassword'])->middleware([sessionauthentication::class]);
Route::post('/user-update',[UserController::class,'UpdateProfile'])->middleware([sessionauthentication::class]);


// Category
Route::post("/create-category",[CategoryController::class,'CategoryCreate'])->middleware([sessionauthentication::class]);
Route::get('/CategoryPage', [CategoryController::class, 'CategoryPage'])->name('CategoryPage')->middleware([sessionauthentication::class]);
Route::get('/CategorySavePage', [CategoryController::class, 'CategorySavePage'])->name('CategorySavePage')->middleware([sessionauthentication::class]);
Route::get("/list-category",[CategoryController::class,'CategoryList'])->middleware([sessionauthentication::class]);Route::get("/delete-category/{id}",[CategoryController::class,'CategoryDelete'])->middleware([sessionauthentication::class]);
Route::get("/delete-category/{id}",[CategoryController::class,'CategoryDelete'])->middleware([sessionauthentication::class]);
Route::post("/update-category",[CategoryController::class,'CategoryUpdate'])->middleware([sessionauthentication::class]);
Route::post("/category-by-id",[CategoryController::class,'CategoryByID'])->middleware([sessionauthentication::class]);

// Customer API
Route::post("/create-customer",[CustomerController::class,'CustomerCreate'])->middleware([sessionauthentication::class]);
Route::get('/CustomerPage', [CustomerController::class, 'CustomerPage'])->name('CustomerPage')->middleware([sessionauthentication::class]);
Route::get('/CustomerSavePage', [CustomerController::class, 'CustomerSavePage'])->name('CustomerSavePage')->middleware([sessionauthentication::class]);
Route::get("/list-customer",[CustomerController::class,'CustomerList'])->middleware([sessionauthentication::class]);Route::post("/delete-customer",[CustomerController::class,'CustomerDelete'])->middleware([sessionauthentication::class]);
Route::get("/delete-customer/{id}",[CustomerController::class,'CustomerDelete'])->middleware([sessionauthentication::class]);
Route::post("/update-customer",[CustomerController::class,'CustomerUpdate'])->middleware([sessionauthentication::class]);
Route::post("/customer-by-id",[CustomerController::class,'CustomerByID'])->middleware([sessionauthentication::class]);


// Product API

Route::post("/create-product",[ProductController::class,'CreateProduct'])->middleware([sessionauthentication::class]);
Route::get('/ProductPage', [ProductController::class, 'ProductPage'])->name('ProductPage')->middleware([sessionauthentication::class]);
Route::get('/ProductSavePage', [ProductController::class, 'ProductSavePage'])->name('ProductSavePage')->middleware([sessionauthentication::class]);
Route::get("/list-product",[ProductController::class,'ProductList'])->middleware([sessionauthentication::class]);
Route::get("/delete-product/{id}",[ProductController::class,'DeleteProduct'])->middleware([sessionauthentication::class]);
Route::post("/update-product",[ProductController::class,'UpdateProduct'])->middleware([sessionauthentication::class]);
Route::post("/product-by-id",[ProductController::class,'ProductByID'])->middleware([sessionauthentication::class]);


// Invoice
Route::get("/invoice-list-page",[InvoiceController::class,'InvoiceListPage'])->name('InvoiceListPage')->middleware([sessionauthentication::class]);
Route::post("/invoice-create",[InvoiceController::class,'invoiceCreate'])->middleware([sessionauthentication::class]);
Route::get("/invoice-select",[InvoiceController::class,'invoiceSelect'])->middleware([sessionauthentication::class]);
Route::post("/invoice-details",[InvoiceController::class,'InvoiceDetails'])->middleware([sessionauthentication::class]);
Route::get("/invoice-delete/{id}",[InvoiceController::class,'invoiceDelete'])->middleware([sessionauthentication::class]);

//sale Route
Route::get("/create-sale", [SaleController::class, 'SalePage'])->name('SalePage')->middleware([sessionauthentication::class]);
//Route::get('/salePage', [SaleController::class, 'SalePage'])->name('SalePage');
Route::post('/add-to-cart', [SaleController::class, 'addToCart'])->name('addToCart')->middleware([sessionauthentication::class]);
Route::post('/remove-from-cart', [SaleController::class, 'removeFromCart']);
Route::post('/complete-sale', [SaleController::class, 'completeSale']);

// Route::get("/summary",[DashboardController::class,'Summary'])->middleware([TokenVerificationMiddleware::class]);
