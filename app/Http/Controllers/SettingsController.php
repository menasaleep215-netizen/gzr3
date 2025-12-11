<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    private function ensureSettingsTable(): void
    {
        try {
            if (!Schema::hasTable('settings')) {
                Schema::create('settings', function (Blueprint $table) {
                    $table->id();
                    $table->string('key')->unique();
                    $table->string('value')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    public function edit()
    {
        $this->ensureSettingsTable();
        $rows = DB::table('settings')->whereIn('key', [
            'quiz_bank_count',
            'quiz_duration_minutes',
            'quiz_max_attempts',
            'lesson_quiz_submit_policy',
            'folder_quiz_submit_policy',
            'site_book_image',
        ])->pluck('value', 'key');

        $values = [
            'quiz_bank_count' => (int) ($rows['quiz_bank_count'] ?? 5),
            'quiz_duration_minutes' => (int) ($rows['quiz_duration_minutes'] ?? 20),
            'quiz_max_attempts' => (int) ($rows['quiz_max_attempts'] ?? 1),
            'lesson_quiz_submit_policy' => (string) ($rows['lesson_quiz_submit_policy'] ?? 'any'),
            'folder_quiz_submit_policy' => (string) ($rows['folder_quiz_submit_policy'] ?? 'any'),
            'site_book_image' => (string) ($rows['site_book_image'] ?? ''),
        ];

        return view('dashboard.settings', $values);
    }

    public function update(Request $request)
    {
        $this->ensureSettingsTable();

        $data = $request->validate([
            'quiz_bank_count' => 'required|integer|min:1|max:50',
            'quiz_duration_minutes' => 'required|integer|min:1|max:180',
            'quiz_max_attempts' => 'required|integer|min:1|max:10',
            'lesson_quiz_submit_policy' => 'required|string|in:any,all',
            'folder_quiz_submit_policy' => 'required|string|in:any,all',
            'site_book_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        foreach ($data as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => (string) $val, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        if ($request->hasFile('site_book_image')) {
            $existing = DB::table('settings')->where('key', 'site_book_image')->value('value');
            if ($existing && Storage::disk('public')->exists($existing)) {
                try { Storage::disk('public')->delete($existing); } catch (\Throwable $e) {}
            }
            $path = $request->file('site_book_image')->store('site', 'public');
            DB::table('settings')->updateOrInsert(
                ['key' => 'site_book_image'],
                ['value' => $path, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        return redirect()->route('dashboard.settings.edit')->with('success', 'تم حفظ الإعدادات');
    }
}
