@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Industry Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $industry->name }}</h5>
            <p class="card-text"><strong>Parent Industry:</strong> {{ $industry->parent ? $industry->parent->name : '-' }}</p>
            <a href="{{ route('industry.edit', $industry->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('industry.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
