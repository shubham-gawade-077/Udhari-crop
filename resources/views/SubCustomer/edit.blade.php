@extends('layouts.app')

@section('title', 'Customer | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="customer-edit-form" method="POST" action="{{ route('subcustomer.update', $customer->id) }}" class="row g-3">
            @csrf
            @method('PUT')
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Customer Details</h5>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        @if(auth()->user()->roleType === null || auth()->user()->roleType === 2)
                            <div class="col-lg-6">
                                <label class="form-label" for="customer-select">Customer</label>
                                <select class="form-control" id="customer-select" name="client_id" required>
                                    <option value="">Select Customer</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('client_id', $customer->client_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input class="form-control" id="customer-select" value="{{ auth()->user()->id }}" type="hidden" name="client_id">
                        @endif
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-agency">Agency</label>
                            <select class="form-control" id="customer-agency" name="agency_id" readonly>
                                <option value="">Select Agency</option>
                                <option value="0">None</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-name">Name</label>
                            <input class="form-control" id="customer-name" name="name" type="text"
                                required value="{{ old('name', $customer->name ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-email">Email</label>
                            <input class="form-control" id="customer-email" name="email" type="email"
                                required value="{{ old('email', $customer->email ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-mobile">Mobile Number</label>
                            <input class="form-control" id="customer-mobile" name="mobile" type="text"
                                required value="{{ old('mobile', $customer->mobile ?? '') }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Basic Information -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Additional Basic Information</h6>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <div class="col-lg-12">
                            <label class="form-label" for="customer-category">Customer Category</label>
                            <select class="form-select" id="customer-category" name="category">
                                <option value="">Select Category</option>
                                <option value="class_a" {{ old('category', $customer->category ?? '') == 'class_a' ? 'selected' : '' }}>A Class</option>
                                <option value="class_b" {{ old('category', $customer->category ?? '') == 'class_b' ? 'selected' : '' }}>B Class</option>
                                <option value="class_c" {{ old('category', $customer->category ?? '') == 'class_c' ? 'selected' : '' }}>C Class</option>
                                <option value="class_d" {{ old('category', $customer->category ?? '') == 'class_d' ? 'selected' : '' }}>D Class</option>
                                <option value="inactive" {{ old('category', $customer->category ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="no_contact" {{ old('category', $customer->category ?? '') == 'no_contact' ? 'selected' : '' }}>No Contact</option>
                                <option value="payment_cleared" {{ old('category', $customer->category ?? '') == 'payment_cleared' ? 'selected' : '' }}>Payment Cleared</option>
                            </select>
                            @error('category') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Contact Persons & Numbers</label>
                            <div id="contact-person-list">
                                {{-- @php
                                    $contactPersons = old('contact_persons', $customer->contact_persons ?? []);
                                    $contactNumbers = old('contact_numbers', $customer->contact_numbers ?? []);
                                    $contactPersons = is_array($contactPersons) ? $contactPersons : json_decode($contactPersons ?? '[]', true);
                                    $contactNumbers = is_array($contactNumbers) ? $contactNumbers : json_decode($contactNumbers ?? '[]', true);
                                    $maxContacts = max(count($contactPersons), count($contactNumbers), 1);
                                @endphp --}}
                    @php
    $contactPersons = old('contact_persons', $customer->contact_persons ?? []);
    $contactNumbers = old('contact_numbers', $customer->contact_numbers ?? []);

    // जर JSON string असेल तर decode करा
    if (!is_array($contactPersons)) {
        $decoded = json_decode($contactPersons, true);
        $contactPersons = is_array($decoded) ? $decoded : [];
    }

    if (!is_array($contactNumbers)) {
        $decoded = json_decode($contactNumbers, true);
        $contactNumbers = is_array($decoded) ? $decoded : [];
    }

    // count() नेहमी array वरच चालावा
    $maxContacts = max(count($contactPersons ?? []), count($contactNumbers ?? []), 1);
@endphp



                                @for($i = 0; $i < $maxContacts; $i++)
                                    <div class="row mb-2">
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" value="{{ $contactPersons[$i] ?? '' }}" />
                                        </div>
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_numbers[]" type="text" placeholder="Contact Number" value="{{ $contactNumbers[$i] ?? '' }}" />
                                        </div>
                                        <div class="col-lg-2">
                                            @if($i > 0)
                                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeContactPerson(this)">Remove</button>
                                            @endif
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addContactPerson()">Add More</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Address Information</h6>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <div class="col-lg-4">
                            <label class="form-label" for="house-no">House / Shop / Office No.</label>
                            <input class="form-control" id="house-no" name="house_no" type="text"
                                value="{{ old('house_no', $customer->house_no ?? '') }}" />
                            @error('house_no') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="street">Street / Landmark</label>
                            <input class="form-control" id="street" name="street" type="text"
                                value="{{ old('street', $customer->street ?? '') }}" />
                            @error('street') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="area">Area / Locality</label>
                            <input class="form-control" id="area" name="area" type="text"
                                value="{{ old('area', $customer->area ?? '') }}" />
                            @error('area') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="city">City / Town</label>
                            <input class="form-control" id="city" name="city" type="text"
                                value="{{ old('city', $customer->city ?? '') }}" />
                            @error('city') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="pincode">Pincode</label>
                            <input class="form-control" id="pincode" name="pincode" type="text"
                                value="{{ old('pincode', $customer->pincode ?? '') }}" />
                            @error('pincode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="state">State</label>
                            <select class="form-control" id="state" name="state">
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh" {{ old('state', $customer->state ?? '') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" {{ old('state', $customer->state ?? '') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="Assam" {{ old('state', $customer->state ?? '') == 'Assam' ? 'selected' : '' }}>Assam</option>
                                <option value="Bihar" {{ old('state', $customer->state ?? '') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="Chhattisgarh" {{ old('state', $customer->state ?? '') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="Goa" {{ old('state', $customer->state ?? '') == 'Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Gujarat" {{ old('state', $customer->state ?? '') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="Haryana" {{ old('state', $customer->state ?? '') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="Himachal Pradesh" {{ old('state', $customer->state ?? '') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="Jharkhand" {{ old('state', $customer->state ?? '') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                                <option value="Karnataka" {{ old('state', $customer->state ?? '') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="Kerala" {{ old('state', $customer->state ?? '') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="Madhya Pradesh" {{ old('state', $customer->state ?? '') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                                <option value="Maharashtra" {{ old('state', $customer->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="Manipur" {{ old('state', $customer->state ?? '') == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                                <option value="Meghalaya" {{ old('state', $customer->state ?? '') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                                <option value="Mizoram" {{ old('state', $customer->state ?? '') == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                                <option value="Nagaland" {{ old('state', $customer->state ?? '') == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                                <option value="Odisha" {{ old('state', $customer->state ?? '') == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                                <option value="Punjab" {{ old('state', $customer->state ?? '') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Rajasthan" {{ old('state', $customer->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="Sikkim" {{ old('state', $customer->state ?? '') == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                                <option value="Tamil Nadu" {{ old('state', $customer->state ?? '') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="Telangana" {{ old('state', $customer->state ?? '') == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                                <option value="Tripura" {{ old('state', $customer->state ?? '') == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                                <option value="Uttar Pradesh" {{ old('state', $customer->state ?? '') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="Uttarakhand" {{ old('state', $customer->state ?? '') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                                <option value="West Bengal" {{ old('state', $customer->state ?? '') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                                <option value="Andaman and Nicobar Islands" {{ old('state', $customer->state ?? '') == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                                <option value="Chandigarh" {{ old('state', $customer->state ?? '') == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu" {{ old('state', $customer->state ?? '') == 'Dadra and Nagar Haveli and Daman and Diu' ? 'selected' : '' }}>Dadra and Nagar Haveli and Daman and Diu</option>
                                <option value="Delhi" {{ old('state', $customer->state ?? '') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="Jammu and Kashmir" {{ old('state', $customer->state ?? '') == 'Jammu and Kashmir' ? 'selected' : '' }}>Jammu and Kashmir</option>
                                <option value="Ladakh" {{ old('state', $customer->state ?? '') == 'Ladakh' ? 'selected' : '' }}>Ladakh</option>
                                <option value="Lakshadweep" {{ old('state', $customer->state ?? '') == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                                <option value="Puducherry" {{ old('state', $customer->state ?? '') == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
                            </select>
                            @error('state') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="country">Country</label>
                            <input class="form-control" id="country" name="country" type="text"
                                value="india"  readonly/>
                            @error('country') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- GST & Compliance -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">GST & Compliance Details</h6>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label class="form-label" for="gst-number">GST Number</label>
                            <input class="form-control" id="gst-number" name="gst_number" type="text"
                                value="{{ old('gst_number', $customer->gst_number ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="pan-number">PAN Number</label>
                            <input class="form-control" id="pan-number" name="pan_number" type="text"
                                value="{{ old('pan_number', $customer->pan_number ?? '') }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script>
        // Prevent typing letters in phone, alternate mobile, and contact number fields
        $(document).on('keypress', 'input[name="phone"], input[name="alternate_mobiles[]"], input[name="contact_numbers[]"]', function(e) {
            var charCode = e.which ? e.which : e.keyCode;
            if (charCode < 48 || charCode > 57) {
                e.preventDefault();
            }
        });
        function addContactPerson() {
            const container = document.getElementById('contact-person-list');
            const row = document.createElement('div');
            row.className = 'row mb-2';
            row.innerHTML = `<div class="col-lg-5">
                    <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" />
                </div>
                <div class="col-lg-5">
                    <input class="form-control mb-1" name="contact_numbers[]" type="text" placeholder="Contact Number" />
                </div>
                <div class="col-lg-2">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeContactPerson(this)">Remove</button>
                </div>`;
            container.appendChild(row);
        }
        function removeContactPerson(btn) {
            btn.closest('.row').remove();
        }
        $(document).ready(function() {
            $('#customer-edit-form').validate({
                rules: {
                    name: { required: true },
                    email: { required: true, email: true },
                    mobile: { required: true, digits: true, minlength: 10, maxlength: 15 },
                    // removed phone validation
                    address: { required: false },
                    category: { required: true },
                    'alternate_mobiles[]': { digits: true, minlength: 10, maxlength: 15 },
                    'contact_numbers[]': { digits: true, minlength: 10, maxlength: 15 },
                    'contact_persons[]': { required: false },
                    house_no: { required: false },
                    street: { required: false },
                    area: { required: false },
                    city: { required: false },
                    pincode: { required: false },
                    state: { required: false },
                    country: { required: false },
                    gst_number: { required: false },
                    pan_number: { required: false }
                },
                messages: {
                    name: { required: 'Please enter the customer name.' },
                    email: { required: 'Please enter the email address.', email: 'Please enter a valid email address.' },
                    mobile: { required: 'Please enter the mobile number.', digits: 'Please enter only digits.', minlength: 'Mobile number must be at least 10 digits.', maxlength: 'Mobile number must not exceed 15 digits.' },
                    category: { required: 'Please select a category.' },
                    'alternate_mobiles[]': { digits: 'Please enter only digits (no letters).', minlength: 'Mobile number must be at least 10 digits.', maxlength: 'Mobile number must not exceed 15 digits.' },
                    'contact_numbers[]': { digits: 'Please enter only digits.', minlength: 'Contact number must be at least 10 digits.', maxlength: 'Contact number must not exceed 15 digits.' }
                },
                errorClass: 'text-danger'
            });

            $(document).ready(function () {
                function loadAgenciesByCustomer(customerId, selectedAgencyId = 0) {
                    const $agencySelect = $('#customer-agency');
                    $agencySelect.prop('disabled', true)
                        .html('<option value="">Select Agency</option><option value="0">None</option>');

                    if (!customerId) return;

                    $.ajax({
                        url: '{{ route("agency.get-agencies-by-customer", ":customerId") }}'.replace(':customerId', customerId),
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $agencySelect.html('<option value="">Select Agency</option><option value="0">None</option>');

                            if (data.success && Array.isArray(data.data) && data.data.length > 0) {
                                $.each(data.data, function (i, agency) {
                                    const selected = selectedAgencyId == agency.id ? ' selected' : '';
                                    $agencySelect.append('<option value="' + agency.id + '"' + selected + '>' + agency.name + '</option>');
                                });
                            } else {
                                const selected = selectedAgencyId === 0 ? ' selected' : '';
                                $agencySelect.html('<option value="0"' + selected + '>None</option>');
                            }

                            $agencySelect.prop('disabled', false);
                        },
                        error: function () {
                            $agencySelect.html('<option value="0">Error loading agencies</option>');
                        }
                    });
                }

                // On change of customer
                $(document).on('change', '#customer-select', function () {
                    const customerId = $(this).val();
                    loadAgenciesByCustomer(customerId, "{{ (int) $customer->agency_id ?? 0 }}");
                });

                // On page load, if customer is preselected
                const preselectedCustomerId = $('#customer-select').val();
                    if (preselectedCustomerId) {
                        loadAgenciesByCustomer(preselectedCustomerId, "{{ (int) $customer->agency_id ?? 0 }}");
                    }
                });
            });

    </script>
@endpush
