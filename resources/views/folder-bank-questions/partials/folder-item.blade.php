<div class="accordion-item">
    <h2 class="accordion-header" id="heading-{{ $folder->id }}">
        <button class="accordion-button collapsed w-100" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $folder->id }}" aria-expanded="false" aria-controls="collapse-{{ $folder->id }}">
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-folder me-2 text-secondary"></i>
                    <span class="fw-semibold">{{ $folder->name }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php
                        $questionsCount = $folder->questions_count ?? $folder->questions()->count();
                        $childrenCount = $folder->children->count();
                    @endphp
                    @if($questionsCount > 0)
                        <span class="badge rounded-pill text-secondary">{{ $questionsCount }} سؤال</span>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('folder-bank-questions.index', ['selected_folder_id' => $folder->id]) }}" class="btn btn-sm btn-light border" title="عرض داخل الصفحة">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('questions.create', ['folder_id' => $folder->id]) }}" class="btn btn-sm btn-light border" title="إضافة سؤال">
                        <i class="fas fa-plus"></i>
                    </a>
                    <a href="{{ route('folder-bank-questions.create', ['parent_id' => $folder->id]) }}" class="btn btn-sm btn-light border" title="إضافة مجلد فرعي">
                        <i class="fas fa-folder-plus"></i>
                    </a>
                    <a href="{{ route('folder-bank-questions.edit', $folder) }}" class="btn btn-sm btn-light border" title="تعديل">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-light border" onclick="deleteFolder({{ $folder->id }}, '{{ addslashes($folder->name) }}')" title="حذف">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </button>
    </h2>
    <div id="collapse-{{ $folder->id }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $folder->id }}">
        <div class="accordion-body">
            @if($folder->description)
                <p class="text-muted mb-2">{{ Str::limit($folder->description, 140) }}</p>
            @endif

            @if($folder->children->count() > 0)
                <div class="accordion accordion-flush ms-3">
                    @foreach($folder->children as $child)
                        @include('folder-bank-questions.partials.folder-item', ['folder' => $child, 'level' => $level + 1])
                    @endforeach
                </div>
            @else
                <div class="text-muted">لا توجد مجلدات فرعية.</div>
            @endif
        </div>
    </div>
</div>