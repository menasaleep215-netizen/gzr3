<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير محاولات الاختبارات</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; direction: rtl; }
        h2 { margin: 0 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: right; }
        th { background: #f5f5f5; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; color: #fff; }
        .bg-success { background: #198754; }
        .bg-warning { background: #ffc107; color: #000; }
        .bg-danger { background: #dc3545; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:12px;">
        <button onclick="window.print()">طباعة/حفظ PDF</button>
    </div>
    <h2>تقرير محاولات الاختبارات</h2>
    <table>
        <thead>
            <tr>
                <th>الطالب</th>
                <th>الدورة</th>
                <th>الدرس</th>
                <th>النتيجة</th>
                <th>النسبة</th>
                <th>عدد الصحيحة/الإجمالي</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attempts as $attempt)
                @php($pct = (int)($attempt->percentage ?? 0))
                <tr>
                    <td>{{ optional($attempt->student)->name }}</td>
                    <td>{{ optional(optional($attempt->lesson)->course)->name }}</td>
                    <td>{{ optional($attempt->lesson)->title }}</td>
                    <td>{{ (int) $attempt->score }} / {{ (int) $attempt->max_score }}</td>
                    <td>
                        <span class="badge {{ $pct >= 80 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger') }}">{{ $pct }}%</span>
                    </td>
                    <td>{{ (int) $attempt->correct_answers }} / {{ (int) $attempt->total_questions }}</td>
                    <td>{{ optional($attempt->attempted_at)->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">لا توجد محاولات.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
