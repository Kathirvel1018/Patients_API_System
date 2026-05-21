<?php

class Response
{
    public static function send($status, $msg, $data = [], $code = 200)
    {
        http_response_code($code);

        echo json_encode([
            "status"  => $status,
            "message" => $msg,
            "data"    => $data
        ]);
        exit(); // Stop further execution after sending response
    }
}
?>