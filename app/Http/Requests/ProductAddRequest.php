<?php

namespace App\Http\Requests;

use App\Models\DeliveryProfile;
use App\Traits\CalculatorTrait;
use App\Traits\ResponseHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductAddRequest extends Request
{
    use CalculatorTrait, ResponseHandler;

    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required',
            'category_id' => 'required',
            'product_type' => 'required',
            'digital_product_type' => 'required_if' . ':' . 'product_type' . ',==,' . 'digital',
     //         'unit' => [
    // Rule::requiredIf($this['product_type'] === 'physical' || $this['product_type'] === 'wholesale'),
    //        ],
            'tax_model' => 'required',
            'unit_price' => [
                'nullable', // Allow null if variations exist
                'numeric',
                Rule::requiredIf(function () {
                    return !$this->has('choice_attributes') && !$this->has('colors_active');
                }),
            ],
            'code' => 'required' . '|' . 'regex:/^[a-zA-Z0-9\-]+$/' . '|' . 'min' . ':6|' . 'max' . ':20|' . 'unique' . ':products',
            'minimum_order_qty' => 'required' . '|' . 'numeric' . '|' . 'min' . ':1',
            'images' => 'required|array', // Ensures 'images' is an array
            'delivery_profile_id' => 'required|exists:delivery_profiles,id',
            'weight' => ['nullable', 'numeric', function ($attribute, $value, $fail) {
                $deliveryProfileId = $this->input('delivery_profile_id');
                if ($deliveryProfileId) {
                    $deliveryProfile = DeliveryProfile::find($deliveryProfileId);
                    if ($deliveryProfile && $deliveryProfile->postage_price_type === 'calculated' && empty($value)) {
                        $fail(translate('weight_is_required!'));
                    }
                }
            }],
            'length' => ['nullable', 'numeric', function ($attribute, $value, $fail) {
                $deliveryProfileId = $this->input('delivery_profile_id');
                if ($deliveryProfileId) {
                    $deliveryProfile = DeliveryProfile::find($deliveryProfileId);
                    if ($deliveryProfile && $deliveryProfile->postage_price_type === 'calculated' && empty($value)) {
                        $fail(translate('length_is_required!'));
                    }
                }
            }],
            'width' => ['nullable', 'numeric', function ($attribute, $value, $fail) {
                $deliveryProfileId = $this->input('delivery_profile_id');
                if ($deliveryProfileId) {
                    $deliveryProfile = DeliveryProfile::find($deliveryProfileId);
                    if ($deliveryProfile && $deliveryProfile->postage_price_type === 'calculated' && empty($value)) {
                        $fail(translate('width_is_required!'));
                    }
                }
            }],
            'height' => ['nullable', 'numeric', function ($attribute, $value, $fail) {
                $deliveryProfileId = $this->input('delivery_profile_id');
                if ($deliveryProfileId) {
                    $deliveryProfile = DeliveryProfile::find($deliveryProfileId);
                    if ($deliveryProfile && $deliveryProfile->postage_price_type === 'calculated' && empty($value)) {
                        $fail(translate('height_is_required!'));
                    }
                }
            }],
            'images.*' => File::image()
                ->max('10mb'),
                // ->dimensions(Rule::dimensions()->width(1000)->height(1000)) will disable the aspect ratio for now
        ];

        //@TODO: are we using this?
        if (!isset($this['existing_thumbnail'])) {
            $rules['image'] = [
                'required',
                File::image()
                ->max('10mb')
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'image' . '.' . 'required' => translate('product_thumbnail_is_required!'),
            'category_id' . '.' . 'required' => translate('category_is_required!'),
            'unit' . '.' . 'required_if' => translate('unit_is_required!'),
            'code.required' => translate('product_sku_is_required!'),
            'code.max' => translate('please_ensure_your_code_does_not_exceed_20_characters'),
            'code.min' => translate('code_with_a_minimum_length_requirement_of_6_characters'),
            'minimum_order_qty' . '.' . 'required' => translate('minimum_order_quantity_is_required!'),
            'minimum_order_qty' . '.' . 'min' => translate('minimum_order_quantity_must_be_positive!'),
            // 'digital_file_ready' . '.' . 'required_if' => translate('ready_product_upload_is_required!'),
            // 'digital_file_ready' . '.' . 'mimes' => translate('ready_product_upload_must_be_a_file_of_type') . ':' . 'pdf, zip, jpg, jpeg, png, gif.',
            'digital_product_type' . '.' . 'required_if' => translate('digital_product_type_is_required!'),
            'shipping_cost' . '.' . 'required_if' => translate('shipping_cost_is_required!'),
            'images.required' => translate('product_images_are_required!'),
            'images.array' => translate('product_images_must_be_an_array!'),
            'images.*.image' => translate('each_uploaded_file_must_be_an_image!'),
            // 'images.*.dimensions' => translate('uploaded_additional_image_does_not_meet_required_dimensions'), will disable aspect ratio for now
            'images.*.mimes' => translate('only_jpg,jpeg,png,gif,webp,bmp,tif,tiff_images_are_allowed!'),
            'image.required' => translate('validation.product_thumbnail_required'),
            'image.image' => translate('validation.product_thumbnail_must_be_an_image'),
            'image.mimes' => translate('validation.product_thumbnail_mimes'),
            'weight.required' => translate('weight_is_required!'),
            'weight.numeric' => translate('weight_must_be_a_number!'),
            'length.required' => translate('length_is_required!'),
            'length.numeric' => translate('length_must_be_a_number!'),
            'width.required' => translate('width_is_required!'),
            'width.numeric' => translate('width_must_be_a_number!'),
            'height.required' => translate('height_is_required!'),
            'height.numeric' => translate('height_must_be_a_number!'),
            'delivery_profile_id.required' => translate('Delivery profile is required!'),
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (!$this->has('colors_active') && !$this->file('images') && !$this->has('existing_images')) {
                    $validator->errors()->add(
                        'images', translate('product_images_is_required') . '!'
                    );
                }

                if (getWebConfig(name: 'product_brand') && empty($this->brand_id) && ($this['product_type'] == 'physical'|| $this['product_type'] == 'wholesale')) {
                    $validator->errors()->add(
                        'brand_id', translate('brand_is_required') . '!'
                    );
                }

                if (($this['product_type'] == 'physical' || $this['product_type'] == 'wholesale') 
                    && $this['unit_price'] <= $this->getDiscountAmount(price: $this['unit_price'] ?? 0, discount: $this['discount'], discountType: $this['discount_type'])
                    && !$this->has('choice_attributes') && !$this->has('colors_active')
                ) {
                    $validator->errors()->add(
                        'unit_price', translate('discount_can_not_be_more_or_equal_to_the_price') . '!'
                    );
                }

                if (is_null($this['name'][array_search('EN', $this['lang'])])) {
                    $validator->errors()->add(
                        'name', translate('name_field_is_required') . '!'
                    );
                }

                $productImagesCount = 0;
                if ($this->has('colors_active') && $this->has('colors') && count($this['colors']) > 0) {
                    foreach ($this['colors'] as $color) {
                        $color_ = str_replace('#', '', $color);
                        $image = 'color_image_' . $color_;
                        if ($this->file($image)) {
                            $productImagesCount++;
                        } else if ($this->has($image)) {
                            $productImagesCount++;
                        }

                    }
                    if ($productImagesCount != count($this['colors'])) {
                        $validator->errors()->add(
                            'images', translate('color_images_is_required') . '!'
                        );
                    }
                }

                if (($this['product_type'] == 'physical'|| $this['product_type'] == 'wholesale') && ($this->has('colors') || ($this->has('choice_attributes') && count($this['choice_attributes']) > 0))) {
                    foreach ($this->all() as $requestKey => $requestValue) {
                        if (str_contains($requestKey, 'sku_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'sku_error', translate('Variation_SKU_are_required') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'stock_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'stock_error', translate('Variation_stock_quantity_are_required') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'price_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'price_error', translate('Variation_price_are_required') . '!'
                                );
                            } elseif ($this[$requestKey] <= $this->getDiscountAmount(price: $this[$requestKey], discount: $this['discount'], discountType: $this['discount_type'])) {
                                $validator->errors()->add(
                                    'price_error', translate('discount_can_not_be_more_or_equal_to_the_price') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'weight_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'weight_error', translate('Variation_weight_are_required') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'length_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'length_error', translate('Variation_length_are_required') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'width_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'width_error', translate('Variation_width_are_required') . '!'
                                );
                            }
                        } else if (str_contains($requestKey, 'height_')) {
                            if (empty($this[$requestKey])) {
                                $validator->errors()->add(
                                    'height_error', translate('Variation_height_are_required') . '!'
                                );
                            }
                        }
                    }
                }

                if ($this['product_type'] == 'digital') {
                    $digitalProductVariationCount = 0;
                    if ($this['extensions_type'] && count($this['extensions_type']) > 0) {
                        $options = [];
                        foreach ($this['extensions_type'] as $type) {
                            $name = 'extensions_options_' . $type;
                            $my_str = implode('|', $this[$name]);
                            $options[$type] = explode(',', $my_str);
                        }

                        foreach ($options as $arrayKey => $array) {
                            foreach ($array as $key => $value) {
                                if ($value) {
                                    $digitalProductVariationCount++;
                                }
                            }
                        }

                        if ($digitalProductVariationCount == 0) {
                            $validator->errors()->add(
                                'variation_error', translate('Digital_Product_variations_are_required') . '!'
                            );
                        }

                        if ($this['digital_product_type'] == 'ready_product' && empty($this['digital_files'])) {
                            $validator->errors()->add(
                                'files', translate('Digital_files_are_required') . '!'
                            );
                        }

                        if ($this['digital_files'] && $digitalProductVariationCount != count($this['digital_files'])) {
                            $validator->errors()->add(
                                'files', translate('Digital_files_are_required') . '!'
                            );
                        }

                        if ($this->has('digital_product_sku') && empty($this['digital_product_sku'])) {
                            $validator->errors()->add(
                                'sku_error', translate('Digital_SKU_are_required') . '!'
                            );
                        } elseif ($this->has('digital_product_sku') && !empty($this['digital_product_sku'])) {
                            foreach ($this['digital_product_sku'] as $digitalSKU) {
                                if (empty($digitalSKU)) {
                                    $validator->errors()->add(
                                        'sku_error', translate('Digital_SKU_are_required') . '!'
                                    );
                                }
                            }
                        }
                    } else {
                        if ($this['digital_product_type'] == 'ready_product' && empty($this['digital_file_ready'])) {
                            $validator->errors()->add(
                                'files', translate('Digital_files_are_required') . '!'
                            );
                        }
                    }
                }

                if ($this['preview_file']) {
                    $disallowedExtensions = ['php', 'java', 'js', 'html', 'exe', 'sh'];
                    $maxFileSize = 10 * 1024 * 1024; // 10 MB in bytes
                    $extension = $this['preview_file']->getClientOriginalExtension();
                    $fileSize = $this['preview_file']->getSize();

                    if ($fileSize > $maxFileSize) {
                        $validator->errors()->add(
                            'files', translate('File_size_exceeds_the_maximum_limit_of_10MB') . '!'
                        );
                    } elseif (in_array($extension, $disallowedExtensions)) {
                        $validator->errors()->add(
                            'files', translate('Files_with_extensions_like') . (' .php,.java,.js,.html,.exe,.sh ') . translate('are_not_supported') . '!'
                        );
                    }
                }
            }
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'discount' => $this->discount ?? 0,
            'shipping_cost' => $this->shipping_cost ?? 0,
            'tax' => $this->tax ?? 0
        ]);
    }

    /**
     * Handle a passed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new HttpResponseException(response()->json(['errors' => $this->errorProcessor($validator)]));
    }
}