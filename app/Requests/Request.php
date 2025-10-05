<?php

namespace App\Requests;

class Request
{
    protected $data;

    public function __construct()
    {
        $this->data = $_REQUEST;
    }

    public function input($key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function all()
    {
        return $this->data;
    }

    public function method()
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';

    
    }


    public function getBody()
{
    $body = [];
    foreach ($_POST as $key => $value) {
        $body[$key] = htmlspecialchars(trim($value));
    }

    // Include uploaded files
    foreach ($_FILES as $key => $file) {
        $body[$key] = $file;
    }

    return $body;
}


}
