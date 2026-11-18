<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreItemRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:255','unique:items,name'],'category_id'=>['nullable','exists:categories,id'],'description'=>['nullable','string'],'unit'=>['required','string','max:50'],'quantity'=>['required','integer','min:0'],'low_stock_threshold'=>['required','integer','min:0']]; }
    public function messages(): array { return ['name.unique'=>'An item with this name already exists.','quantity.min'=>'Initial quantity cannot be negative.']; }
}
