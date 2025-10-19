<?php

use App\Actions\Admin\Order\Shipping\CreateShippingOrderAction;
use App\Actions\Campaigns\GetC2Action;
use App\Actions\Campaigns\StoreRequestAction;
use App\Actions\Front\Cart\AddToCartAction;
use App\Actions\Front\Cart\DeleteFromCartAction;
use App\Actions\Front\Cart\GetCartAction;
use App\Actions\Front\Cart\UpdateCartAction;
use App\Actions\Front\GetContactUsAction;
use App\Actions\Front\GetHomeAction;
use App\Actions\Front\GetPrivacyPolicyAction;
use App\Actions\Front\GetShopAction;
use App\Actions\Front\Order\GetAllOrdersAction;
 use App\Actions\Front\Order\GetOrderDetailsAction;
use App\Actions\Front\Order\Invoices\ExportPriceOfferAction;
use App\Actions\Front\Order\Invoices\ExportPurchaseInvoiceAction;
use App\Actions\Front\Order\Invoices\RejectInvoiceAction;
use App\Actions\Front\Order\Invoices\RequestNewInquiryAction;
use App\Actions\Front\Order\PlaceOrderAction;
use App\Actions\Front\Paymob\callbackAction;
use App\Actions\Front\Paymob\CreditAction;
use App\Actions\Front\Profile\AddAddressAction;
use App\Actions\Front\Profile\Dashboard;
use App\Actions\Front\Profile\UpdateAvatarAction;
use App\Actions\Front\Profile\UpdateDetailsAction;
use App\Actions\Front\Profile\UpdatePasswordAction;
use App\Actions\Front\SendContactMessage;
use App\Actions\Front\ShowItemAction;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Web\Campaign1Controller;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

use App\Http\Controllers\Web\Campaigns\TechServiceCampaignController;


Route::get('ship-order', CreateShippingOrderAction::class);
Route::get('/callback', callbackAction::class)->name('callback');

Route::group(['as'=> 'campaign.', 'prefix' => 'campaign'],function () {

    Route::get('c1/index', [Campaign1Controller::class, 'index'])->name('c1.index');
    Route::get('/campaign-2', GetC2Action::class )->name('c2.index');
    Route::post('/store-request', StoreRequestAction::class)
    ->name('store.request');

    Route::get('technical-services', [TechServiceCampaignController::class, 'index']);
    Route::post('technical-services/store', [TechServiceCampaignController::class, 'store']);
});


Route::group([

   'prefix' => LaravelLocalization::setLocale(),
   'middleware' => [
   'localeSessionRedirect',
   'localizationRedirect',
   'localeViewPath', ]

], function () {

    Route::post('/change-lang/{lang}', function ($lang)
    {
        if (in_array($lang, ['en', 'ar'])) {

            app()->setLocale($lang);
            session()->put('session-locale', $lang);
        }
    })->name('change-lang');

    require __DIR__.'/auth.php';

    Route::get('/', GetHomeAction::class)->name('home');

    Route::get('/shop', GetShopAction::class)->name('front.shop');
    Route::get('/product/{slug}', ShowItemAction::class)->name('front.product.show');

    Route::group(['prefix' => 'cart'], function () {

        Route::post('/add/{product}', AddToCartAction::class)->name('front.cart.add');
        Route::patch('/update/{product}', UpdateCartAction::class)->name('front.cart.update');
        Route::post('/delete/{product}', DeleteFromCartAction::class)->name('front.cart.delete');
    });

    Route::group(['prefix' => 'page'], function () {

        Route::get('/privacy-policy', GetPrivacyPolicyAction::class)->name('front.privacy-policy');

        Route::get('/contact-us', GetContactUsAction::class)->name('front.contact-us');
        Route::post('/contact-us-send', SendContactMessage::class)->name('front.contact-us.send');
    });

    Route::middleware(['auth', 'user'])->group(function () {

        Route::group(['prefix' => 'cart'], function ()
        {

            Route::get('/', GetCartAction::class)->name('front.cart');
        });

        Route::group(['prefix' => 'checkout'], function ()
        {

            Route::post('/place-order', PlaceOrderAction::class)->name('front.orders.place');
            Route::post('/request-new-inquiry/{id}', RequestNewInquiryAction::class)->name('front.new-inquiry');

            Route::post('/{id}/reject-invoice', RejectInvoiceAction::class)->name('front.reject-invoice');

            Route::get('/{id}/export-pdf', ExportPriceOfferAction::class)->name('front.export-invoice');

            Route::get('/{id}/export-purchase-pdf', ExportPurchaseInvoiceAction::class)
                ->name('front.export-purchase-invoice');

            Route::post('/credit', CreditAction::class)->name('credit');
        });

        Route:: group(['prefix' => 'profile'], function ()
        {

            Route::get('/', Dashboard::class)->name('front.dashboard');
            Route::post('/add-address', AddAddressAction::class)->name('front.profile.add-address');

            Route:: group(['prefix' => 'orders'], function ()
            {

                Route::get('/all-orders/{status?}', GetAllOrdersAction::class)->name('front.orders.all');
                Route::get('/order-details/{id}', GetOrderDetailsAction::class)->name('front.orders.status');
             });

            Route::post('/update-details', UpdateDetailsAction::class)->name('front.profile.update');
            Route::post('/update-password', UpdatePasswordAction::class)->name('front.profile.password-update');
            Route::get('/update-avatar', UpdateAvatarAction::class)->name('front.profile.update-avatar');
        });

        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

# ADMIN ROUTES
require __DIR__.'/_inc_admin.php';


