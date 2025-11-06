@extends('layouts.app')

@section('title', 'Staff | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 mx-auto">
        <!-- Summary Card -->
        <div class="card mb-4 border-0 shadow-sm bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1 fw-bold text-primary"><i class="fas fa-user-shield me-2"></i>Role Management</h4>
                    <p class="mb-0 text-muted">Create a new role and assign permissions to control staff access.</p>
                </div>
                <div>
                    <span class="badge bg-gradient-primary text-white fs-6 px-3 py-2"><i class="fas fa-lock me-1"></i> Secure & Flexible</span>
                </div>
            </div>
        </div>
        <!-- Divider -->
        <div class="text-center my-3">
            <span class="fw-bold text-secondary"><i class="fas fa-arrow-down"></i></span>
        </div>
        <!-- Role & Permission Create UI -->
        <form id="role-permission-form" method="POST" action="{{ route('role.store') }}" class="mb-4 needs-validation" novalidate>
            @csrf
            <div class="card mb-4 shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white d-flex align-items-center justify-content-between">
                    <div>
                        <i class="fas fa-user-shield fa-lg me-2"></i>
                        <span class="fw-bold">Create Role & Assign Permissions</span>
                    </div>
                    <span class="badge bg-success fs-6 px-3 py-2"><i class="fas fa-lock me-1"></i> Secure</span>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <label class="form-label" for="role_name">
                                <i class="fas fa-id-badge me-1"></i>Role Name
                                <span class="text-danger">*</span>
                                <i class="fas fa-info-circle ms-1" data-bs-toggle="tooltip" title="Enter a unique role name"></i>
                            </label>
                            <input class="form-control form-control-lg" id="role_name" name="role_name" type="text" required />
                            <div class="invalid-feedback">Role name is required.</div>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="role_description">
                                <i class="fas fa-align-left me-1"></i>Description
                                <i class="fas fa-info-circle ms-1" data-bs-toggle="tooltip" title="Describe the role"></i>
                            </label>
                            <input class="form-control form-control-lg" id="role_description" name="role_description" type="text" />
                        </div>
                        <div class="col-lg-12 mt-3">
                            <label class="form-label">
                                <i class="fas fa-key me-1"></i>Assign Permissions
                                <i class="fas fa-info-circle ms-1" data-bs-toggle="tooltip" title="Select permissions for this role"></i>
                            </label>
                            <div class="d-flex align-items-center mb-2 gap-2 flex-wrap">
                                <input type="text" class="form-control w-50" id="permission-search" placeholder="Search permissions...">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="select-all-perms"><i class="fas fa-check-double"></i> Select All</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="deselect-all-perms"><i class="fas fa-times"></i> Deselect All</button>
                            </div>
                            <div class="row" id="permission-list">
                                @php
                                    $groupedPermissions = [];
                                    foreach ($permissions ?? [] as $perm) {
                                        $groupedPermissions[$perm['parent'] ?? 'General'][] = $perm;
                                    }
                                @endphp
                                @foreach($groupedPermissions as $parent => $perms)
                                    <div class="col-12 mb-2">
                                        <div class="fw-bold text-primary mb-1">
                                            <i class="fas fa-folder-open me-1"></i>{{ ucwords(str_replace('_', ' ', $parent)) }}
                                        </div>
                                        <div class="row">
                                            @foreach($perms as $perm)
                                            <div class="col-md-3 mb-2 permission-item">
                                                <div class="form-check form-switch animated-checkbox">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $perm['name'] }}" id="perm_{{ $perm['name'] }}">
                                                    <label class="form-check-label" for="perm_{{ $perm['name'] }}">
                                                        <i class="fas fa-check-circle text-success me-1"></i>
                                                        {{ ucfirst(substr($perm['name'], strpos($perm['name'], '.') + 1)) }}
                                                    </label>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text mt-2">You can assign multiple permissions to this role.</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end bg-light">
                    <button class="btn btn-success px-4 py-2 fw-bold" type="submit">
                        <i class="fas fa-plus-circle me-1"></i> Create Role
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>      
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .bg-gradient-primary {
        background: linear-gradient(90deg, #689b64 0%, #4b8847 100%);
    }
    .form-check-input[type="checkbox"] {
        cursor: pointer;
        transition: box-shadow 0.2s;
    }
    .form-check-input[type="checkbox"]:checked {
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
    }
    .animated-checkbox .form-check-input {
        transition: transform 0.2s;
    }
    .animated-checkbox .form-check-input:checked {
        transform: scale(1.2);
    }
    #permission-search {
        min-width: 180px;
    }
    @media (max-width: 991px) {
        .col-lg-8.mx-auto { width: 100%; }
        #permission-search { width: 100% !important; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Permission search/filter
        $('#permission-search').on('keyup', function() {
            var val = $(this).val().toLowerCase();
            $('#permission-list .permission-item').each(function() {
                var label = $(this).text().toLowerCase();
                $(this).toggle(label.indexOf(val) > -1);
            });
        });

        // Select/Deselect all permissions
        $('#select-all-perms').on('click', function() {
            $('#permission-list .form-check-input').prop('checked', true).trigger('change');
        });
        $('#deselect-all-perms').on('click', function() {
            $('#permission-list .form-check-input').prop('checked', false).trigger('change');
        });

        // Checkbox animation feedback
        $('#permission-list .form-check-input').on('change', function() {
            if (this.checked) {
                $(this).closest('.animated-checkbox').addClass('active');
            } else {
                $(this).closest('.animated-checkbox').removeClass('active');
            }
        });

        // Form validation
        $('#role-permission-form').on('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            $(this).addClass('was-validated');
        });
    });
</script>
@endpush
