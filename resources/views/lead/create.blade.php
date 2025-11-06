@extends('layouts.app')

@section('title', 'Lead | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="lead-create-form" method="POST" action="{{ route('lead.store') }}" class="row g-3">
            @csrf
            <!-- Lead Details -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Lead Details</h5>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-name">Name</label>
                            <input class="form-control" id="lead-name" name="name" type="text"
                                required value="{{ old('name', $user->name ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-company">Company</label>
                            <input class="form-control" id="lead-company" name="company" type="text"
                                value="{{ old('company', $user->company ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-email">Email</label>
                            <input class="form-control" id="lead-email" name="email" type="email"
                                value="{{ old('email', $user->email ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-phone">Mobile Number</label>
                            <input class="form-control" id="lead-phone" name="mobile" type="text"
                                required value="{{ old('mobile', $user->mobile ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-alternative_number">Alternative Mobile Number(s)</label>
                            <div id="alternative-numbers-group">
                                <div class="input-group mb-2">
                                    <input class="form-control" name="alternative_number[]" type="text" value="{{ old('alternative_number.0') }}" />
                                    <button type="button" class="btn btn-outline-secondary add-alt-number">+</button>
                                </div>
                                @if(is_array(old('alternative_number')) && count(old('alternative_number')) > 1)
                                    @foreach(array_slice(old('alternative_number'), 1) as $i => $alt)
                                        <div class="input-group mb-2">
                                            <input class="form-control" name="alternative_number[]" type="text" value="{{ $alt }}" />
                                            <button type="button" class="btn btn-outline-danger remove-alt-number">-</button>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-location">Location</label>
                            <input class="form-control" id="lead-location" name="location" type="text"
                                value="{{ old('location', $user->location ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-referred_by">Referred By</label>
                            <input class="form-control" id="lead-referred_by" name="referred_by" type="text"
                                value="{{ old('referred_by', $user->referred_by ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-source">Lead Source</label>
                            <select class="form-select" id="lead-source" name="source_id">
                                <option value="">Select Source</option>
                                @foreach($leadSources as $source)
                                    <option value="{{ $source->id }}" {{ old('source_id', $user->source_id ?? '') == $source->id ? 'selected' : '' }}>
                                        {{ $source->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('source_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-service_interest">Service Interest</label>
                            <select class="form-select" id="lead-service_interest" name="service_interest">
                                <option value="">Select</option>
                                <option value="Yes" {{ old('service_interest', $user->service_interest ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ old('service_interest', $user->service_interest ?? '') == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-industry">Industry</label>
                            <select class="form-select" id="lead-industry" name="industry">
                                <option value="">Select Industry</option>
                                @foreach($industries as $industry)
                                    <option value="{{ $industry->id }}" {{ old('industry', $user->industry ?? '') == $industry->id ? 'selected' : '' }}>
                                        {{ $industry->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-subindustry">Subindustry</label>
                            <select class="form-select" id="lead-subindustry" name="subindustry">
                                <option value="">Select Subindustry</option>
                                {{-- Options will be populated by JS --}}
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="lead-leadtype">Type</label>
                            <select class="form-select" id="lead-leadtype" name="leadtype">
                                <option value="">Select Type</option>
                                <option value="mfg" style="color: #007bff;" {{ old('leadtype', $user->leadtype ?? '') == 'mfg' ? 'selected' : '' }}>MFG</option>
                                <option value="tredres" style="color: #28a745;" {{ old('leadtype', $user->leadtype ?? '') == 'tredres' ? 'selected' : '' }}>Tredres</option>
                                <option value="agency" style="color: #dc3545;" {{ old('leadtype', $user->leadtype ?? '') == 'agency' ? 'selected' : '' }}>Agency</option>
                            </select>
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label" for="lead-note">Note</label>
                            <textarea class="form-control" id="lead-note" name="notes" rows="3">{{ old('notes', $user->notes ?? '') }}</textarea>
                            @error('notes') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Create</button>
            </div>
        </form>
    </div>
</div>      
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script>
        $(document).on('keypress', 'input[name="phone"], input[name="alternative_number[]"], input[name="mobile"]', function(e) {
            var charCode = e.which ? e.which : e.keyCode;
            if (charCode < 48 || charCode > 57) {
                e.preventDefault();
            }
        });

        // Industry/Subindustry dependent dropdown
        function populateSubindustries(industryId, selectedSubId = null) {
            const subindustrySelect = $('#lead-subindustry');
            subindustrySelect.empty().append('<option value="">Select Subindustry</option>');
            if (!industryId) return;
            $.ajax({
                url: "{{ route('industry.subindustry', ':industry') }}".replace(':industry', industryId),
                type: 'GET',
                success: function(response) {
                    if (response.success && Array.isArray(response.data)) {
                        response.data.forEach(function(sub) {
                            const selected = selectedSubId == sub.id ? 'selected' : '';
                            subindustrySelect.append(`<option value="${sub.id}" ${selected}>${sub.name}</option>`);
                        });
                    }
                }
            });
        }
        $(document).ready(function() {
            // Add alternative number input
            $('#alternative-numbers-group').on('click', '.add-alt-number', function() {
                $('#alternative-numbers-group').append(
                    `<div class="input-group mb-2">
                        <input class="form-control" name="alternative_number[]" type="text" />
                        <button type="button" class="btn btn-outline-danger remove-alt-number">-</button>
                    </div>`
                );
            });
            // Remove alternative number input
            $('#alternative-numbers-group').on('click', '.remove-alt-number', function() {
                $(this).closest('.input-group').remove();
            });

            // On industry change
            $('#lead-industry').on('change', function() {
                populateSubindustries(this.value);
            });

            // On page load, populate subindustries if industry is preselected
            const initialIndustryId = $('#lead-industry').val();
            const initialSubId = "{{ old('subindustry', $user->subindustry ?? '') }}";
            if (initialIndustryId) {
                populateSubindustries(initialIndustryId, initialSubId);
            }

            $('#lead-create-form').validate({
                rules: {
                    name: { required: true },
                    email: { email: true },
                    mobile: { required: true, digits: true, minlength: 10, maxlength: 15 },
                    'alternative_number[]': { digits: true, minlength: 10, maxlength: 15 },
                    location: { required: false },
                    source_id: { required: true },
                    service_interest: { required: true },
                    industry: { required: true },
                    subindustry: { required: false }, // changed to not required
                    leadtype: { required: false },
                },
                messages: {
                    name: { required: 'Please enter the lead name.' },
                    email: { email: 'Please enter a valid email address.' },
                    mobile: { required: 'Please enter a mobile number.', digits: 'Please enter only digits.', minlength: 'Mobile number must be at least 10 digits.', maxlength: 'Mobile number must not exceed 15 digits.' },
                    'alternative_number[]': { digits: 'Please enter only digits.', minlength: 'Alternative number must be at least 10 digits.', maxlength: 'Alternative number must not exceed 15 digits.' },
                    source_id: { required: 'Please select a source.' },
                    service_interest: { required: 'Please select service interest.' },
                    industry: { required: 'Please select an industry.' }
                    // removed subindustry message
                },
                errorClass: 'text-danger'
            });
        });
    </script>
@endpush