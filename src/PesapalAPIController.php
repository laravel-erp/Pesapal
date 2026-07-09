<?php

namespace Knox\Pesapal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Knox\Pesapal\Exceptions\PesapalException;
use Pesapal;

class PesapalAPIController extends Controller
{

    public function handleCallback(Request $request)
    {
        $merchantReference = $request->input('OrderMerchantReference', $request->input('pesapal_merchant_reference'));
        $trackingId = $request->input('OrderTrackingId', $request->input('pesapal_transaction_tracking_id'));
        $route = config('pesapal.callback_route');

        $request->session()->put('pesapal_tracking_id', $trackingId);
        $request->session()->put('pesapal_reference_id', $merchantReference);

        if ($route && app('router')->has($route)) {
            return redirect()->route($route, [
                'tracking_id' => $trackingId,
                'merchant_reference' => $merchantReference,
            ]);
        }

        $fallback = $request->session()->get('pesapal_callback_route');

        return $fallback ? redirect($fallback) : redirect('/');
    }

    public function handleIPN(Request $request)
    {
        $notificationType = $request->input('OrderNotificationType', $request->input('pesapal_notification_type'));
        $merchantReference = $request->input('OrderMerchantReference', $request->input('pesapal_merchant_reference'));
        $trackingId = $request->input('OrderTrackingId', $request->input('pesapal_transaction_tracking_id'));

        if ($notificationType && $merchantReference && $trackingId) {
            return Pesapal::redirectToIPN($notificationType, $merchantReference, $trackingId);
        } else {
            throw new PesapalException("incorrect parameters in request");
        }
    }
}
