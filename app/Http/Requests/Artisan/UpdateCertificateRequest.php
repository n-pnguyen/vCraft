<?php

namespace App\Http\Requests\Artisan;

class UpdateCertificateRequest extends StoreCertificateRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['file'][0] = 'nullable';

        return $rules;
    }
}
