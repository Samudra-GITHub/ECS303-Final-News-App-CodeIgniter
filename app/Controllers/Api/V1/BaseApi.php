<?php

namespace App\Controllers\Api\V1;

use App\Controllers\BaseController;
use App\Models\ApiTokenModel;
use CodeIgniter\API\ResponseTrait;

abstract class BaseApi extends BaseController
{
    use ResponseTrait;

    protected $format = 'json';

    protected function user(): ?array
    {
        return (new ApiTokenModel())->userFromHeader($this->request->getHeaderLine('Authorization'));
    }

    /** Accepts a JSON body or ordinary form fields. */
    protected function input(): array
    {
        if (str_contains($this->request->getHeaderLine('Content-Type'), 'json')) {
            $data = json_decode((string) $this->request->getBody(), true);
        } else {
            $data = $this->request->getPost() ?: $this->request->getRawInput();
        }
        // Keep only plain values, so an array can never reach a text field.
        return is_array($data) ? array_filter($data, 'is_scalar') : [];
    }
}
