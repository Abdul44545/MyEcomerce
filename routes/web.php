<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserContrller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\ShopPageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerOrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SellerPaymetnController;
use App\Http\Controllers\SellerMessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminSittingController;
use App\Http\Controllers\WebSittingContoller;
use App\Http\Controllers\SellerCompainsController;
use App\Http\Controllers\AdminProfileArovels;
use App\Http\Controllers\AfiliaterController;
use App\Http\Controllers\FeturedControlller;


//////       Auth System



Route::get('login', [UserContrller::class, 'login'])->name('login');
Route::get('Registar', [UserContrller::class, 'Registar'])->name('Registar');
Route::get('logout', [UserContrller::class, 'logout'])->name('logout');
Route::post('/register', [UserContrller::class, 'store'])->name('register.store');
Route::post('loginS', [UserContrller::class, 'loginChek'])->name('login.submit');


// Admin      ////////////////////////

Route::middleware('admin')->group(function () {

Route::get('AdminPanal', [AdminController::class, 'AdminPanal'])->name('AdminPanal');
Route::get('AdminProducts', [ProductsController::class, 'AdminProductsF'])->name('AdminProducts');
Route::post('ProductsAddAdmin', [ProductsController::class, 'ProductsAddAdmin'])->name('productStoreAdmin');
Route::delete('/delete-product/{id}', [ProductsController::class, 'delete'])->name('productDeleteAdmin');
Route::get('/AdminProductView/{id}', [ProductsController::class, 'view'])->name('AdminProductView');
Route::get('/AdminProductEid/{id}', [ProductsController::class, 'AdminProductEid'])->name('AdminProductEid');
Route::get('/productupdateAdmin/{id}', [ProductsController::class, 'productupdateAdmin'])->name('productupdateAdmin');
Route::put('/AdminUpdateForm/{id}', [ProductsController::class, 'update'])->name('AdminProductUpdate');
Route::get('/admin/products/search', [ProductsController::class, 'search'])->name('admin.products.search');
Route::post('/product/update/{id}', [ProductsController::class, 'updateProduct'])->name('product.update');
Route::get('AdminOrderPanal', [AdminOrderController::class, 'AdminOrderPanal'])->name('AdminOrderPanal');
Route::get('AdminCustomer', [CustomerController::class, 'AdminCustomer'])->name('AdminCustomer.view');
Route::get('/Admin/customers/search', [CustomerController::class, 'AdminsearchCustomers'])->name('Admin.customers.search');
Route::get('/AdminFuturedPage', [FeturedControlller::class, 'AdminFuturedPage'])->name('AdminFuturedPage');
Route::get('AdminPrfilePage', [AdminProfileArovels::class, 'AdminPrfilePage'])->name('AdminPrfilePage');
Route::get('AdminViewDetails/{id}', [AdminProfileArovels::class, 'AdminViewDetails'])->name('AdminViewDetails');
Route::post('/admin/seller/reject/{id}', [AdminProfileArovels::class, 'rejectSeller'])->name('adminsellerreject');
Route::post('/admin/seller/approve/{id}', [AdminProfileArovels::class, 'approve'])->name('adminsellerapprove');
Route::get('AdminPaymentPage', [AdminPaymentController::class, 'AdminPaymentPage'])->name('AdminPaymentPage.view');
Route::post('tWidthraRequestStore', [SellerPaymetnController::class, 'tWidthraRequestStore'])->name('tWidthraRequestStore');
Route::get('AdminPaymentView/{id}', [AdminPaymentController::class, 'AdminPaymentView'])->name('AdminPaymentView');
Route::post('/admin/payments/approve/{id}', [AdminPaymentController::class, 'adminpaymentsapprove'])->name('adminpaymentsapprove');
Route::post('/admin/payments/reject/{id}', [AdminPaymentController::class, 'adminpaymentsreject'])->name('adminpaymentsreject');
Route::get('/admin/payment/filter', [AdminPaymentController::class, 'filterRequests'])->name('AdminPaymentFilter');
Route::post('/admin/filter-requests', [AdminPaymentController::class, 'filterSearch'])->name('admin.filterRequests');
Route::get('AdminProfilePage', [ProfileController::class, 'AdminProfilePage'])->name('AdminProfilePage.view');
Route::get('AdminMessagepanal', [SellerMessageController::class, 'AdminMessagepanal'])->name('AdminMessagepanal.view');
Route::get('adminSittingPage', [WebSittingContoller::class, 'adminSittingPage'])->name('adminSittingPage.view');
Route::post('addgernalInfo', [WebSittingContoller::class, 'addgernalInfo'])->name('addgernalInfo.store');
Route::post('webMarginsForm', [WebSittingContoller::class, 'webMarginsForm'])->name('webMarginsForm.update');





});



// Seller      ///////////////////////////////////
Route::middleware('Seller')->group(function () {





Route::get('SellerPanal', [SellerController::class, 'SellerPanal'])->name('SellerPanal');
Route::get('SellerProducts', [ProductsController::class, 'SellerProducts'])->name('SellerProducts');
Route::get('SellerOrders', [SellerOrderController::class, 'SellerOrders'])->name('SellerOrders');
Route::get('SellerComeleteOrders', [SellerOrderController::class, 'SellerComeleteOrders'])->name('SellerComeleteOrders');
Route::get('SellerUnComeleteOrders', [SellerOrderController::class, 'SellerUnComeleteOrders'])->name('SellerUnComeleteOrders');
Route::get('SellerpaidOrders', [SellerOrderController::class, 'SellerpaidOrders'])->name('SellerpaidOrders');
Route::post('/order/mark-shipped', [SellerOrderController::class, 'markAsShipped'])->name('markAsShipped');
Route::get('Viewproductbtn/{id}', [SellerOrderController::class, 'Viewproductbtn'])->name('SellletViewOrder');
Route::get('asseing_shiper/{id}', [SellerOrderController::class, 'asseing_shiper'])->name('asseing_shiper');
Route::post('/submit-tracking', [SellerOrderController::class, 'submitTracking'])->name('submit.tracking');
Route::get('putAction/{id}', [SellerOrderController::class, 'putAction'])->name('putAction');
Route::post('updateOrderStatus', [SellerOrderController::class, 'updateOrderStatus'])->name('updateOrderStatus');
Route::post('/update-status', [SellerOrderController::class, 'updateStatus'])->name('updatestatus');
Route::get('/seller/chart-data', [SellerOrderController::class, 'getChartData'])->name('seller.chart.data');
Route::get('/orders/search', [OrderController::class, 'search'])->name('orders.search');
Route::get('SellerCustomer', [CustomerController::class, 'SellerCustomer'])->name('SellerCustomer.view');
Route::get('/seller/customers/search', [CustomerController::class, 'searchCustomers'])->name('seller.customers.search');
Route::get('customerOrderview/{id}', [CustomerController::class, 'customerOrderview'])->name('customerOrderview');
Route::post('/SendMailTeacher', [SellerOrderController::class, 'SendMailTeacherF'])->name('send.mail');
Route::get('SellerProflePage', [ProfileController::class, 'SellerProflePage'])->name('SellerProflePage');
Route::post('save_profile_Seller', [ProfileController::class, 'save_profile_Seller'])->name('save_profile_Seller');
Route::get('SellerPaymentPage', [SellerPaymetnController::class, 'SellerPaymentPage'])->name('SellerPaymentPage.view');
Route::get('SellerCompainsPage', [SellerCompainsController::class, 'SellerCompainsPage'])->name('SellerCompainsPage.view');
Route::post('compainstore', [SellerCompainsController::class, 'compainstore'])->name('compain.store');
Route::put('/campaigns/{id}', [SellerCompainsController::class, 'update'])->name('campaigns.update');
Route::get('ViewCompain/{id}', [SellerCompainsController::class, 'ViewCompain'])->name('ViewCompain');
Route::delete('/CompaneDeleteSeller/{id}', [SellerCompainsController::class, 'CompaneDeleteSeller'])->name('CompaneDeleteSeller');
Route::get('sellercampaigns.search', [SellerCompainsController::class, 'search'])->name('sellercampaigns.search');
Route::post('/paymentPage', [PaymentController::class, 'paymentPage'])->name('submitPayment');
Route::get('/OderPage', [OrderController::class, 'OderPage'])->name('OderPage');
Route::post('/orders/{order}/send-message', [OrderController::class, 'sendMessage'])->name('orders.send-message');


});
Route::post('/seller/payment-method/store', [SellerPaymetnController::class, 'store'])->name('seller.payment_method.store');
Route::delete('/paymentDelete/{id}', [SellerPaymetnController::class, 'paymentDelete'])->name('paymentDelete');
Route::get('/updatePaymentMethodbtn/{id}', [SellerPaymetnController::class, 'updatePaymentMethodbtn'])->name('updatePaymentMethodbtn');
Route::put('/pageupdate/{id}', [SellerPaymetnController::class, 'pageupdate'])->name('pageupdate');




////////// Seller Compains

///////// Admin Compain Panal
Route::get('AdminCompainsPage', [SellerCompainsController::class, 'AdminCompainsPage'])->name('AdminCompainsPage.view');
// Website      //////////////////////////////
Route::get('Click_Kard.com', [WebsiteController::class, 'Click_Kard'])->name('Click_Kard.view');
Route::get('Shop.com', [ShopPageController::class, 'Shop'])->name('Shop.view');
Route::post('/add-to-cart', [ShopPageController::class, 'addToCart'])->name('add.to.cart');
Route::get('/search-products', [ShopPageController::class, 'search'])->name('search.products');
Route::get('/SellectCardPage', [ShopPageController::class, 'SellectCardPage'])->name('SellectCardPage.products');
Route::post('/update-cart', [ShopPageController::class, 'updateQuantity'])->name('cart.update');
Route::post('/remove-cart', [ShopPageController::class, 'removeFromCart'])->name('remove.from.cart');
Route::get('/checkout-verify', [ShopPageController::class, 'verify'])->name('checkout.verify');
Route::get('/checkout', [ShopPageController::class, 'show'])->name('checkout');
Route::post('/place.order/{id}', [ShopPageController::class, 'Orderplace'])->name('place.order');
Route::get('WebaboutPage', [WebsiteController::class, 'WebaboutPage'])->name('WebaboutPage');
Route::get('WebCotectPage', [WebsiteController::class, 'WebCotectPage'])->name('WebCotectPage');
Route::get('WebCotectPagesd', [WebsiteController::class, 'WebCotectPagedsd'])->name('PaymentProssess');


Route::get('/SellerMessagePanal', [SellerMessageController::class, 'SellerMessagePanal'])->name('SellerMessagePanal.view');
Route::get('MessageViewSeller/{id}', [SellerMessageController::class, 'MessageViewSeller'])->name('MessageViewSeller');
Route::post('SellerRepalyMessage', [SellerMessageController::class, 'SellerRepalyMessage'])->name('SellerRepalyMessage');
/////// User Notification system 
Route::get('UserNotification', [WebsiteController::class, 'UserNotification'])->name('UserNotification');
Route::get('/notifications/read-all', [WebsiteController::class, 'markAllRead'])->name('notifications.readAll');
Route::get('/notifications/delete-all', [WebsiteController::class, 'deleteAll'])->name('notifications.deleteAll');
/////// Seller User Profile 

///////   Admin  Profile  proccess



Route::middleware('Afiliater')->group(function () {

Route::get('affiliaterCompains', [AfiliaterController::class, 'affiliaterCompains'])->name('affiliaterCompains');
Route::get('CompainAfiliate/{id}', [AfiliaterController::class, 'CompainAfiliate'])->name('CompainAfiliate');
Route::get('/search-campaigns', [AfiliaterController::class, 'search'])->name('campaigns.search');
Route::get('/dashboardPanal', [AfiliaterController::class, 'dashboardPanal'])->name('dashboardPanal');
Route::get('/dashboardHistryPage', [AfiliaterController::class, 'dashboardHistryPage'])->name('dashboardHistryPage');
Route::get('/affiliate/earnings', [AfiliaterController::class, 'earnings'])->name('affiliate.earnings');
Route::get('/AfiliaterPayment', [AfiliaterController::class, 'AfiliaterPayment'])->name('AfiliaterPayment.view');
Route::get('/AfiliaterProfilePage', [AfiliaterController::class, 'AfiliaterProfilePage'])->name('AfiliaterProfilePage.view');
});

///////   Afiliater links

Route::get('/product/{id}', [AfiliaterController::class, 'show'])->name('product.show');











