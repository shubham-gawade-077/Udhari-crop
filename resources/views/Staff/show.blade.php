@extends('layouts.app')

@section('title', 'Staff Details | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Profile Details</h5>
            </div>
            <div class="card-body bg-body-tertiary">
                <div class="row g-3">
                    <div class="col-lg-12">
                        <label class="form-label">Profile Picture</label>
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $staff->userable->profile_picture)?? asset('assets/images/generic/profile-picture.jpeg') }}" alt="Profile Picture" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd;" />
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Full Name</label>
                        <div>{{ $staff->name }}</div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Username</label>
                        <div>{{ $staff->username }}</div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Email</label>
                        <div>{{ $staff->email }}</div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Phone</label>
                        <div>{{ $staff->phone }}</div>
                    </div>
                    <div class="col-lg-12">
                        <label class="form-label">Designation</label>
                        <div>{{ $staff->userable->designation }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Experiences -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Experiences</h5>
            </div>
            <div class="card-body bg-body-tertiary">
                @if(!empty($staff->userable->experiences))
                    @foreach($staff->userable->experiences as $exp)
                        <div class="d-flex">
                            <div class="d-flex align-items-center justify-content-center rounded-circle text-white shadow"
                                style="width:56px; height:56px; font-size:2rem;
                                        background: linear-gradient(135deg, #4c8a48 0%, #94b891 100%);
                                        box-shadow: 0 4px 12px rgba(80,80,180,0.15);">
                                {{ strtoupper(substr($exp->company, 0, 1)) }}
                            </div>
                            <div class="flex-1 position-relative ps-3">
                                <h6 class="fs-9 mb-0">{{ $exp->position }}<span data-bs-toggle="tooltip" data-bs-placement="top" title="Verified">
                                        <small class="fa fa-check-circle text-primary" data-fa-transform="shrink-4 down-2"></small>
                                    </span>
                                </h6>
                                <p class="mb-1">
                                    <a href="#!">{{ $exp->company }}</a>
                                </p>
                                <p class="text-1000 mb-0">{{ \Carbon\Carbon::parse($exp->from)->format('M Y')  }} - {{ $exp->experience_current ? 'Current' :  \Carbon\Carbon::parse($exp->to)->format('M Y') }} </p>
                                <p class="text-1000 mb-0">{{ $exp->city }}</p>
                                <div class="border-bottom border-dashed my-3"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div>No experiences found.</div>
                @endif
            </div>
        </div>

        <!-- Educations -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Educations</h5>
            </div>
            <div class="card-body bg-body-tertiary">
                @if(!empty($staff->userable->educations))
                    @foreach($staff->userable->educations as $edu)
                        <div class="d-flex">
                            <div class="d-flex align-items-center justify-content-center rounded-circle text-white shadow"
                                style="width:56px; height:56px; font-size:2rem;
                                        background: linear-gradient(135deg, #4c8a48 0%, #94b891 100%);
                                        box-shadow: 0 4px 12px rgba(80,80,180,0.15);">
                                {{ strtoupper(substr($edu->degree, 0, 1)) }}
                            </div>
                            <div class="flex-1 position-relative ps-3">
                                <h6 class="fs-9 mb-0">{{ $edu->degree }}<span data-bs-toggle="tooltip" data-bs-placement="top" title="Verified">
                                        <small class="fa fa-check-circle text-primary" data-fa-transform="shrink-4 down-2"></small>
                                    </span>
                                </h6>
                                <p class="mb-1">
                                    <a href="#!">{{ $edu->school }}</a>
                                </p>
                                <p class="text-1000 mb-0">{{ \Carbon\Carbon::parse($edu->from)->format('M Y')  }} - {{ $edu->eduerience_current ? 'Current' :  \Carbon\Carbon::parse($edu->to)->format('M Y') }} </p>
                                <p class="text-1000 mb-0">{{ $edu->field }}</p>
                                <div class="border-bottom border-dashed my-3"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div>No educations found.</div>
                @endif
            </div>
        </div>

        <!-- Education Documents -->
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Documents</h5>
            </div>
            <div class="card-body bg-body-tertiary">
                @if(!empty($staff->userable->documents))
                    <div class="row">
                        @foreach($staff->userable->documents as $doc)
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-sm h-100">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-file-alt fa-2x text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">{{ $doc->document_name }}</div>
                                            @if(!empty($doc->document_path))
                                                <a href="{{ asset('storage/' . $doc->document_path)}}" target="_blank" class="btn btn-sm btn-outline-primary mt-2 me-2">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <a href="{{ asset('storage/' . $doc->document_path)}}" download class="btn btn-sm btn-outline-success mt-2">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted">No file uploaded</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div>No documents found.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
