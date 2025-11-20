<?php

if (!function_exists('numberToRupiah')) {
    
    function numberToRupiah($number)
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }
}

if (!function_exists('rupiahToNumber')) {
    
    function rupiahToNumber($rupiah)
    {
        $number = preg_replace('/[Rp\s\.]/', '', $rupiah);
        $number = str_replace(',', '.', $number);
        
        return (int) $number;
    }
}

if (!function_exists('generateRandomString')) {

    function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        
        return $randomString;
    }
}

if (!function_exists('get_token')) {

    function get_token($length = 32)
    {
        return bin2hex(random_bytes($length / 2));
    }
}

if (!function_exists('send_msg_telegram')) {

    function send_msg_telegram($message, $chat_id = null, $bot_token = null)
    {
        try {
            $bot_token = $bot_token ?: env('TELEGRAM_BOT_TOKEN');
            $chat_id = $chat_id ?: env('TELEGRAM_CHAT_ID');
            
            if (!$bot_token || !$chat_id) {
                return false;
            }
            
            $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
            
            $data = [
                'chat_id' => $chat_id,
                'text' => $message,
                'parse_mode' => 'HTML'
            ];
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            return $httpCode === 200 && $result !== false;
            
        } catch (Exception $e) {
            return false;
        }
    }
}