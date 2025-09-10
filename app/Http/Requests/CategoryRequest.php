<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest {
    public function authorize(){ return auth()->check(); }
    public function rules(){
        return [
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'is_default' => 'nullable|boolean'
        ];
    }
}
