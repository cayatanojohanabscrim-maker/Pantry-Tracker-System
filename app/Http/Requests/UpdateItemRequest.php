<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateItemRequest extends StoreItemRequest {
    public function rules(): array { $rules=parent::rules(); $rules['name']=['required','string','max:255',Rule::unique('items','name')->ignore($this->route('item'))]; return $rules; }
}
