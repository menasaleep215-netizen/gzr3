<?php

namespace App\Http\Controllers;

use App\Models\QuestionBankFolder;
use Illuminate\Http\Request;

class QuestionBankFolderController extends Controller
{
    public function index(Request $request)
    {
        $folders = QuestionBankFolder::with('children')
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();

        return view('questions.folders.index', compact('folders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:question_bank_folders,id',
            'order' => 'nullable|integer|min:0',
        ]);

        $depth = 0;
        if (!empty($validated['parent_id'])) {
            $parent = QuestionBankFolder::find($validated['parent_id']);
            $depth = ($parent?->depth ?? 0) + 1;
        }
        $validated['depth'] = $depth;
        $validated['order'] = $validated['order'] ?? 0;

        $folder = QuestionBankFolder::create($validated);

        return redirect()->back()->with('success', 'تم إنشاء المجلد بنجاح');
    }

    public function apiTree(Request $request)
    {
        $roots = QuestionBankFolder::query()
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();

        $buildNode = function (QuestionBankFolder $folder) use (&$buildNode) {
            $node = [
                'id' => $folder->id,
                'name' => $folder->name,
                'depth' => $folder->depth,
                'children' => [],
            ];
            $children = QuestionBankFolder::where('parent_id', $folder->id)->orderBy('order')->get();
            foreach ($children as $child) {
                $node['children'][] = $buildNode($child);
            }
            return $node;
        };

        $tree = [];
        foreach ($roots as $root) {
            $tree[] = $buildNode($root);
        }

        return response()->json($tree);
    }

    public function show(QuestionBankFolder $folder)
    {
        $folder->load(['children', 'questions' => function ($q) {
            $q->orderBy('created_at', 'desc')->limit(20);
        }]);

        return view('questions.folders.show', compact('folder'));
    }
}