<?php

namespace CodeHunger\Admin\Seller\Utility;

use Exception;

use function PHPSTORM_META\type;

class CurlRequestSender
{
    /**
     * This class is used to send the CURL Request
     * Functionality: GET Request, POST Request
     */


    /**
     * This function is used to make the simple curl get request with optional cookies, headers
     * This function is only used to make the get request
     * Caution: Should not be used for File Download!
     * @param $url
     * @param $cookies
     * @param $headers
     * @return Array
     */

    public function getRequest($url, $headers = null, $cookies = null)
    {
        try {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HEADER, $headers);
            curl_setopt($curl, CURLOPT_COOKIE, $this->parseCookies($cookies));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            $response = curl_exec($curl);
            $httpResponse = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            if (curl_errno($curl) || $httpResponse != 200) {
                throw new Exception(curl_error($curl) . ' HTTP Code: ' . $httpResponse);
            }
            curl_close($curl);
            return $response;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to make the simple curl post request with optional cookies and headers
     * @param $url
     * @param $postData
     * @param $cookies
     * @param $headers
     * @param $auth Format: username:password
     * @return Array
     */

    public function postRequest($url, $postData, $headers = null, $cookies = null, $auth = null)
    {
        try {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($curl, CURLOPT_HEADER, $headers);
            curl_setopt($curl, CURLOPT_COOKIE, $this->parseCookies($cookies));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            if(is_array($postData)){
                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($postData));
            }else{
                curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
            }
            if ($auth != null) {
                curl_setopt($curl, CURLOPT_USERPWD, $auth);
            }
            $response = curl_exec($curl);
            $httpResponse = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            if (curl_errno($curl) || $httpResponse != 200) {
                throw new Exception(curl_error($curl) . $response . ' HTTP Code: ' . $httpResponse);
            }
            curl_close($curl);
            $ifJson = json_decode($response, true);
            if ($ifJson) {
                return $ifJson;
            } else {
                return $response;
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to parse the cookies
     */

    public function parseCookies($cookies)
    {
        if ($cookies === null) {
            return '';
        }
        $cookiesString = "";
        foreach ($cookies as $key => $value) {
            $cookiesString .= "$key=$value;";
        };
        return $cookiesString;
    }
}
