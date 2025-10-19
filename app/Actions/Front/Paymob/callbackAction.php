<?php

namespace App\Actions\Front\Paymob;

use App\Classes\GeneralSettings;
use App\Events\SendSms;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Transaction;
use App\Notifications\OrderConfirmedNotification;
use App\Notifications\PaymentTransactionNotification;
use App\Notifications\TransactionStatusNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Lorisleiva\Actions\ActionRequest;
use Lorisleiva\Actions\Concerns\AsAction;

class callbackAction
{
    use AsAction;

    public function handle(ActionRequest $request, GeneralSettings $generalSettings)
    {
        $data = $request->all();

        ksort($data);

        $hmac = $data['hmac'];

        $array = [
            'amount_cents',
            'created_at',
            'currency',
            'error_occured',
            'has_parent_transaction',
            'id',
            'integration_id',
            'is_3d_secure',
            'is_auth',
            'is_capture',
            'is_refunded',
            'is_standalone_payment',
            'is_voided',
            'order',
            'owner',
            'pending',
            'source_data_pan',
            'source_data_sub_type',
            'source_data_type',
            'success',
        ];

        $connectedString = '';

        foreach ($data as $key => $element) {
            if (in_array($key, $array)) {
                $connectedString .= $element;
            }
        }

        $secret = env('PAYMOB_HMAC');

        $hased = hash_hmac('sha512', $connectedString, $secret);

        if ($hased == $hmac) {

            $order = Order::where('id', data_get(explode('-', data_get($data, 'merchant_order_id')), 0))->first();

            if ($order) {

                $transaction = Transaction::query()->create([
                    'transaction_id' => data_get($data, 'id'),
                    'user_id' => $order->created_by,
                    'order_id' => $order->id,
                    'success' => data_get($data, 'success'),
                    'amount' => data_get($data, 'amount_cents') / 100,
                    'data' => $data,
                ]);

                if(!($transaction->success == "true")){

                     $this->notifyUserWithTransaction($order, $transaction, $generalSettings);
                }

                if (($transaction->success == "true") || ($transaction->success === true)) {

                    $order->update(['status' => Order::ORDER_RECEIVED]);
                    $invoice = Invoice::where('order_id', $order->id)->latest()->first();
                    $invoice->update(['is_paid' => 1]);
                    $invoice->update(['status' => Invoice::ACCEPTED]);

                    $this->notifyUserWithOrderConfirmed($order,$generalSettings);

                    $generalSettings = new GeneralSettings();

                    if ($generalSettings->phone) {

                        event(new SendSms($generalSettings->phone,
                            __("The price offer request for the order has been accepted")
                            .
                            ' '
                            . __('order')
                            . ' #' . $order . '  '));


                    }
                    if (env('PHONE'))
                    {

                        event(new SendSms(env('PHONE'),
                            __("The price offer request for the order has been accepted")
                            .
                            ' '
                            . __('order')
                            . ' #' . $order . '  '));
                    }
                    return Redirect::route('front.orders.status', $order->id)->with('success', __('Success'));
                } else {

                    return Redirect::route('front.orders.status', $order->id)->with('error', __('Failed payment'));
                }
            }

            return Redirect::route('home');
        } else {

            echo 'tran not secure';
            exit;
        }

    }

    public function notifyUserWithTransaction($order, $transaction, $settings): void
    {
        try {

            Notification::send($order->user,
                new  TransactionStatusNotification(
                    $order->id,
                    $settings,
                    $order->user?->name,
                   session('session-locale')??app()->getLocale()));

            if ($order->user?->phone)
            {
                event(new SendSms($order->user?->phone,  __('Your Transaction Has Been Rejected!').' '. __('Order') . ' #' . $order->id ));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }

    public function notifyUserWithOrderConfirmed($order,  $settings): void
    {
        try {

            Notification::send($order->user, new  OrderConfirmedNotification(
                $order->id,
                $settings,
                $order->user?->name,
                session('session-locale') ?? app()->getLocale()));

            if ($order->user?->phone) {

                event(new SendSms($order->user?->phone,
                    __("Your order has been confirmed successfully! We'll notify you once it's shipped. Thank you for choosing Stock Tech.")
                    .
                    ' '
                    . __('order')
                    . ' #' . $order->id . '  '));
            }

        } catch (\Exception $e) {

            Log::error($e->getMessage());
        }
    }
}
