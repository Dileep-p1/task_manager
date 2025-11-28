<?php

namespace App\Http\Requests;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
            $task = $this->route('task');
            if (!$task) return;

            if ($task->status === 'done' && $this->status && $this->status !== 'done') {
                $v->errors()->add('status', 'Cannot change status once it is set to done.');
            }

            if ($task->status === 'todo' && $this->status === 'done') {
                $v->errors()->add('status', 'Task must go to in_progress before done.');
            }

            if ($task->status === 'in_progress' && $this->status === 'todo') {
                $v->errors()->add('status', 'Cannot move back to To-Do from In-Progress.');
            }

            if ($this->priority === 'high' && $this->due_date) {
                $due = Carbon::parse($this->due_date);
                if ($due->gt(now()->addDays(7))) {
                    $v->errors()->add('due_date', 'High priority tasks must be due within 7 days.');
                }
            }
        });
    }
}
