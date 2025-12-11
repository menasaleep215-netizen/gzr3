<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionApiController extends Controller
{
    /**
     * تصفية الأسئلة حسب المعايير المحددة
     */
    public function filter(Request $request)
    {
        $query = Question::with(['subject', 'creator'])
            ->where('is_active', true);

        // تصفية حسب المادة
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        // تصفية حسب المرحلة التعليمية
        if ($request->filled('educational_stage_id')) {
            $query->where('educational_stage_id', $request->educational_stage_id);
        }

        // تصفية حسب الصف
        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        // تصفية حسب مستوى الصعوبة
        if ($request->filled('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }
        
        // تصفية حسب مستوى الصعوبة (اسم بديل)
        if ($request->filled('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }

        // تصفية حسب نوع السؤال
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // تصفية حسب المجلد (يدعم الربط المباشر عبر folder_id والربط عبر pivot)
        if ($request->filled('folder_id')) {
            $folderId = $request->folder_id;
            
            if (is_array($folderId)) {
                $query->where(function($q) use ($folderId) {
                    $q->whereIn('folder_id', $folderId)
                      ->orWhereHas('bankFolders', function($bf) use ($folderId) {
                          $bf->whereIn('question_bank_folders.id', $folderId);
                      });
                });
            } else {
                $query->where(function($q) use ($folderId) {
                    $q->where('folder_id', $folderId)
                      ->orWhereHas('bankFolders', function($bf) use ($folderId) {
                          $bf->where('question_bank_folders.id', $folderId);
                      });
                });
            }
        }

        $limit = $request->get('limit', 50);
        $questions = $query->limit($limit)->get();

        // تنسيق البيانات للإرجاع
        $formattedQuestions = $questions->map(function ($question) {
            return [
                'id' => $question->id,
                'question_text' => $question->question_text,
                'type' => $question->type,
                'difficulty' => $question->difficulty_level,
                'points' => $question->points ?? 1,
                'subject_name' => $question->subject->name ?? '',
                'creator_name' => $question->creator->name ?? ''
            ];
        });

        return response()->json($formattedQuestions);
    }

    /**
     * الحصول على تفاصيل سؤال محدد
     */
    public function show($id)
    {
        $question = Question::with(['subject', 'creator', 'choices'])
            ->where('is_active', true)
            ->findOrFail($id);

        return response()->json([
            'id' => $question->id,
            'question_text' => $question->question_text,
            'type' => $question->type,
            'difficulty' => $question->difficulty_level,
            'points' => $question->points ?? 1,
            'subject_name' => $question->subject->name ?? '',
            'creator_name' => $question->creator->name ?? '',
            'choices' => $question->choices ?? []
        ]);
    }
}