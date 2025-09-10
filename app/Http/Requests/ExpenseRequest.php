<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest {
    public function authorize(){ return auth()->check(); }
    public function rules(){
        return [
            'amount' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'spent_at' => 'required|date',
        ];
    }
}
