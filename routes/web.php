<?php

use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\ContentController;
use App\Http\Controllers\Backend\GeneralSettings;
use App\Http\Controllers\Backend\PageBannerController;
use App\Http\Controllers\Backend\ProductDetailController;
use App\Http\Controllers\Backend\OrderItemsController;

use App\Http\Controllers\Backend\CartController;

use App\Services\AuthService;

use App\Http\Controllers\Frontend\About;
use App\Http\Controllers\Frontend\CheckOut;
use App\Http\Controllers\Frontend\Contact;
use App\Http\Controllers\Frontend\Index;
use App\Http\Controllers\Frontend\ProductDetail;
use App\Http\Controllers\Frontend\Products;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Backend\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/




//BACKEND-ROUTESS--------->>>

Route::get('/admin/login', [AuthController::class, 'loginPage'])->name('admin.login');
Route::get('/admin/signin', [AuthController::class, 'signin'])->name('admin.signin');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/settings', [GeneralSettings::class, 'generalsettingRouteForm'])->name('admin.settings');
Route::get('/admin/settingslisting', [GeneralSettings::class, 'generalsettingRouteTable'])->name('admin.settingsTable');

Route::get('/admin/update-settings/{id}', [GeneralSettings::class, 'EditMethod'])->name('admin.settingEdit');

Route::post('/admin/update-settings/{id}', [GeneralSettings::class, 'UpdateMethod'])->name('admin.updatesettingEdit');


// generalsettingRoute
//BACKEND-ROUTESS=--------->>>


Route::get('/admin/bannerform', [BannerController::class, 'bannerForm'])->name('admin.bannerform');
Route::get('/admin/bannerdata', [BannerController::class, 'bannerTable'])->name('admin.bannerdisplaydata');


Route::get('/admin/contact-list', [ContactController::class, 'contactView'])->name('admin.contact-list');
Route::get('admin/contact-delete/{id}', [ContactController::class, 'contactdelete'])->name("contact-delete");



//General-Settings-Routess->>
Route::post('/admin/general-settings-submit', [GeneralSettings::class, 'DataInsertRouteForm'])->name('admin.settings-submit');
Route::post('/admin/contact-us-submit', [ContactController::class, 'DataInsertRouteForm'])->name('admin.contact-us-submit');




//Routess-Hits-In-Login & SignUp
Route::post('/admin/registerPost', [AuthController::class, 'postRegistration'])->name('admin.registerPost');
Route::post('/admin/loginPost', [AuthController::class, 'postLogin'])->name('admin.loginPost');


Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AuthService::class, 'dashboard'])->name('admin.dashboard');

    // Add more admin routes here...
    Route::get('/admin/logout', [AuthService::class, 'logout'])->name('admin.logout');
});


//Banner-Routes-Table
Route::post('/admin/banner-submit', [BannerController::class, 'dataInsertRouteForm'])->name('admin.bannerFormSubmit');
Route::get('/admin/delete-banner/{id}', [BannerController::class, 'bannerDelete'])->name('banner.delete');
// Show Update Form (GET)
Route::get('/admin/update-banner/{id}', [BannerController::class, 'EditMethod'])->name('admin.bannerFormEdit');
// Submit Updated Data (POST)
Route::post('/admin/update-banner/{id}', [BannerController::class, 'UpdateMethod'])->name('admin.bannerFormUpdate');




//Content-Routes-Table
Route::get('/admin/contentform', [ContentController::class, 'contentForm'])->name('admin.contentform');
Route::get('/admin/contentdata', [ContentController::class, 'contentTable'])->name('admin.contentdisplaydata');
Route::get('admin/content-update/{id}', [ContentController::class, 'editMethod'])->name('content-update');
Route::post('admin/update-content/{id}', [ContentController::class, 'updateMethod'])->name("contentupdate");


//Products-Route
Route::get('admin/productform', [ProductController::class, 'productForm'])->name("productform");
//Liisting-->>
Route::get('admin/productlisting', [ProductController::class, 'productTable'])->name("producttable");
// Route::get('admin/productlistingTable',[ProductController::class,'productTable'])->name("product-listing");


//CRUD ROUTES--->>
//Add Products-->>
Route::post('/admin/add-product', [ProductController::class, 'dataInsert'])->name("add-products");
//Edit In Fields-->>
Route::get('admin/products-edit/{id}', [ProductController::class, 'EditMethod'])->name('product-edit');
//Update Products-->>
Route::post('admin/update-product/{id}', [ProductController::class, 'updateMethod'])->name("update.products");
//Delete Products-->>
Route::get('admin/product-delete/{id}', [ProductController::class, 'deleteMehtod'])->name("delete.products");

//Testimonials
Route::get('admin/testimonialform', [TestimonialController::class, 'testiForm'])->name("testiform");
//Form-Rout-DataInsert
Route::post('admin/testiformInsert', [TestimonialController::class, 'datainsertform'])->name('testiformInsert');
//Table-Route
Route::get('admin/testimoniallisting', [TestimonialController::class, 'dataShow'])->name('testilisting');
//Edit In Fields
Route::get('admin/testimonial-edit/{id}', [TestimonialController::class, 'EditMethod'])->name('testiedit');
//update-Route
Route::post('admin/testimonial-update/{id}', [TestimonialController::class, 'updateMethod'])->name("testiupdate");



//Pages-Banner-->>
Route::get('admin/pagesbannerlisting', [PageBannerController::class, 'getalldata'])->name('admin.pagesbannerlisting');
Route::get('admin/pagesbanner-edit/{id}', [PageBannerController::class, 'editMethod'])->name('admin.pagesbanneredit');
Route::post('admin/pagesbanner-update/{id}', [PageBannerController::class, 'updateMethod'])->name("admin.pagebanner.update");


//Product-Detail-Submit-Form
Route::post('/submit-review/{product}', [ProductDetail::class, 'submitReview'])->name('submit.review');

Route::get('/admin/reviews', [ProductDetailController::class, 'index'])->name('admin.reviews');
Route::get('/admin/review/delete/{id}', [ProductDetailController::class, 'delete'])->name('admin.review.delete');

//Add To Carts
Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');


Route::get('/cart', [CartController::class, 'showCart'])->name('cart.view');
Route::get('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');



Route::get('/admin/order-items', [OrderItemsController::class, 'index'])->name('order.items');

//Route For OrdersListing
Route::get('/admin/order-listing', [OrderItemsController::class, 'getAllData'])->name('orderlisting');

Route::get('/admin/order-items-customer/{id}', [OrderItemsController::class, 'ordersdata'])->name('orders-items-customer');




//CheckOutSystem-->>>

Route::post('user/checkSubmit', [OrderItemsController::class, 'dataInsert'])->name('user.checkout');


//Active/Inactive ROUTES-->>
Route::get('active/inactive/{id}',[ProductController::class,'activeInactive'])->name('productsactive');
//Status/Active/InActive Routes-->>
Route::get('sactive/sinactive/{id}',[ProductController::class,'productsStatusactive'])->name('productsStatusactive');


Route::get('Order/Status/{id}',[OrderItemsController::class,'ordersStatus'])->name('ordersStatus');


//Invoice-->>>


// FRONTEND-ROUTES----------->>>
Route::get('/', [Index::class, 'index'])->name("homepage");
Route::get('/about', [About::class, 'about'])->name("about-us");
Route::get('/products', [Products::class, 'products'])->name("products");
Route::get('/checkout', [CheckOut::class, 'checkout'])->name("checkout");
Route::get('/contact-us', [Contact::class, 'contact'])->name("contact-us");
// Route::get('/product-details',[ProductDetail::class,'productDetail'])->name("productdetils");
// web.php
Route::get('/product-detail/{id}', [ProductDetail::class, 'productDetail'])->name('product.detail');

// FRONTEND-ROUTES----------->>



// Route::get('/', function () {
//     return view('Frontend.index');
// });

// Route::get('/about', function () {
//     return view('Frontend.about');
// });

// Route::get('/product', function () {
//     return view('Frontend.products');
// });

// Route::get('/checkout', function () {
//     return view('Frontend.checkout');
// });

// Route::get('/product-detail', function () {
//     return view('Frontend.productdetailpage');
// });
