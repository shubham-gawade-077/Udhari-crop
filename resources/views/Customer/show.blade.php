@extends('layouts.app')

@section('title', 'Client Details | Udhari CRM Dashboard')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-12 col-md-12">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-primary shadow">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
        <div class="card mb-4 shadow rounded-4 border-0">
            <div class="card-header bg-primary text-white rounded-top-4">
                <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i>Client Details</h4>
            </div>
            <div class="card-body bg-light">
                <div class="row g-4">
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-id-card me-1"></i> Full Name</label>
                        <div class="fs-5">{{ $customer->name }}</div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-user me-1"></i> Username</label>
                        <div>{{ $customer->username }}</div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-envelope me-1"></i> Email</label>
                        <div>{{ $customer->email }}</div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                        <div>{{ $customer->phone }}</div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-user-tag me-1"></i> Client Type</label>
                        <div>
                            <span class="badge bg-info text-dark">{{ $customer->userable->customer_type ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 mb-2">
                        <label class="form-label fw-bold text-secondary"><i class="fas fa-layer-group me-1"></i> Category</label>
                        <div>
                            <span class="badge bg-warning text-dark">{{ $customer->userable->category ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="col-12 mb-3">
                            <div class="card border-0 shadow-sm rounded-3 bg-white">
                                <div class="card-header bg-info bg-opacity-10 rounded-top-3 py-2">
                                    <label class="form-label fw-bold text-secondary mb-0">
                                        <i class="fas fa-users me-1 text-info"></i> Contact Persons & Numbers
                                    </label>
                                </div>
                                <div class="card-body py-3">
                                    @php
                                        $contactPersons = $customer->userable->contact_person ?? '[]';
                                        $contactNumbers = $customer->userable->alternate_mobiles ?? '[]';
                                        $persons = is_array($contactPersons) ? $contactPersons : json_decode($contactPersons, true);
                                        $numbers = is_array($contactNumbers) ? $contactNumbers : json_decode($contactNumbers, true);
                                    @endphp
                                    @if((isset($contactPersons) && is_array($contactPersons) && count($persons)) || (isset($contactNumbers) && is_array($contactNumbers) && count($numbers)))
                                        <div class="row fw-bold text-muted mb-2">
                                            <div class="col-lg-5 col-6"><i class="fas fa-user me-1"></i> Name</div>
                                            <div class="col-lg-5 col-6"><i class="fas fa-phone-alt me-1"></i> Number</div>
                                        </div>
                                        @for($i = 0; $i < max(count($numbers)); $i++)
                                            <div class="row align-items-center mb-1">
                                                <div class="col-lg-5 col-6">
                                                    <span class="badge bg-light text-dark px-3 py-2 shadow-sm"><i class="fas fa-user-circle me-1 text-primary"></i> {{ $persons[$i] ?? '-' }}</span>
                                                </div>
                                                <div class="col-lg-5 col-6">
                                                    <span class="badge bg-light text-dark px-3 py-2 shadow-sm"><i class="fas fa-mobile-alt me-1 text-success"></i> {{ $numbers[$i] ?? '-' }}</span>
                                                </div>
                                            </div>
                                        @endfor
                                    @else
                                        <div class="text-center text-muted py-2">No contact persons or numbers available.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="row g-3 p-3 rounded-3 bg-white shadow-sm mb-2">
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-home me-1"></i> House / Shop / Office No.</label>
                                    <div>{{ $customer->userable->house_no ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-road me-1"></i> Street / Landmark</label>
                                    <div>{{ $customer->userable->street ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-map-marker-alt me-1"></i> Area / Locality</label>
                                    <div>{{ $customer->userable->area ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-city me-1"></i> City / Town</label>
                                    <div>{{ $customer->userable->city ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-mail-bulk me-1"></i> Pincode</label>
                                    <div>{{ $customer->userable->pincode ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-flag me-1"></i> State</label>
                                    <div>{{ $customer->userable->state ?? '-' }}</div>
                                </div>
                                <div class="col-lg-4 col-md-6 mb-2">
                                    <label class="form-label fw-bold text-secondary"><i class="fas fa-globe me-1"></i> Country</label>
                                    <div>{{ $customer->userable->country ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 mb-2">
                            <div class="col-12 mb-2">
                                <div class="row g-3">
                                    <div class="col-lg-4 col-md-6 mb-2">
                                        <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                                            <div class="card-body py-2 d-flex flex-column justify-content-center align-items-center">
                                                <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-file-invoice me-1 text-warning"></i> GST Number</label>
                                                <span class="badge bg-light text-dark px-3 py-2 shadow-sm"><i class="fas fa-receipt me-1 text-warning"></i> {{ $customer->userable->gst_number ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 mb-2">
                                        <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                                            <div class="card-body py-2 d-flex flex-column justify-content-center align-items-center">
                                                <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-id-badge me-1 text-info"></i> PAN Number</label>
                                                <span class="badge bg-light text-dark px-3 py-2 shadow-sm"><i class="fas fa-id-card me-1 text-info"></i> {{ $customer->userable->pan_number ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 mb-2">
                                        <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                                            <div class="card-body py-2 d-flex flex-column justify-content-center align-items-center">
                                                <label class="form-label fw-bold text-secondary mb-1"><i class="fas fa-briefcase me-1 text-success"></i> Business Type</label>
                                                <span class="badge bg-success px-3 py-2 shadow-sm"><i class="fas fa-industry me-1 text-white"></i> {{ $customer->userable->business_type ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
