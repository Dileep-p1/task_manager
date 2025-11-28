<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'     => 'required|string|min:3',
            'description' => 'nullable|string',
            'priority'  => 'required|in:low,medium,high',
            'status'    => 'in:todo,in_progress,done',
            'due_date'  => 'nullable|date|after_or_equal:today',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {

            $priority = $this->input('priority');
            $dueDate  = $this->input('due_date');

            if ($priority === 'high' && $dueDate) {
                $due = Carbon::parse($dueDate);

                if ($due->gt(now()->addDays(7))) {
                    $v->errors()->add('due_date', 'High priority tasks must be due within 7 days.');
                }
            }
        });
    }
}
