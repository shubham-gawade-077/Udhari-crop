@extends('layouts.app')

@section('title', 'Staff | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="staff-profile-form" method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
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
                                <img id="profile-picture-preview" src="{{ asset('assets/images/generic/profile-picture.jpeg')}}" alt="Profile Preview" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd; cursor:pointer;" />
                            </div>
                            <input class="form-control" id="profile_picture" name="profile_picture" type="file" accept="image/*" style="display:none;" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="full-name">Full Name</label>
                            <input class="form-control" id="full-name" name="full_name" type="text" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="username">Username</label>
                            <input class="form-control" id="username" name="username" type="text" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="password">Password</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="email1">Email</label>
                            <input class="form-control" id="email1" name="email" type="email" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="email2">Phone</label>
                            <input class="form-control" id="email2" name="phone" type="text" />
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label" for="designation">Designation</label>
                            <select class="form-control" id="designation" name="designation">
                                <option value="">Select Designation</option>
                                <option value="Manager">Manager</option>
                                <option value="Team Lead">Team Lead</option>
                                <option value="Developer">Developer</option>
                                <option value="Designer">Designer</option>
                                <option value="QA">QA</option>
                                <option value="HR">HR</option>
                                <option value="Other">Other</option>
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
                            $oldCompany = old('company', ['']);
                            $oldPosition = old('position', ['']);
                            $oldCity = old('city', ['']);
                            $oldExpDescription = old('exp_description', ['']);
                            $oldExperienceFrom = old('experience_from', ['']);
                            $oldExperienceTo = old('experience_to', ['']);
                            $oldExperienceCurrent = old('experience_current', []);
                            $count = max(
                                count($oldCompany),
                                count($oldPosition),
                                count($oldCity),
                                count($oldExpDescription),
                                count($oldExperienceFrom),
                                count($oldExperienceTo),
                                count($oldExperienceCurrent)
                            );
                            if ($count === 0) $count = 1;
                        @endphp
                        @for ($i = 0; $i < $count; $i++)
                        <div class="experience-item row g-3 mb-3 border-bottom pb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="company[]">Company</label>
                                <input class="form-control form-control-sm" name="company[]" type="text" value="{{ old('company.' . $i) }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="position[]">Position</label>
                                <input class="form-control form-control-sm" name="position[]" type="text" value="{{ old('position.' . $i) }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="city[]">City</label>
                                <input class="form-control form-control-sm" name="city[]" type="text" value="{{ old('city.' . $i) }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="exp_description[]">Description</label>
                                <textarea class="form-control form-control-sm" name="exp_description[]" rows="2">{{ old('exp_description.' . $i) }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="experience_from[]">From</label>
                                <input class="form-control form-control-sm datetimepicker" name="experience_from[]" type="text" placeholder="dd/mm/yy" value="{{ old('experience_from.' . $i) }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="experience_to[]">To</label>
                                <input class="form-control form-control-sm datetimepicker" name="experience_to[]" type="text" placeholder="dd/mm/yy" value="{{ old('experience_to.' . $i) }}" />
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="form-check mb-0 lh-1 mt-4">
                                    <input class="form-check-input" type="checkbox" name="experience_current[]" value="1" {{ old('experience_current.' . $i) ? 'checked' : '' }} />
                                    <label class="form-check-label mb-0" for="experience_current[]">Current</label>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center justify-content-end mt-4">
                                <button type="button" class="btn btn-danger btn-sm remove-experience-btn" style="display:none">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <!-- Example Experience List (Static preview data) -->
                    {{-- Place your static experience preview here as-is --}}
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
                            $oldSchool = old('school', ['']);
                            $oldDegree = old('degree', ['']);
                            $oldField = old('field', ['']);
                            $oldEduFrom = old('edu_from', ['']);
                            $oldEduTo = old('edu_to', ['']);
                            $eduCount = max(
                                count($oldSchool),
                                count($oldDegree),
                                count($oldField),
                                count($oldEduFrom),
                                count($oldEduTo)
                            );
                            if ($eduCount === 0) $eduCount = 1;
                        @endphp
                        @for ($j = 0; $j < $eduCount; $j++)
                        <div class="education-item row g-3 mb-3 border-bottom pb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="school[]">School</label>
                                <input class="form-control form-control-sm" name="school[]" type="text" value="{{ old('school.' . $j) }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="degree[]">Degree</label>
                                <input class="form-control form-control-sm" name="degree[]" type="text" value="{{ old('degree.' . $j) }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="field[]">Field</label>
                                <input class="form-control form-control-sm" name="field[]" type="text" value="{{ old('field.' . $j) }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="edu_from[]">From</label>
                                <input class="form-control form-control-sm datetimepicker" name="edu_from[]" type="text" placeholder="dd/mm/yy" value="{{ old('edu_from.' . $j) }}" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="edu_to[]">To</label>
                                <input class="form-control form-control-sm datetimepicker" name="edu_to[]" type="text" placeholder="dd/mm/yy" value="{{ old('edu_to.' . $j) }}" />
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-end mt-4">
                                <button type="button" class="btn btn-danger btn-sm remove-education-btn" style="display:none">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        @endfor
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
                            $oldDocNames = old('document_names', ['']);
                            $docCount = count($oldDocNames);
                            if ($docCount === 0) $docCount = 1;
                        @endphp
                        @for ($k = 0; $k < $docCount; $k++)
                        <div class="education-document-upload row g-2 mb-2">
                            <div class="col-6">
                                <input class="form-control" name="document_names[]" type="text" placeholder="Document Name" value="{{ old('document_names.' . $k) }}" />
                            </div>
                            <div class="col-5">
                                <input class="form-control" name="documents_path[]" type="file" />
                            </div>
                            <div class="col-1 d-flex align-items-center">
                                <button type="button" class="btn btn-danger btn-sm remove-education-document-btn" style="display:none"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Create</button>
            </div>
        </form>
    </div>
</div>      
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <!-- Custom Staff Form Validation -->
    <script src="{{ asset('assets/js/staff/staff-form-validation.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Show file input when preview image is clicked
            $('#profile-picture-preview').on('click', function() {
                $('#profile_picture').trigger('click');
            });
            // Profile Picture Preview
            $('#profile_picture').on('change', function(e) {
                const [file] = this.files;
                if (file) {
                    $('#profile-picture-preview').attr('src', URL.createObjectURL(file));
                } else {
                    $('#profile-picture-preview').attr('src', 'https://via.placeholder.com/120x120?text=Preview');
                }
            });
            // Education Document Add/Remove (Separate Section)
            $('#add-education-document-btn').on('click', function() {
                var $list = $('#education-documents-list');
                var $clone = $list.find('.education-document-upload:first').clone(false, false);
                $clone.find('input').val('');
                $clone.find('.remove-education-document-btn').show();
                $list.append($clone);
                $list.find('.education-document-upload').first().find('.remove-education-document-btn').hide();
                $clone.find('.flatpickr').each(function () {
                    flatpickr(this, {
                        dateFormat: 'Y-m-d'
                    });
                });
            });
            $(document).on('click', '.remove-education-document-btn', function() {
                var $list = $('#education-documents-list');
                if ($list.find('.education-document-upload').length > 1) {
                    $(this).closest('.education-document-upload').remove();
                    $list.find('.education-document-upload').first().find('.remove-education-document-btn').hide();
                }
            });
            $('#education-documents-list').each(function() {
                $(this).find('.education-document-upload').first().find('.remove-education-document-btn').hide();
            });
            
            $('#add-experience-btn').on('click', function () {
                var $clone = $('.experience-item:first').clone(false, false);

                // Reset fields
                $clone.find('input, textarea').each(function () {
                    if ($(this).is(':checkbox')) {
                        $(this).prop('checked', false);
                    } else {
                        $(this).val('');
                    }
                });

                // ✅ Remove previous Flatpickr instance
                $clone.find('.flatpickr-input').each(function () {
                    if (this._flatpickr) {
                        this._flatpickr.destroy();
                    }
                    $(this).removeClass('flatpickr-input').removeAttr('readonly data-listener-added');
                });

                // Remove ID attributes to avoid duplication
                $clone.find('[id]').removeAttr('id');

                // Show remove button
                $clone.find('.remove-experience-btn').show();

                // Append the clone
                $('#experiences-list').append($clone);

                // Hide remove button on the first item
                $('.experience-item').first().find('.remove-experience-btn').hide();

                // ✅ Reinitialize Flatpickr on the new clone
                $clone.find('.datetimepicker').each(function () {
                    flatpickr(this, {
                        dateFormat: 'd/m/y'
                    });
                });
            });


            // Remove Experience
            $(document).on('click', '.remove-experience-btn', function() {
                if ($('.experience-item').length > 1) {
                    $(this).closest('.experience-item').remove();
                    $('.experience-item').first().find('.remove-experience-btn').hide();
                }
            });
            
            $('#add-education-btn').on('click', function () {
                var $clone = $('.education-item:first').clone(false, false);

                // Clear input values
                $clone.find('input, textarea').each(function () {
                    if ($(this).is(':checkbox')) {
                        $(this).prop('checked', false);
                    } else {
                        $(this).val('');
                    }
                });

                // 🧼 Remove old flatpickr instances and attributes
                $clone.find('.flatpickr-input').each(function () {
                    if (this._flatpickr) {
                        this._flatpickr.destroy();
                    }
                    $(this).removeClass('flatpickr-input')
                        .removeAttr('readonly')
                        .removeAttr('data-listener-added');
                });

                // Remove duplicate IDs
                $clone.find('[id]').removeAttr('id');

                // Show remove button on the new item
                $clone.find('.remove-education-btn').show();

                // Append the new education item
                $('#educations-list').append($clone);

                // Hide remove button on first item
                $('.education-item').first().find('.remove-education-btn').hide();

                // ✅ Reinitialize Flatpickr
                $clone.find('.datetimepicker').each(function () {
                    flatpickr(this, {
                        dateFormat: 'd/m/Y' // or your preferred format
                    });
                });
            });

            // Remove Education
            $(document).on('click', '.remove-education-btn', function() {
                if ($('.education-item').length > 1) {
                    $(this).closest('.education-item').remove();
                    $('.education-item').first().find('.remove-education-btn').hide();
                }
            });
            // Hide remove buttons for first item on load
            $('.experience-item').first().find('.remove-experience-btn').hide();
            $('.education-item').first().find('.remove-education-btn').hide();
        });
    </script>
@endpush