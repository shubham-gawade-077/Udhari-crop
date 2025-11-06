@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Industry</h2>
    <form action="{{ route('industry.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Industry Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="parent_id" class="form-label">Parent Industry</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">None</option>
                @foreach(\App\Models\Industry::all() as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Create</button>
        <a href="{{ route('industry.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
