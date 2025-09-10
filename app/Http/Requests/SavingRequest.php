<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class SavingRequest extends FormRequest {
    public function authorize(){ return auth()->check(); }
    public function rules(){
        return [
            'goal_name' => 'required|string|max:150',
            'target_amount' => 'required|numeric|min:0',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date'
        ];
    }
}
