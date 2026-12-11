<?php

namespace App\Http\Requests;
 use Illuminate\Foundation\Http\FormRequest;
 use Illuminate\Validation\Rule;
 class UpdateCourseRequest extends FormRequest {
     public function authorize(): bool { return \Illuminate\Support\Facades\Gate::allows('manage-course', $this->route('course')); }
     public function rules(): array {
         return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['boolean'],
        ];
     }
 }
