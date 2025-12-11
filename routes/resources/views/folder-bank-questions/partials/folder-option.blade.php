<option value="{{ $folder->id }}">{{ $prefix }}{{ $folder->name }}</option>
@if($folder->children->count() > 0)
    @foreach($folder->children as $child)
        @include('folder-bank-questions.partials.folder-option', ['folder' => $child, 'prefix' => $prefix . '── '])
    @endforeach
@endif