<?php

namespace App\Classes;


class JtSignature
{

    #TEST PASSWORD
//    private $pwd  = "Aa123456";
    #TEST PRIVATE KEY
//    private  $key = "a0a1047cce70493c9d5d29704f05d0d9";
    # TEST CUSTOMER CODE
//    private $customerCode= "J0086024173";

    private $pwd  = "Uzr3H7z9";
    private $key = "a9b7185319aa413ea47e1570922ee05e";
    private $customerCode= "J0086004258";

    private $apiAccount = "644799479408500748";
    private $url = "https://uat-general.jtexpress.com.cn/edigeneral";

    public function getContentDigest()
    {


        $str = strtoupper($this->customerCode.md5($this->pwd.'jadada236t2')).$this->key;
        return base64_encode(pack('H*', strtoupper(md5($str))));
    }

    /**
     * Header request part encrypted
     * param array $post
     * @return string
     */
    public function getHeaderDigest($post)
    {

        $digest = base64_encode(pack('H*',strtoupper(md5(json_encode($post,JSON_UNESCAPED_UNICODE).$this->key))));
        return $digest;
    }

}
