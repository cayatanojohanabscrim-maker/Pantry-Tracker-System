<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreDonationRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['donor_id'=>['required','exists:donors,id'],'item_id'=>['required','exists:items,id,deleted_at,NULL'],'quantity'=>['required','integer','min:1'],'date_received'=>['required','date','before_or_equal:today'],'notes'=>['nullable','string']]; }
    public function messages(): array { return ['date_received.before_or_equal'=>'The received date cannot be in the future.','quantity.min'=>'Donation quantity must be at least 1.']; }
}
