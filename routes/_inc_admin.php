<?php

use App\Actions\Admin\Admin\CreateAdminAction;
use App\Actions\Admin\Admin\DeleteAdminAction;
use App\Actions\Admin\Admin\EditAdminAction;
use App\Actions\Admin\Admin\GetAdminsAction;
use App\Actions\Admin\Admin\StoreAdminAction;
use App\Actions\Admin\Admin\UpdateAdminAction;
use App\Actions\Admin\Auth\LoginAction;
use App\Actions\Admin\Auth\LoginStoreAction;
use App\Actions\Admin\Auth\LogoutAction;
use App\Actions\Admin\Brand\CreateBrandAction;
use App\Actions\Admin\Brand\DeleteBrandAction;
use App\Actions\Admin\Brand\EditBrandAction;
use App\Actions\Admin\Brand\ExportBrandsAction;
use App\Actions\Admin\Brand\GetBrandsAction;
use App\Actions\Admin\Brand\RemoveBrandImageAction;
use App\Actions\Admin\Brand\StoreBrandAction;
use App\Actions\Admin\Brand\UpdateBrandAction;
use App\Actions\Admin\Campaigns\GetCampaignsAction;
use App\Actions\Admin\Campaigns\TechServicesAction;
use App\Actions\Admin\Category\CreateCategoryAction;
use App\Actions\Admin\Category\DeleteCategoryAction;
use App\Actions\Admin\Category\EditCategoryAction;
use App\Actions\Admin\Category\ExportCategoriesAction;
use App\Actions\Admin\Category\GetCategoriesAction;
use App\Actions\Admin\Category\RemoveCategoryImageAction;
use App\Actions\Admin\Category\StoreCategoryAction;
use App\Actions\Admin\Category\UpdateCategoryAction;
use App\Actions\Admin\Order\GetOrdersAction;
use App\Actions\Admin\Order\InquiryRequests\AcceptInquiryRequestAction;
use App\Actions\Admin\Order\InquiryRequests\RejectInquiryRequestAction;
use App\Actions\Admin\Order\InquiryRequests\UpdateInquiryRequestNoteAction;
use App\Actions\Admin\Order\Invoices\IssueInvoiceAction;
use App\Actions\Admin\Order\Shipping\CancelOrderShippingAction;
use App\Actions\Admin\Order\Shipping\CheckShippingOrderAction;
use App\Actions\Admin\Order\Shipping\CreateShippingOrderAction;
use App\Actions\Admin\Order\ShowOrderAction;
use App\Actions\Admin\Order\ToggleItemAvailableAction;
use App\Actions\Admin\Order\UpdateOrderCommissionAction;
use App\Actions\Admin\Order\UpdateOrderItemAction;
use App\Actions\Admin\Order\UpdateOrderItemQtyAction;
use App\Actions\Admin\Order\UpdateOrderStatusAction;
use App\Actions\Admin\Order\UpdateShipmentFeesAction;
use App\Actions\Admin\Product\BulkUploadAction;
use App\Actions\Admin\Product\CreateProductAction;
use App\Actions\Admin\Product\DeleteProductAction;
use App\Actions\Admin\Product\EditProductAction;
use App\Actions\Admin\Product\GetProductsAction;
use App\Actions\Admin\Product\ProductImages\DeleteProductImageAction;
use App\Actions\Admin\Product\StoreProductAction;
use App\Actions\Admin\Product\UpdateProductAction;
use App\Actions\Admin\Settings\EditGeneralSettingsAction;
use App\Actions\Admin\Settings\UpdateGeneralSettingsAction;
use App\Actions\Admin\User\GetUsersAction;
use App\Actions\Admin\User\UpdateUserAction;
use App\Actions\Admin\Vendor\CreateVendorAction;
use App\Actions\Admin\Vendor\DeleteVendorAction;
use App\Actions\Admin\Vendor\EditVendorAction;
use App\Actions\Admin\Vendor\GetVendorsAction;
use App\Actions\Admin\Vendor\StoreVendorAction;
use App\Actions\Admin\Vendor\UpdateVendorAction;
use App\Actions\Front\Order\Invoices\ExportPriceOfferAction;
use App\Actions\Front\Order\Invoices\ExportPurchaseInvoiceAction;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;;

# Admins Routes

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ],

//    'middleware' => ['admin'],
    'as'=> 'admin.'], function () {

    Route::get('/change-language/{locale}', function ($locale) {
        if (in_array($locale, ['ar', 'en'])) {
            session()->put('locale', $locale);
        }
        return redirect()->back();
    })->name('change-language');

    Route::group(['prefix'=> 'admin'], function (){

        Route::group(['middleware' => 'redirectAdmin'], function ()
        {
            Route::get('login', LoginAction::class)->name('login');
            Route::post('login', LoginStoreAction::class)->name('login.post');
        });

        Route::middleware(['auth:admin'])->group(function () {

            Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

            #BRAND ROUTES
            Route::prefix('brands')->as('brands.')->group(function ()
            {
                Route::get('/', GetBrandsAction::class)->name('index');
                Route::get('/create', CreateBrandAction::class)->name('create');
                Route::post('/store', StoreBrandAction::class)->name('store');
                Route::get('/edit/{id}', EditBrandAction::class)->name('edit');
                Route::post('/update/{id}', UpdateBrandAction::class)->name('update');
                Route::delete('/destroy/{id}', DeleteBrandAction::class)->name('delete');
                Route::delete('/brand/{id}', RemoveBrandImageAction::class)->name('remove.image');

                Route::get('/export-brands', ExportBrandsAction::class)->name('export');
            });

            #ADMIN ROUTES
            Route::prefix('admins')->as('admins.')->group(function ()
            {

                Route::get('/', GetAdminsAction::class)->name('index');
                Route::get('/create', CreateAdminAction::class)->name('create');
                Route::post('/store', StoreAdminAction::class)->name('store');
                Route::get('/edit/{id}', EditAdminAction::class)->name('edit');
                Route::post('/update/{id}', UpdateAdminAction::class)->name('update');
                Route::delete('/destroy/{id}', DeleteAdminAction::class)->name('delete');
             });

            #CATEGRORY ROUTES
            Route::prefix('categories')->as('categories.')->group(function () {

                Route::get('/', GetCategoriesAction::class)->name('index');
                Route::get('/create', CreateCategoryAction::class)->name('create');
                Route::post('/store', StoreCategoryAction::class)->name('store');
                Route::get('/edit/{id}', EditCategoryAction::class)->name('edit');
                Route::post('/update/{id}', UpdateCategoryAction::class)->name('update');
                Route::delete('/destroy/{id}', DeleteCategoryAction::class)->name('delete');
                Route::delete('/category/{id}', RemoveCategoryImageAction::class)->name('remove.image');
                Route::get('/export-categories', ExportCategoriesAction::class)->name('export');
            });

            #PRODUCT ROUTES
            Route::prefix('products')->as('products.')->group(function () {

                Route::get('/', GetProductsAction::class)->name('index');
                Route::post('/bulk-upload', BulkUploadAction::class)->name('bulk-upload');
                Route::get('/create', CreateProductAction::class)->name('create');
                Route::post('/store', StoreProductAction::class)->name('store');

                Route::get('/edit/{product}', EditProductAction::class)->name('edit');
                Route::post('/update/{id}', UpdateProductAction::class)->name('update');
                Route::delete('/destroy/{id}', DeleteProductAction::class)->name('delete');
                #PRODUCT IMAGES
                Route::delete('/image/{id}', DeleteProductImageAction::class)->name('delete_image');
            });

            #ORDERS ROUTES
            Route::prefix('orders')->as('orders.')->group(function () {

                Route::get('/', GetOrdersAction::class)->name('index');
                Route::get('/{id}', ShowOrderAction::class)->name('show');
                Route::post('/update-order-status', UpdateOrderStatusAction::class)->name('update-status');
                Route::post('/update-order-shipment-fees', UpdateShipmentFeesAction::class)->name('update-shipment-fees');
                Route::post('/update-commission', UpdateOrderCommissionAction::class)->name('update-commission');

                Route::post('/{id}/update-item-price', UpdateOrderItemAction::class)->name('update-item-price');
                Route::post('/{id}/update-item-qty', UpdateOrderItemQtyAction::class)->name('update-item-qty');
                Route::post('/{id}/toggle-item-available', ToggleItemAvailableAction::class)->name('toggle-item-available');

                Route::post('/{id}/issue-invoice', IssueInvoiceAction::class)->name('issue-invoice');
                Route::get('/{id}/export-price-offer-pdf', ExportPriceOfferAction::class)->name('export-price-offer-invoice');
                Route::get('/{id}/export-invoice-pdf',  ExportPurchaseInvoiceAction::class)->name('export-invoice');

                Route::prefix('inquiry-requests')->as('inquiries-requests.')->group(function () {

                    Route::post('/{id}/accept-inquiry-request', AcceptInquiryRequestAction::class)->name('accept-inquiry-request');
                    Route::post('/{id}/reject-inquiry-request', RejectInquiryRequestAction::class)->name('reject-inquiry-request');
                    Route::post('/{id}/update-price-offer-note', UpdateInquiryRequestNoteAction::class)->name('update-inquiry-request-notes');
                });

                Route::prefix('shipping')->as('shipping.')->group(function ()
                {

                    Route::post('/{order}/create-shipping-order', CreateShippingOrderAction::class)->name('create-shipping-order');
                    Route::post('/{id}/cancel-order-shipping', CancelOrderShippingAction::class)->name('cancel-order-shipping');
                    Route::post('/{id}/check-order-shipping', CheckShippingOrderAction::class)->name('check-order-shipping');
                });

            });

            Route::prefix('users')->as('users.')->group(function ()
            {
                Route::get('/', GetUsersAction::class)->name('index');
                Route::put('/', UpdateUserAction::class)->name('update');
            });

            #BRAND ROUTES
            Route::prefix('vendors')->as('vendors.')->group(function ()
            {

                Route::get('/', GetVendorsAction::class)->name('index');
                Route::get('/create', CreateVendorAction::class)->name('create');
                Route::post('/store', StoreVendorAction::class)->name('store');
                Route::get('/edit/{id}', EditVendorAction::class)->name('edit');
                Route::post('/update/{id}', UpdateVendorAction::class)->name('update');
                Route::delete('/destroy/{id}', DeleteVendorAction::class)->name('delete');
             });

            /**
             *
             */
            Route::group(['prefix' => 'roles', 'as' => 'role.'], static function () {


                Route::get('', App\Actions\Admin\Role\RoleIndexAction::class)->name('index');

                Route::get('/create', App\Actions\Admin\Role\RoleCreateAction::class)->name('create');

                Route::post('', App\Actions\Admin\Role\RoleStoreAction::class)->name('store');

                Route::get('profile/{role}/edit', App\Actions\Admin\Role\RoleProfileAction::class )->name('profile.edit');

                Route::post('{role}/update', App\Actions\Admin\Role\RoleUpdateAction::class)->name('update');

                Route::delete('/{role}', App\Actions\Admin\Role\RoleDestroyAction::class)->name('delete');

                Route::get('profile/{role}', [App\Actions\Admin\Role\RoleProfileAction::class, 'viewProfile'])->name('profile');

                Route::get('profile/{role}/users', [App\Actions\Admin\Role\RoleProfileAction::class, 'viewUsers'])->name('profile.users');
            });

            #CAMPAIGNS ROUTES
            Route::prefix('campaigns')->as('campaigns.')->group(function ()
            {

                Route::get('/', GetCampaignsAction::class)->name('index');
                Route::get('/tech-services', TechServicesAction::class)->name('tech-services');
            });


             Route::prefix('contact-messages')->as('contact-messages.')->group(function () {

                Route::get('/', App\Actions\Admin\ContactMessages\GetContactMessagesAction::class)->name('index');
            });

            Route::prefix('settings')->as('settings.')->group(function ()
            {
                Route::get('/general/edit', EditGeneralSettingsAction::class)->name('general.edit');
                Route::post('/general/update', UpdateGeneralSettingsAction::class)->name('general.update');
            });

            Route::post('logout', LogoutAction::class)->name('logout');
        });
    });
});

