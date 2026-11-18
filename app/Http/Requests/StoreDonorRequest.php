<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreDonorRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array { return ['name'=>['required','string','max:255'],'contact_number'=>['nullable','string','max:50'],'email'=>['nullable','email','max:255'],'address'=>['nullable','string'],'type'=>['required','in:individual,organization,anonymous']]; }
    public function messages(): array { return ['type.in'=>'Please choose a valid donor type.']; }
}
