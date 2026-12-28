<?php

namespace App\Traits;

use Illuminate\Validation\Validator;

trait DimensionsTrait
{
    public function addValidation(Validator $validator, $request, $field)
    {
        $validator->after(function ($validator) use($request, $field){

            if (!$request->hasFile($field)) {
                return;
            }

            [$width, $height] = getimagesize($request->file($field));

            if ($width < 500 || $height < 500) {
                $validator->errors()->add(
                    $field,
                    translate('uploaded_image_is_too_small')
                );
            }

            if ($width > 500 || $height > 500) {
                $validator->errors()->add(
                    $field,
                    translate('uploaded_image_is_too_large')
                );
            }
        });
    }
}