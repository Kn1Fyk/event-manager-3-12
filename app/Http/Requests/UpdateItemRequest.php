<?php

namespace App\Http\Requests;

class UpdateItemRequest extends StoreItemRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        if ($this->input('starts_at') ===
            $this->route('item')->starts_at->format('Y-m-d\TH:i')) {
            $rules['starts_at'] = ['required', 'date_format:Y-m-d\TH:i'];
        }

        return $rules;
    }
}
