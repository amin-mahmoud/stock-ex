<?php

namespace App\Services;


use App\Classes\JtSignature;

class JtExpress
{
    public $apiAccount;
    public $jtExpressUrl;
    public $sender;
    public $currency;
    public $platformName;
    public $isUnpackEnabled;
    public $expressType;

    public function __construct()
    {
        $this->apiAccount = 644799479408500748;
        $this->currency = 'SAR';
        $this->platformName = 'Stocktech';
        $this->isUnpackEnabled = 0;
        $this->expressType = 'EZKSA';
    }

    /**
     * @param $data
     * @param $serviceType
     * @param $orderType
     * @param $deliveryType
     * @return mixed|string
     */
    public function createOrder($data, $serviceType = '01', $orderType = '2', $deliveryType = '04'): mixed
    {
        $signature = new JtSignature();

        $bizContent = json_encode($data);


        try {

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://openapi.jtjms-sa.com/webopenplatformapi/api/order/addOrder');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'apiAccount:' . $this->apiAccount,
                 'digest:' . $signature->getHeaderDigest($data),
                'timestamp:'.time()
            ));

            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, array(
                'bizContent' => $bizContent
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param $data
     * @return mixed
     */
    public function checkingOrder($data): mixed
    {
        $signature = new JtSignature();

        $bizContent = json_encode($data);

        try {

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://openapi.jtjms-sa.com/webopenplatformapi/api/order/getOrders');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'apiAccount:' . $this->apiAccount,
                'digest:' . $signature->getHeaderDigest($data),
                'timestamp:'.time()
            ));

            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, array(
                'bizContent' => $bizContent
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * @param $orderType
     * @param $txlogisticId
     * @param $reason
     * @param $customerCode
     * @param $digest
     * @return mixed|string
     */
    public function cancelOrder($data): mixed
    {
        $signature = new JtSignature();

        $bizContent = json_encode($data);

        try {

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://openapi.jtjms-sa.com/webopenplatformapi/api/order/cancelOrder');
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'apiAccount:' . $this->apiAccount,
                'digest:' . $signature->getHeaderDigest($data),
                'timestamp:'.time()
            ));

            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, array(
                'bizContent' => $bizContent
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }

    }


    public function waybillModel($customerCode, $digest, $billCode, $printSize = 0, $printCod = 0)
    {
        $url = "https://openapi.jtjms-sa.com/openplatformweb/mock/waybill/printOrder";
        $curl = curl_init();

        // Prepare the headers
        $headers = [
            'apiAccount:' . $this->apiAccount,
            'digest:' . $digest,
            'timestamp:' . strtotime("now")
        ];


        $body = [
            'bizContent' => json_encode([
                'customerCode' => $customerCode,
                'digest' => $digest,
                'billCode' => $billCode,
                'printSize' => $printSize,
                'printCod' => $printCod
            ]),
        ];


        try {
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt(
                $curl,
                CURLOPT_POSTFIELDS,
                $body
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($curl);
            if (curl_errno($curl)) {
                return curl_error($curl);
            }
            curl_close($curl);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function waybillInformation(
        $digest,
        $customerCode,
        $waybillNos
    )
    {


        $url = config('JtExpress.UrlWaybillInformation');
        $curl = curl_init();

        // Prepare the headers
        $headers = [
            'apiAccount:' . $this->apiAccount,
            'digest:' . $digest,
            'timestamp:' . strtotime("now")
        ];


        $body = [
            'bizContent' => json_encode([
                'customerCode' => $customerCode,
                'waybillNos' => $waybillNos
            ]),
        ];


        try {
            // $ch = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt(
                $curl,
                CURLOPT_POSTFIELDS,
                $body
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($curl);
            if (curl_errno($curl)) {
                return curl_error($curl);
            }
            curl_close($curl);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function logisticsTrackInquiry(
        $digest,
        $billCodes
    )
    {


        $url = config('JtExpress.UrlLogisticsTrackQuery');
        $curl = curl_init();

        // Prepare the headers
        $headers = [
            'apiAccount:' . $this->apiAccount,
            'digest:' . $digest,
            'timestamp:' . strtotime("now")
        ];


        $body = [
            'bizContent' => json_encode([
                'billCodes' => $billCodes,
            ]),
        ];


        try {
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt(
                $curl,
                CURLOPT_POSTFIELDS,
                $body
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($curl);
            if (curl_errno($curl)) {
                return curl_error($curl);
            }
            curl_close($curl);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }


    public function logisticsTrackSubscription(
        $digest,
        $data
    )
    {

        $url = config('JtExpress.UrlLogisticsTrackSubscription');
        $curl = curl_init();

        // Prepare the headers
        $headers = [
            'apiAccount:' . $this->apiAccount,
            'digest:' . $digest,
            'timestamp:' . strtotime("now")
        ];

        $body = [
            'bizContent' => json_encode($data),
        ];


        try {
            // $ch = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt(
                $curl,
                CURLOPT_POSTFIELDS,
                $body
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($curl);
            if (curl_errno($curl)) {
                return curl_error($curl);
            }
            curl_close($curl);

            return json_decode($responseData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
