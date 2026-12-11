<?php

namespace App\Controllers;

class Contact extends BaseController
{
    public function index(): string
    {
        helper(['news']);

        return view('pages/contact', [
            'pageTitle' => 'Contact — ' . SITE_NAME,
        ]);
    }
}

