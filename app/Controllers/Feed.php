<?php

namespace App\Controllers;

/** Page for the jQuery client. It loads all its data from the REST API. */
class Feed extends BaseController
{
    public function index(): string
    {
        helper(['news']);

        return view('client/feed', ['pageTitle' => 'Live feed — ' . SITE_NAME, 'activeCategory' => '']);
    }
}
