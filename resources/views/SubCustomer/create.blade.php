@extends('layouts.app')

@section('title', 'Customer | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="customer-create-form" method="POST" action="{{ route('subcustomer.store') }}" class="row g-3">
            @csrf

            <!-- Client Details -->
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
                                        <option value="{{ $user->id }}" {{ old('client_id', $user->client_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label" for="customer-agency">Agency</label>
                                <select class="form-control" id="customer-agency" name="agency_id" readonly>
                                    <option value="">Select Agency</option>
                                    <option value="0" {{ old('agency_id') === null ? 'selected' : '' }}>None</option>
                                </select>
                            </div>
                        @else
                            <input class="form-control" id="customer-select" value="{{ auth()->user()->id }}" type="hidden" name="client_id">
                            <div class="col-lg-6">
                                <label class="form-label" for="customer-agency">Agency</label>
                                <select class="form-control" id="customer-agency" name="agency_id" readonly>
                                    <option value="">Select Agency</option>
                                    <option value="0" {{ old('agency_id') === null ? 'selected' : '' }}>None</option>
                                </select>
                            </div>
                        @endif
                       <!-- Name / Username -->
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-name">Name</label>
                            <input class="form-control" id="customer-name" name="name" type="text"
                                required value="{{ old('name', $user->name ?? '') }}" />
                        </div>

                        <!-- Email / Mobile -->
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-email">Email</label>
                            <input class="form-control" id="customer-email" name="email" type="email"
                                required value="{{ old('email', $user->email ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-mobile">Mobile Number</label>
                            <input class="form-control" id="customer-mobile" name="mobile" type="text"
                                required value="{{ old('mobile', $user->mobile ?? '') }}" />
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
                                <option value="class_a">A Class</option>
                                <option value="class_b">B Class</option>
                                <option value="class_c">C Class</option>
                                <option value="class_d">D Class</option>
                                <option value="inactive">Inactive</option>
                                <option value="no_contact">No Contact</option>
                                <option value="payment_cleared">Payment Cleared</option>
                            </select>
                            @error('category') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Contact Persons & Numbers</label>
                            <div id="contact-person-list">
                                <div class="row mb-2">
                                    <div class="col-lg-5">
                                        <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" value="{{ old('contact_persons.0.name') ?? ($user->contact_persons[0]['name'] ?? '') }}" />
                                    </div>
                                    <div class="col-lg-5">
                                        <input class="form-control mb-1" name="contact_numbers[]" type="text" placeholder="Contact Number" value="{{ old('contact_numbers.0') ?? ($user->contact_persons[0]['number'] ?? '') }}" />
                                    </div>
                                    <div class="col-lg-2"></div>
                                </div>
                                @if(old('contact_persons'))
                                    @foreach(old('contact_persons') as $index => $person)
                                        @if($index > 0)
                                            <div class="row mb-2">
                                                <div class="col-lg-5">
                                                    <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" value="{{ $person }}" />
                                                </div>
                                                <div class="col-lg-5">
                                                    <input class="form-control mb-1" name="contact_numbers[]" type="text" placeholder="Contact Number" value="{{ old('contact_numbers.' . $index) }}" />
                                                </div>
                                                <div class="col-lg-2">
                                                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeContactPerson(this)">Remove</button>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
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
                                value="{{ old('house_no', $user->house_no ?? '') }}" />
                            @error('house_no') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="street">Street / Landmark</label>
                            <input class="form-control" id="street" name="street" type="text"
                                value="{{ old('street', $user->street ?? '') }}" />
                            @error('street') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="area">Area / Locality</label>
                            <input class="form-control" id="area" name="area" type="text"
                                value="{{ old('area', $user->area ?? '') }}" />
                            @error('area') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="city">City / Town</label>
                            <input class="form-control" id="city" name="city" type="text"
                                value="{{ old('city', $user->city ?? '') }}" />
                            @error('city') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="pincode">Pincode</label>
                            <input class="form-control" id="pincode" name="pincode" type="text"
                                value="{{ old('pincode', $user->pincode ?? '') }}" />
                            @error('pincode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="state">State</label>
                            <select class="form-control" id="state" name="state">
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh" {{ old('state', $user->state ?? '') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" {{ old('state', $user->state ?? '') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="Assam" {{ old('state', $user->state ?? '') == 'Assam' ? 'selected' : '' }}>Assam</option>
                                <option value="Bihar" {{ old('state', $user->state ?? '') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="Chhattisgarh" {{ old('state', $user->state ?? '') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="Goa" {{ old('state', $user->state ?? '') == 'Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Gujarat" {{ old('state', $user->state ?? '') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="Haryana" {{ old('state', $user->state ?? '') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="Himachal Pradesh" {{ old('state', $user->state ?? '') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="Jharkhand" {{ old('state', $user->state ?? '') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                                <option value="Karnataka" {{ old('state', $user->state ?? '') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="Kerala" {{ old('state', $user->state ?? '') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="Madhya Pradesh" {{ old('state', $user->state ?? '') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                                <option value="Maharashtra" {{ old('state', $user->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="Manipur" {{ old('state', $user->state ?? '') == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                                <option value="Meghalaya" {{ old('state', $user->state ?? '') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                                <option value="Mizoram" {{ old('state', $user->state ?? '') == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                                <option value="Nagaland" {{ old('state', $user->state ?? '') == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                                <option value="Odisha" {{ old('state', $user->state ?? '') == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                                <option value="Punjab" {{ old('state', $user->state ?? '') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Rajasthan" {{ old('state', $user->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="Sikkim" {{ old('state', $user->state ?? '') == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                                <option value="Tamil Nadu" {{ old('state', $user->state ?? '') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="Telangana" {{ old('state', $user->state ?? '') == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                                <option value="Tripura" {{ old('state', $user->state ?? '') == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                                <option value="Uttar Pradesh" {{ old('state', $user->state ?? '') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="Uttarakhand" {{ old('state', $user->state ?? '') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                                <option value="West Bengal" {{ old('state', $user->state ?? '') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                                <option value="Andaman and Nicobar Islands" {{ old('state', $user->state ?? '') == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                                <option value="Chandigarh" {{ old('state', $user->state ?? '') == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu" {{ old('state', $user->state ?? '') == 'Dadra and Nagar Haveli and Daman and Diu' ? 'selected' : '' }}>Dadra and Nagar Haveli and Daman and Diu</option>
                                <option value="Delhi" {{ old('state', $user->state ?? '') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="Jammu and Kashmir" {{ old('state', $user->state ?? '') == 'Jammu and Kashmir' ? 'selected' : '' }}>Jammu and Kashmir</option>
                                <option value="Ladakh" {{ old('state', $user->state ?? '') == 'Ladakh' ? 'selected' : '' }}>Ladakh</option>
                                <option value="Lakshadweep" {{ old('state', $user->state ?? '') == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                                <option value="Puducherry" {{ old('state', $user->state ?? '') == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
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
                                value="{{ old('gst_number', $user->gst_number ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="pan-number">PAN Number</label>
                            <input class="form-control" id="pan-number" name="pan_number" type="text"
                                value="{{ old('pan_number', $user->pan_number ?? '') }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Create Customer</button>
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
            // Only allow digits (0-9)
            if (charCode < 48 || charCode > 57) {
                e.preventDefault();
            }
        });
        // Add contact person and number fields dynamically with remove button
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
            $('#customer-create-form').validate({
                rules: {
                    customer_type: { required: true },
                    name: { required: true },
                    username: { required: true },
                    password: { required: true, minlength: 6 },
                    password_confirmation: { required: true, minlength: 6, equalTo: '#password' },
                    email: { required: false, email: true },
                    phone: { required: true, digits: true, minlength: 10, maxlength: 15 },
                    address: { required: false },
                    category: { required: true },
                    // removed primary_mobile validation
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
                    pan_number: { required: false },
                    business_type: { required: false }
                },
                messages: {
                    customer_type: { required: 'Please select customer type.' },
                    name: { required: 'Please enter the customer name.' },
                    username: { required: 'Please enter a username.' },
                    password: { required: 'Please provide a password.', minlength: 'Password must be at least 6 characters.' },
                    password_confirmation: { required: 'Please confirm the password.', minlength: 'Password must be at least 6 characters.', equalTo: 'Passwords do not match.' },
                    email: { email: 'Please enter a valid email address.' },
                    phone: { required: 'Please enter a phone number.', digits: 'Please enter only digits (no letters).', minlength: 'Phone number must be at least 10 digits.', maxlength: 'Phone number must not exceed 15 digits.' },
                    category: { required: 'Please select a category.' },
                    'alternate_mobiles[]': { digits: 'Please enter only digits (no letters).', minlength: 'Mobile number must be at least 10 digits.', maxlength: 'Mobile number must not exceed 15 digits.' },
                    'contact_numbers[]': { digits: 'Please enter only digits (no letters).', minlength: 'Contact number must be at least 10 digits.', maxlength: 'Contact number must not exceed 15 digits.' }
                },
                errorClass: 'text-danger'
            });

            // If customer-select has a value (for non-Super Admin), trigger agency AJAX on load
            var preselectedCustomerId = $('#customer-select').val();
            if (preselectedCustomerId) {
                var $agencySelect = $('#customer-agency');
                $agencySelect.prop('readonly', true).html('<option value="">Select Agency</option>');
                $.ajax({
                    url: '{{ route("agency.get-agencies-by-customer", ":customerId") }}'.replace(':customerId', preselectedCustomerId),
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.success && data.data && data.data.length > 0) {
                            $agencySelect.html('<option value="">Select Agency</option>');
                            $.each(data.data, function(i, agency) {
                                $agencySelect.append('<option value="' + agency.id + '">' + agency.name + '</option>');
                            });
                            $agencySelect.prop('readonly', false);
                        } else {
                            $agencySelect.html('<option value="0">No Agency Found</option>');
                        }
                    },
                    error: function() {
                        $agencySelect.html('<option value="0">Error loading agencies</option>');
                    }
                });
            }

            // AJAX: Load agencies when customer is selected
            $(document).on('change', '#customer-select', function() {
                var customerId = $(this).val();
                var $agencySelect = $('#customer-agency');
                $agencySelect.prop('readonly', true).html('<option value="">Select Agency</option>');
                if (customerId) {
                    $.ajax({
                        url: '{{ route("agency.get-agencies-by-customer", ":customerId") }}'.replace(':customerId', customerId),
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            if (data.success && data.data && data.data.length > 0) {
                                $agencySelect.html('<option value="">Select Agency</option>');
                                $.each(data.data, function(i, agency) {
                                    $agencySelect.append('<option value="' + agency.id + '">' + agency.name + '</option>');
                                });
                                $agencySelect.prop('readonly', false);
                            } else {
                                $agencySelect.html('<option value="0">No Agency Found</option>');
                            }
                        },
                        error: function() {
                            $agencySelect.html('<option value="0">Error loading agencies</option>');
                        }
                    });
                }
            });
        });
    </script>
@endpush