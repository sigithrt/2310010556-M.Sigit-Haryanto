<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Controller
{
    public function hello_nim()
    {
        return "Hello, Perkenalkan Sigit 2310010556";
    }

    public function hello_mvc()
    {
        return "Ini menggunakan MVC buatan 2310010556";
    }
}
