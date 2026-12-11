<?php

namespace App\Controllers;

class About extends BaseController
{
    public function index(): string
    {
        helper(['news']);

        return view('pages/about', [
            'pageTitle' => 'About — ' . SITE_NAME,
        ]);
    }
}

