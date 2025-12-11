<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Rules\YouTubeOrVimeoUrl;

class QuestionRequest extends FormRequest
{
    /**
     * Normalize incoming data before validation.
     * - Map UI value 'fill_blank' to DB-supported 'short_answer'.
     */
    protected function prepareForValidation(): void
    {
        $type = $this->input('type');
        if ($type === 'fill_blank') {
            $this->merge(['type' => 'short_answer']);
        }

        $folderId = $this->input('folder_id');
        if ($folderId !== null) {
            $this->merge(['folder_id' => (int) $folderId]);
        }

        $video = $this->input('video_url');
        if ($video !== null && !filter_var($video, FILTER_VALIDATE_URL)) {
            $this->merge(['video_url' => null]);
        }
    }

    public function authorize(): bool
    {
        return true; // غيّرها لو عندك صلاحيات
    }

    public function rules(): array
    {
        // لو كان POST => إنشاء
        // لو كان PUT/PATCH => تعديل
        $isUpdate = in_array($this->method(), ['PUT', 'PATCH']);


        


        return [
            'name' => ['nullable', 'string', 'max:255'],
            'explanation' => 'nullable|string',
            'question_text_en' => 'nullable|string',
            'question_text' => [$isUpdate ? 'sometimes' : 'required', 'string'],
            'type' => [$isUpdate ? 'sometimes' : 'required', Rule::in(['multiple_choice', 'true_false', 'short_answer', 'essay'])],
            'difficulty_level' => 'nullable|string',
            'points' => [$isUpdate ? 'sometimes' : 'required', 'integer', 'min:1', 'max:100'],
            // تمت إزالة المادة والصف من الإنشاء
            'lesson_id' => 'nullable|exists:lessons,id',
            // إضافة اختيار مجلد بنك الأسئلة
            'folder_id' => [$isUpdate ? 'sometimes' : 'required', 'integer', 'exists:question_bank_folders,id'],
            'video_url' => ['nullable', 'url', new YouTubeOrVimeoUrl()],
            'video_visibility' => ['nullable', Rule::in(['on_correct', 'on_wrong', 'always'])],
            'correct_answer_image' => ['nullable', 'string'],
            'options' => 'nullable|array|min:2',
            'options.*.option_text' => 'nullable|string',
            //'options.*.text_en' => 'nullable|string',
            'options.*.is_correct' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'question_text.required' => 'نص السؤال مطلوب.',
            'type.required' => 'نوع السؤال مطلوب.',
            'type.in' => 'نوع السؤال يجب أن يكون من: multiple_choice, true_false, short_answer, essay.',
            'difficulty_level.required' => 'مستوى الصعوبة مطلوب.',
            'difficulty_level.in' => 'مستوى الصعوبة يجب أن يكون (easy, medium, hard).',
            'points.required' => 'عدد النقاط مطلوب.',
            'points.integer' => 'عدد النقاط يجب أن يكون رقم صحيح.',
            'folder_id.required' => 'المجلد مطلوب.',
            'folder_id.exists' => 'المجلد غير موجود.',
            'options.array' => 'الاختيارات يجب أن تكون في شكل مصفوفة.',
            'options.min' => 'يجب إدخال اختيارين على الأقل.',
        ];
    }
}
