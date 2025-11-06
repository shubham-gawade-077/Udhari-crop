@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Industry</h2>
    <form action="{{ route('industry.update', $industry->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Industry Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $industry->name }}" required>
        </div>
        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Industry</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">None</option>
                @foreach(\App\Models\Industry::where('id', '!=', $industry->id)->get() as $parent)
                    <option value="{{ $parent->id }}" {{ $industry->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('industry.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
