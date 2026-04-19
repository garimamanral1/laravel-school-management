<?php

use Illuminate\Support\Facades\Route;

// Controllers


use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\MembershipPlanSubscriptionController;
use App\Http\Controllers\User\LoginController;
use App\Http\Controllers\SuperAdmin\CenterController;
use App\Http\Controllers\Customer\CustomerRegistrationController;
use App\Http\Controllers\Common\{
    ContactController,
    ServiceController,
    FeatureController,
    AboutUsController,
    HomeController,
    ProfileController,
    ProductController,
    PaymentController,
};
use App\Http\Controllers\SuperAdmin\{
    ProductController as AdminProductController,
    MembershipPlanController,
    ProductStockController,
    ServiceController as AdminServiceController,
    FeatureController as AdminFeatureController,
    ProductCategoryController,
    SuperAdminController,
    AdminUserController,
    CustomerContoller as AdminCustomerController,
    AnimalTypeController,
    ContactContoller as AdminContactController,
    ReportController as AdminReportController

     
    
};
use App\Http\Controllers\CenterAdmin\{
    CenterAdminController,
    CustomerController as CenterAdminCustomerController,
    ProductController as CenterAdminProductController,
    ProcessBillingController,
    ReportController as CenterAdminReportController,
};

/*
|--------------------------------------------------------------------------
| Routes
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| User Auth Routes
|--------------------------------------------------------------------------
*/

Route::prefix('user')->name('user.')->group(function () {
    Route::get('login', [LoginController::class, 'index'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::controller(HomeController::class)->group(function () {
    Route::get('/home', 'index')->name('home');
});

Route::controller(AboutUsController::class)->group(function () {
    Route::get('/about-us', 'index')->name('about');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('/product', 'index')->name('product');
    Route::get('/products/{id}','show')->name('products.show');

});

Route::controller(ServiceController::class)->group(function () {
    Route::get('/service', 'index')->name('service');
});

Route::controller(FeatureController::class)->group(function () {
    Route::get('/feature', 'index')->name('feature');
});

Route::controller(ContactController::class)->group(function () {
    Route::get('/contact-us', 'index')->name('contact');
    Route::post('/contact/store','store')->name('contact.store');
});

Route::controller(PaymentController::class)->group(function () {
    Route::get('/payment/success', 'paymentSuccess')->name('payment.success');
    Route::get('/payment/failed', 'paymentFailed')->name('payment.failed');

});


Route::controller(CustomerRegistrationController::class)->group(function () {
    Route::get('/register/customer', 'create')->name('customer.register');
    Route::post('/register/customer/store', 'store')->name('customer.store');
    Route::post('/membership/verify-payment', [CustomerRegistrationController::class, 'verifyPayment'])->name('membership.verify');

});



/*
|--------------------------------------------------------------------------
| Admin Routes (Protected) | Role-Based Dashboards

|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:super_admin'])->prefix('super/admin')->group(function () {

    // Super Admin
    Route::get('/dashboard', [SuperAdminController::class, 'index'])
        ->name('super.admin.dashboard');

    // Resource Controllers (Auto CRUD)
    Route::resources([
        'membership-plans' => MembershipPlanController::class,
        'centers'          => CenterController::class,
        'products'         => AdminProductController::class,
        'product-stocks'   => ProductStockController::class,
        'services'         => AdminServiceController::class,
        'features'         => AdminFeatureController::class,
        'categories'       => ProductCategoryController::class,
        'users'           => AdminUserController::class,
        
    ]);

    // Center Management (if custom needed)
    
    Route::controller(CenterController::class)->prefix('center')->name('center.')->group(function () {
        Route::get('/',  'index')->name('index');
        Route::post('/store',  'store')->name('store');
        Route::get('/sale/list',  'allCenterSale')->name('sale.list');
        Route::get('/view/center/performance/{customerId}',  'viewCenterPerformance')->name('performance');
    });

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        Route::get('/update/password', 'passwordUpdateForm')->name('password.update.form');
        Route::put('/update/password', 'passwordUpdate')->name('password.update');
         Route::get('/profile/edit/{id}', 'edit')->name('profile.edit');
        Route::patch('/profile/update', 'updateProfile')->name('profile.update');
    }); 

    Route::controller(AdminCustomerController::class)->group(function () {
        Route::get('/customer', 'index')->name('customer.index');
    }); 

    Route::controller(AnimalTypeController::class)->prefix('animal-types')->name('animal-type.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/edit/{id}','edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::delete('/delete/{id}', 'delete')->name('delete');
    });
    Route::get('/contact', [AdminContactController::class, 'index'])->name('contact.index');
    Route::get('/users/export/csv', [AdminReportController::class, 'exportUsers'])->name('users.export');
    Route::get('/customers/export/csv', [AdminReportController::class, 'exportCustomers'])
        ->name('customers.export');
    Route::get('/invoice/{id}', [AdminReportController::class, 'downloadSale'])
    ->name('invoice.download');

   

});


Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'index'])->name('dashboard');

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile.index');
        Route::get('/profile/edit/{id}', 'edit')->name('profile.edit');
        Route::patch('/profile/update', 'updateProfile')->name('profile.update');
        Route::get('/update/password', 'passwordUpdateForm')->name('password.update.form');
        Route::put('/update/password', 'passwordUpdate')->name('password.update');
        Route::put('/update/password', 'passwordUpdate')->name('password.update');

    });
    Route::controller(MembershipPlanSubscriptionController::class)->prefix('membership/plan')->name('subscription.')->group(function () {
        Route::get('/subscription','index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store','store')->name('store');
        Route::get('/payment/success', 'paymentSuccess')->name('payment.success');
        Route::get('/payment/failed', 'paymentFailed')->name('payment.failed');
    });
    Route::get('/purchase/history', [CustomerController::class, 'purchaseHistory'])->name('purchase.history');
    Route::get('/download/invoice/{invoiceNo}',[CustomerController::class, 'downloadInvoice'])
        ->name('download.invoice');
});


Route::middleware(['auth', 'role:center_admin'])->prefix('center/admin')->name('center.admin.')->group(function () {
    Route::get('/dashboard', [CenterAdminController::class, 'index'])
        ->name('dashboard');

    // Customer Registration (Custom Flow)
    Route::controller(CustomerRegistrationController::class)->group(function () {
        Route::get('/customers/register/create', 'create')->name('customer.create');
        Route::post('/customers/register/store', 'store')->name('customer.store');
    });

    // Resource Routes (index, show, edit, update, destroy)
    Route::resources([
        'customers' => CenterAdminCustomerController::class,
    ]);

    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'index')->name('profile');
        Route::get('/update/password', 'passwordUpdateForm')->name('password.update.form');
        Route::put('/update/password', 'passwordUpdate')->name('password.update');
        Route::get('/profile/edit/{id}', 'edit')->name('profile.edit');
        Route::patch('/profile/update', 'updateProfile')->name('profile.update');
    }); 

    Route::controller(CenterAdminProductController::class)->group(function () {
        Route::get('/products', 'index')->name('product.index');
    }); 

    Route::controller(CenterAdminProductController::class)->group(function () {
        Route::get('/products', 'index')->name('product.index');
    });

    Route::controller(PaymentController::class)->group(function () {
        Route::get('/payment/success', 'paymentSuccess')->name('payment.success');
        Route::get('/payment/failed', 'paymentFailed')->name('payment.failed');

    });

     Route::controller(ProcessBillingController::class)->group(function () {
        Route::get('process/billing', 'index')->name('process.billing.index');
        Route::get('process/billing/invoice', 'invoiceView')->name('billing.invoice');
        Route::post('process/billing/invoice', 'store')->name('billing.store');
        Route::get('/invoice/pdf/{invoiceNo}', 'downloadPdf')->name('invoice.pdf');
        Route::get('/invoice/excel/{invoiceNo}', 'downloadExcel')->name('invoice.excel');
        Route::get('/invoice/mail/{invoiceNo}',  'sendMail')->name('invoice.mail');
    });
    Route::get('/report', [CenterAdminReportController::class, 'centerReport'])->name('report.center');
  

});

