@extends('layouts.app')

@section('title', 'Edit Staff | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="staff-profile-form" method="POST" action="{{ route('staff.update', $staff->id) }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            @method('PUT')
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Profile Settings</h5>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <!-- Profile Picture Upload with Preview -->
                        <div class="col-lg-12">
                            <label class="form-label" for="profile_picture">Profile Picture</label>
                            <div class="mb-2">
                                <img id="profile-picture-preview" src="{{ asset('storage/' . $staff->userable->profile_picture)?? asset('assets/images/generic/profile-picture.jpeg') }}" alt="Profile Preview" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd; cursor:pointer;" />
                            </div>
                            <input class="form-control" id="profile_picture" name="profile_picture" type="file" accept="image/*" style="display:none;" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="full-name">Full Name</label>
                            <input class="form-control" id="full-name" name="full_name" type="text" value="{{ old('name', $staff->name) }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="username">Username</label>
                            <input class="form-control" id="username" name="username" type="text" value="{{ old('username', $staff->username) }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="email1">Email</label>
                            <input class="form-control" id="email1" name="email" type="email" value="{{ old('email', $staff->email) }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="email2">Phone</label>
                            <input class="form-control" id="email2" name="phone" type="text" value="{{ old('phone', $staff->phone) }}" />
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label" for="designation">Designation</label>
                            <select class="form-control" id="designation" name="designation">
                                <option value="">Select Designation</option>
                                <option value="Manager" {{ old('designation', $staff->userable->designation) == 'Manager' ? 'selected' : '' }}>Manager</option>
                                <option value="Team Lead" {{ old('designation', $staff->userable->designation) == 'Team Lead' ? 'selected' : '' }}>Team Lead</option>
                                <option value="Developer" {{ old('designation', $staff->userable->designation) == 'Developer' ? 'selected' : '' }}>Developer</option>
                                <option value="Designer" {{ old('designation', $staff->userable->designation) == 'Designer' ? 'selected' : '' }}>Designer</option>
                                <option value="QA" {{ old('designation', $staff->userable->designation) == 'QA' ? 'selected' : '' }}>QA</option>
                                <option value="HR" {{ old('designation', $staff->userable->designation) == 'HR' ? 'selected' : '' }}>HR</option>
                                <option value="Other" {{ old('designation', $staff->userable->designation) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Experiences -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Experiences</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-experience-btn">
                        <i class="fas fa-plus"></i> Add More
                    </button>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div id="experiences-list">
                        @php
                            $experiences = old('company') ? collect(old('company'))->map(function($company, $i) use ($staff) {
                                return [
                                    'company' => old('company.' . $i),
                                    'position' => old('position.' . $i),
                                    'city' => old('city.' . $i),
                                    'exp_description' => old('exp_description.' . $i),
                                    'experience_from' => old('experience_from.' . $i),
                                    'experience_to' => old('experience_to.' . $i),
                                    'experience_current' => old('experience_current.' . $i),
                                ];
                            }) : ($staff->userable->experiences ?? collect([['company'=>'','position'=>'','city'=>'','exp_description'=>'','experience_from'=>'','experience_to'=>'','experience_current'=>false]]));
                        @endphp
                        @foreach($experiences as $i => $exp)
                        <div class="experience-item row g-3 mb-3 border-bottom pb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="company[{{ $i }}]">Company</label>
                                <input class="form-control form-control-sm" name="company[{{ $i }}]" type="text" value="{{ $exp['company'] ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="position[{{ $i }}]">Position</label>
                                <input class="form-control form-control-sm" name="position[{{ $i }}]" type="text" value="{{ $exp['position'] ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city[{{ $i }}]">City</label>
                                <input class="form-control form-control-sm" name="city[{{ $i }}]" type="text" value="{{ $exp['city'] ?? '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="exp_description[{{ $i }}]">Description</label>
                                <textarea class="form-control form-control-sm" name="exp_description[{{ $i }}]" rows="2">{{ $exp['description'] ?? '' }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="experience_from[{{ $i }}]">From</label>
                                <input class="form-control form-control-sm datetimepicker" name="experience_from[{{ $i }}]" type="text" placeholder="dd/mm/yy" value="{{ $exp['from'] ?? '' }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="experience_to[{{ $i }}]">To</label>
                                <input class="form-control form-control-sm datetimepicker" name="experience_to[{{ $i }}]" type="text" placeholder="dd/mm/yy" value="{{ $exp['to'] ?? '' }}" />
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="form-check mb-0 lh-1 mt-4">
                                    <input class="form-check-input" type="checkbox" name="experience_current[{{ $i }}]" value="1" {{ !empty($exp['current']) ? 'checked' : '' }} />
                                    <label class="form-check-label mb-0" for="experience_current[{{ $i }}]">Current</label>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center justify-content-end mt-4">
                                <button type="button" class="btn btn-danger btn-sm remove-experience-btn">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Educations -->
            <div class="card mb-3 mb-lg-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Educations</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-education-btn">
                        <i class="fas fa-plus"></i> Add More
                    </button>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div id="educations-list">
                        @php
                            $educations = old('school') ? collect(old('school'))->map(function($school, $j) use ($staff) {
                                return [
                                    'school' => old('school.' . $j),
                                    'degree' => old('degree.' . $j),
                                    'field' => old('field.' . $j),
                                    'edu_from' => old('edu_from.' . $j),
                                    'edu_to' => old('edu_to.' . $j),
                                ];
                            }) : ($staff->userable->educations ?? collect([['school'=>'','degree'=>'','field'=>'','edu_from'=>'','edu_to'=>'']]));
                        @endphp
                        @foreach($educations as $j => $edu)
                        <div class="education-item row g-3 mb-3 border-bottom pb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="school[{{ $j }}]">School</label>
                                <input class="form-control form-control-sm" name="school[{{ $j }}]" type="text" value="{{ $edu['school'] ?? '' }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="degree[{{ $j }}]">Degree</label>
                                <input class="form-control form-control-sm" name="degree[{{ $j }}]" type="text" value="{{ $edu['degree'] ?? '' }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="field[{{ $j }}]">Field</label>
                                <input class="form-control form-control-sm" name="field[{{ $j }}]" type="text" value="{{ $edu['field'] ?? '' }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="edu_from[{{ $j }}]">From</label>
                                <input class="form-control form-control-sm datetimepicker" name="edu_from[{{ $j }}]" type="text" placeholder="dd/mm/yy" value="{{ $edu['from'] ?? '' }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="edu_to[{{ $j }}]">To</label>
                                <input class="form-control form-control-sm datetimepicker" name="edu_to[{{ $j }}]" type="text" placeholder="dd/mm/yy" value="{{ $edu['to'] ?? '' }}" />
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-end mt-4">
                                <button type="button" class="btn btn-danger btn-sm remove-education-btn">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Education Documents (Separate Section) -->
            <div class="card mb-3 mb-lg-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Documents</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-education-document-btn">
                        <i class="fas fa-plus"></i> Add More
                    </button>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div id="education-documents-list">
                        @php
                            $documents = old('document_names') ? collect(old('document_names'))->map(function($name, $k) use ($staff) {
                                return [
                                    'name' => old('document_names.' . $k),
                                    'url' => null
                                ];
                            }) : ($staff->userable->documents ?? collect([['name'=>'','url'=>null]]));
                        @endphp
                        @foreach($documents as $k => $doc)
                        <div class="education-document-upload row g-2 mb-2">
                            <div class="col-6">
                                <input class="form-control" name="document_names[]" type="text" placeholder="Document Name" value="{{ $doc['document_name'] ?? '' }}" />
                            </div>
                            <div class="col-5">
                                <input class="form-control" name="documents_path[]" type="file" />
                                <input type="hidden" name="documents_path_old[]" value="{{$doc['document_path']??0}}" />
                                @if(!empty($doc['document_path']))
                                    <a href="{{ asset('storage/' . $doc['document_path']) }}" target="_blank">View Current</a>
                                @endif
                            </div>
                            <div class="col-1 d-flex align-items-center">
                                <button type="button" class="btn btn-danger btn-sm remove-education-document-btn" style="display:none"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/staff/staff-form-validation.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Profile Picture Upload
            $('#profile-picture-preview').on('click', function() {
                $('#profile_picture').trigger('click');
            });
            $('#profile_picture').on('change', function(e) {
                const [file] = this.files;
                if (file) {
                    $('#profile-picture-preview').attr('src', URL.createObjectURL(file));
                }
            });

            // Dynamic Experiences
            function updateExperienceRemoveBtns() {
                $('#experiences-list .remove-experience-btn').show();
                // If no items, add a blank one
                if ($('#experiences-list .experience-item').length === 0) {
                    $('#add-experience-btn').trigger('click');
                }
            }
            updateExperienceRemoveBtns();

            $('#add-experience-btn').on('click', function() {
                let $list = $('#experiences-list');
                let $first = $list.find('.experience-item').first();
                let $clone = $first.length ? $first.clone() : $('<div class="experience-item row g-3 mb-3 border-bottom pb-3">' +
                    '<div class="col-md-6"><label class="form-label" for="company[]">Company</label><input class="form-control form-control-sm" name="company[]" type="text" value="" /></div>' +
                    '<div class="col-md-6"><label class="form-label" for="position[]">Position</label><input class="form-control form-control-sm" name="position[]" type="text" value="" /></div>' +
                    '<div class="col-md-6"><label class="form-label" for="city[]">City</label><input class="form-control form-control-sm" name="city[]" type="text" value="" /></div>' +
                    '<div class="col-md-6"><label class="form-label" for="exp_description[]">Description</label><textarea class="form-control form-control-sm" name="exp_description[]" rows="2"></textarea></div>' +
                    '<div class="col-md-3"><label class="form-label" for="experience_from[]">From</label><input class="form-control form-control-sm datetimepicker" name="experience_from[]" type="text" placeholder="dd/mm/yy" value="" /></div>' +
                    '<div class="col-md-3"><label class="form-label" for="experience_to[]">To</label><input class="form-control form-control-sm datetimepicker" name="experience_to[]" type="text" placeholder="dd/mm/yy" value="" /></div>' +
                    '<div class="col-md-3 d-flex align-items-center"><div class="form-check mb-0 lh-1 mt-4"><input class="form-check-input" type="checkbox" name="experience_current[]" value="1" /><label class="form-check-label mb-0" for="experience_current[]">Current</label></div></div>' +
                    '<div class="col-md-3 d-flex align-items-center justify-content-end mt-4"><button type="button" class="btn btn-danger btn-sm remove-experience-btn"><i class="fas fa-trash"></i> Remove</button></div>' +
                    '</div>');
                $clone.find('input, textarea').each(function() {
                    if ($(this).attr('type') === 'checkbox') {
                        $(this).prop('checked', false);
                    } else {
                        $(this).val('');
                    }
                });
                $list.append($clone);
                updateExperienceRemoveBtns();
            });

            $('#experiences-list').on('click', '.remove-experience-btn', function() {
                let $item = $(this).closest('.experience-item');
                $item.remove();
                updateExperienceRemoveBtns();
            });

            // Dynamic Educations
            function updateEducationRemoveBtns() {
                $('#educations-list .remove-education-btn').show();
                if ($('#educations-list .education-item').length === 0) {
                    $('#add-education-btn').trigger('click');
                }
            }
            updateEducationRemoveBtns();

            $('#add-education-btn').on('click', function() {
                let $list = $('#educations-list');
                let $first = $list.find('.education-item').first();
                let $clone = $first.length ? $first.clone() : $('<div class="education-item row g-3 mb-3 border-bottom pb-3">' +
                    '<div class="col-md-4"><label class="form-label" for="school[]">School</label><input class="form-control form-control-sm" name="school[]" type="text" value="" /></div>' +
                    '<div class="col-md-4"><label class="form-label" for="degree[]">Degree</label><input class="form-control form-control-sm" name="degree[]" type="text" value="" /></div>' +
                    '<div class="col-md-4"><label class="form-label" for="field[]">Field</label><input class="form-control form-control-sm" name="field[]" type="text" value="" /></div>' +
                    '<div class="col-md-3"><label class="form-label" for="edu_from[]">From</label><input class="form-control form-control-sm datetimepicker" name="edu_from[]" type="text" placeholder="dd/mm/yy" value="" /></div>' +
                    '<div class="col-md-3"><label class="form-label" for="edu_to[]">To</label><input class="form-control form-control-sm datetimepicker" name="edu_to[]" type="text" placeholder="dd/mm/yy" value="" /></div>' +
                    '<div class="col-md-6 d-flex align-items-center justify-content-end mt-4"><button type="button" class="btn btn-danger btn-sm remove-education-btn"><i class="fas fa-trash"></i> Remove</button></div>' +
                    '</div>');
                $clone.find('input, textarea').each(function() {
                    $(this).val('');
                });
                $list.append($clone);
                updateEducationRemoveBtns();
            });

            $('#educations-list').on('click', '.remove-education-btn', function() {
                let $item = $(this).closest('.education-item');
                $item.remove();
                updateEducationRemoveBtns();
            });

            // Dynamic Documents
            function updateDocumentRemoveBtns() {
                $('#education-documents-list .remove-education-document-btn').show();
                if ($('#education-documents-list .education-document-upload').length === 0) {
                    $('#add-education-document-btn').trigger('click');
                }
            }
            updateDocumentRemoveBtns();

            $('#add-education-document-btn').on('click', function() {
                let $list = $('#education-documents-list');
                let $first = $list.find('.education-document-upload').first();
                let $clone = $first.length ? $first.clone() : $('<div class="education-document-upload row g-2 mb-2">' +
                    '<div class="col-6"><input class="form-control" name="document_names[]" type="text" placeholder="Document Name" value="" /></div>' +
                    '<div class="col-5"><input class="form-control" name="documents_path[]" type="file" /></div>' +
                    '<div class="col-1 d-flex align-items-center"><button type="button" class="btn btn-danger btn-sm remove-education-document-btn"><i class="fas fa-trash"></i></button></div>' +
                    '</div>');
                $clone.find('input').val('');
                $list.append($clone);
                updateDocumentRemoveBtns();
            });

            $('#education-documents-list').on('click', '.remove-education-document-btn', function() {
                let $item = $(this).closest('.education-document-upload');
                $item.remove();
                updateDocumentRemoveBtns();
            });
        });
    </script>
@endpush
