<?php

namespace App\Classes;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class SMS
{
    // (new SMS())->setPhone($mobile)->SetMessage($msg)->build();

    // ============================= //
    // https://www.dreams.sa/index.php/api/sendsms/?user=Dreams&secret_key=******************&to=966500000000&message=lasttest&sender=sendername&date=2017-07-31&time=10:30:01
    protected $vendorUrl    = "https://www.dreams.sa/index.php/api/sendsms/"; // SMS Vendor Url
    protected $userName     = ""; // SMS userName
    protected $apiKey       = ""; // SMS apiKey
    protected $sender       = ""; // SMS Sender
    // ============================= //
    protected $message      = ""; // Message Text
    protected $mobile        = ""; // Phone Number

    public function __construct()  {


        $this->userName  = "stocktech";
        $this->apiKey    = "59cb38c2abd020c559b471945c056e08d0b8adb853c744b7ef228d89b45a161c";
        $this->sender = "stoktech";
    }

    public function setPhone($mobile) {

        if (str_contains($mobile, "+")) {
            $mobile = explode('+',$mobile)[1];
        }
        $this->mobile = $mobile;
        return $this;
    }

    public function setMessage($message) {
        $this->message = $message;
        return $this;
    }

    public function getFields() {
        return  "?user=".$this->userName.
                "&secret_key=".$this->apiKey.
                "&to=".$this->mobile.
                "&message=".$this->message.
                "&sender=".$this->sender.
                "&date=".Carbon::now()->format('y-m-d').
                "&time=".Carbon::now()->format('m:i:s')."";
    }

    public function build() {

        return Http::get($this->vendorUrl.$this->getFields())->json();
    }

    public static function formatNumber($mobile)
    {

        if (substr($mobile, 0, 1) != "+" && substr($mobile, 0, 1) != "0" && substr($mobile, 0, 3) != "966") {
            return "+966" . $mobile;
        } elseif (substr($mobile, 0, 1) != "+" && substr($mobile, 0, 1) == "0" && substr($mobile, 0, 3) != "966") {
            return "+966" . substr($mobile, 1);
        } elseif (substr($mobile, 0, 1) != "+" && substr($mobile, 0, 1) != "0" && substr($mobile, 0, 3) == "966") {
            return "+" . $mobile;
        } elseif (substr($mobile, 0, 1) == "+" && substr($mobile, 0, 4) == "+966" && substr($mobile, 0, 1) != "0" && substr($mobile, 0, 3) != "966") {
            return $mobile;
        }
    }
}
