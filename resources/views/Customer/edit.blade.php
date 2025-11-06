@extends('layouts.app')

@section('title', 'Client | Udhari CRM Dashboard')

@section('content')
@php
    use App\Enums\CustomerType;
    use App\Enums\CustomerCategory;
    use App\Enums\BusinessType;
@endphp
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="customer-edit-form" method="POST" action="{{ route('customer.update', $customer->id) }}" class="row g-3">
            @csrf
            @method('PUT')

            <!-- Client Details -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Client Details</h5>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                        <!-- Client Type -->
                        <div class="col-12">
                            <label class="form-label d-block mb-2">Client Type</label>
                            @foreach(CustomerType::cases() as $type)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                        type="radio"
                                        name="customer_type"
                                        id="customer_type_{{ $type->value }}"
                                        value="{{ $type->value }}"
                                        {{ old('customer_type', $customer->userable->customer_type ?? '') === $type->value ? 'checked' : '' }}>
                                    <label class="form-check-label" for="customer_type_{{ $type->value }}">
                                        {{ $type->label() }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <!-- Name / Username -->
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-name">Name</label>
                            <input class="form-control" id="customer-name" name="name" type="text"
                                required value="{{ old('name', $customer->name ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-username">User Name</label>
                            <input class="form-control" id="customer-username" name="username" type="text"
                                required value="{{ old('username', $customer->username ?? '') }}" />
                        </div>
                        <!-- Email / Mobile -->
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-email">Email</label>
                            <input class="form-control" id="customer-email" name="email" type="email"
                                required value="{{ old('email', $customer->email ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="customer-phone">Mobile Number</label>
                            <input class="form-control" id="customer-phone" name="phone" type="text"
                                required value="{{ old('phone', $customer->phone ?? '') }}" />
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
                            <label class="form-label" for="customer-category">Client Category</label>
                            <select class="form-select" id="customer-category" name="category">
                                <option value="">Select Category</option>
                                @foreach(CustomerCategory::options() as $value => $label)
                                    <option value="{{ $value }}" {{ old('category', $customer->userable->category ?? '') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="alternate-mobiles">Alternate Mobile Numbers</label>
                            <div id="alternate-mobile-list">
                                @php
                                    $alternateMobiles = old('alternate_mobiles', $customer->userable->alternate_mobiles ?? []);
                                    $mobiles = is_array($alternateMobiles)
                                    ? $alternateMobiles
                                    : json_decode($alternateMobiles ?? '[]', true);
                                    $contactNames = old('contact_person', $customer->userable->contact_person ?? []);
                                    $contactNames = is_array($contactNames)
                                    ? $contactNames
                                    : json_decode($contactNames ?? '[]', true);
                                @endphp
                                @forelse($mobiles as $index => $mobile)
                                    <div class="row mb-2">
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" value="{{ $contactNames[$index] ?? '' }}" />
                                        </div>
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_numbers[]" type="number" placeholder="Contact Number" value="{{ $mobile }}" />
                                        </div>
                                        <div class="col-lg-2">
                                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeAlternateMobile(this)">Remove</button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="row mb-2">
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" />
                                        </div>
                                        <div class="col-lg-5">
                                            <input class="form-control mb-1" name="contact_numbers[]" type="number" placeholder="Contact Number" />
                                        </div>
                                        <div class="col-lg-2">
                                            <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeAlternateMobile(this)">Remove</button>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addAlternateMobile()">Add More</button>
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
                                value="{{ old('house_no', $customer->userable->house_no ?? '') }}" />
                            @error('house_no') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="street">Street / Landmark</label>
                            <input class="form-control" id="street" name="street" type="text"
                                value="{{ old('street', $customer->userable->street ?? '') }}" />
                            @error('street') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="area">Area / Locality</label>
                            <input class="form-control" id="area" name="area" type="text"
                                value="{{ old('area', $customer->userable->area ?? '') }}" />
                            @error('area') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="city">City / Town</label>
                            <input class="form-control" id="city" name="city" type="text"
                                value="{{ old('city', $customer->userable->city ?? '') }}" />
                            @error('city') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="pincode">Pincode</label>
                            <input class="form-control" id="pincode" name="pincode" type="text"
                                value="{{ old('pincode', $customer->userable->pincode ?? '') }}" />
                            @error('pincode') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="state">State</label>
                            <select class="form-control" id="state" name="state">
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh" {{ old('state', $customer->userable->state ?? '') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" {{ old('state', $customer->userable->state ?? '') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="Assam" {{ old('state', $customer->userable->state ?? '') == 'Assam' ? 'selected' : '' }}>Assam</option>
                                <option value="Bihar" {{ old('state', $customer->userable->state ?? '') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="Chhattisgarh" {{ old('state', $customer->userable->state ?? '') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="Goa" {{ old('state', $customer->userable->state ?? '') == 'Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Gujarat" {{ old('state', $customer->userable->state ?? '') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="Haryana" {{ old('state', $customer->userable->state ?? '') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="Himachal Pradesh" {{ old('state', $customer->userable->state ?? '') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="Jharkhand" {{ old('state', $customer->userable->state ?? '') == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                                <option value="Karnataka" {{ old('state', $customer->userable->state ?? '') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="Kerala" {{ old('state', $customer->userable->state ?? '') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="Madhya Pradesh" {{ old('state', $customer->userable->state ?? '') == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                                <option value="Maharashtra" {{ old('state', $customer->userable->state ?? '') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="Manipur" {{ old('state', $customer->userable->state ?? '') == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                                <option value="Meghalaya" {{ old('state', $customer->userable->state ?? '') == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                                <option value="Mizoram" {{ old('state', $customer->userable->state ?? '') == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                                <option value="Nagaland" {{ old('state', $customer->userable->state ?? '') == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                                <option value="Odisha" {{ old('state', $customer->userable->state ?? '') == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                                <option value="Punjab" {{ old('state', $customer->userable->state ?? '') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Rajasthan" {{ old('state', $customer->userable->state ?? '') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="Sikkim" {{ old('state', $customer->userable->state ?? '') == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                                <option value="Tamil Nadu" {{ old('state', $customer->userable->state ?? '') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="Telangana" {{ old('state', $customer->userable->state ?? '') == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                                <option value="Tripura" {{ old('state', $customer->userable->state ?? '') == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                                <option value="Uttar Pradesh" {{ old('state', $customer->userable->state ?? '') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="Uttarakhand" {{ old('state', $customer->userable->state ?? '') == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                                <option value="West Bengal" {{ old('state', $customer->userable->state ?? '') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                                <option value="Andaman and Nicobar Islands" {{ old('state', $customer->userable->state ?? '') == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                                <option value="Chandigarh" {{ old('state', $customer->userable->state ?? '') == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu" {{ old('state', $customer->userable->state ?? '') == 'Dadra and Nagar Haveli and Daman and Diu' ? 'selected' : '' }}>Dadra and Nagar Haveli and Daman and Diu</option>
                                <option value="Delhi" {{ old('state', $customer->userable->state ?? '') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="Jammu and Kashmir" {{ old('state', $customer->userable->state ?? '') == 'Jammu and Kashmir' ? 'selected' : '' }}>Jammu and Kashmir</option>
                                <option value="Ladakh" {{ old('state', $customer->userable->state ?? '') == 'Ladakh' ? 'selected' : '' }}>Ladakh</option>
                                <option value="Lakshadweep" {{ old('state', $customer->userable->state ?? '') == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                                <option value="Puducherry" {{ old('state', $customer->userable->state ?? '') == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
                            </select>
                            @error('state') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label" for="country">Country</label>
                            <input class="form-control" id="country" name="country" type="text"
                                value="{{ old('country', $customer->userable->country ?? '') }}" />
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
                                value="{{ old('gst_number', $customer->userable->gst_number ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="pan-number">PAN Number</label>
                            <input class="form-control" id="pan-number" name="pan_number" type="text"
                                value="{{ old('pan_number', $customer->userable->pan_number ?? '') }}" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="business-type">Business Type</label>
                            <select class="form-select" id="business-type" name="business_type">
                                <option value="">Select Type</option>
                                @foreach(BusinessType::options() as $value => $label)
                                    <option value="{{ $value }}" {{ old('business_type', $customer->userable->business_type ?? '') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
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
        $(document).on('keypress', 'input[name="phone"], input[name="contact_numbers[]"]', function(e) {
            var charCode = e.which ? e.which : e.keyCode;
            if (charCode < 48 || charCode > 57) {
                e.preventDefault();
            }
        });
        function addAlternateMobile() {
            const container = document.getElementById('alternate-mobile-list');
            const div = document.createElement('div');
            div.className = 'row mb-2';
            div.innerHTML = `<div class="col-lg-5">
                    <input class="form-control mb-1" name="contact_persons[]" type="text" placeholder="Contact Person Name" />
                </div>
                <div class="col-lg-5">
                    <input class="form-control mb-1" name="contact_numbers[]" type="number" placeholder="Contact Number" />
                </div>
                <div class="col-lg-2">
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeAlternateMobile(this)">Remove</button>
                </div>`;
            container.appendChild(div);
        }
        function removeAlternateMobile(btn) {
            btn.closest('.row').remove();
        }
        $(document).ready(function() {
            $('#customer-edit-form').validate({
                rules: {
                    customer_type: { required: true },
                    name: { required: true },
                    username: { required: true },
                    email: { required: false, email: true },
                    phone: { required: true, digits: true, minlength: 10, maxlength: 15 },
                    category: { required: true },
                    'contact_numbers[]': { digits: true, minlength: 10, maxlength: 15 },
                    contact_person: { required: false },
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
                    customer_type: { required: 'Please select client type.' },
                    name: { required: 'Please enter the client name.' },
                    username: { required: 'Please enter a username.' },
                    email: { email: 'Please enter a valid email address.' },
                    phone: { required: 'Please enter a phone number.', digits: 'Please enter only digits (no letters).', minlength: 'Phone number must be at least 10 digits.', maxlength: 'Phone number must not exceed 15 digits.' },
                    category: { required: 'Please select a category.' },
                    'contact_numbers[]': { digits: 'Please enter only digits (no letters).', minlength: 'Mobile number must be at least 10 digits.', maxlength: 'Mobile number must not exceed 15 digits.' }
                },
                errorClass: 'text-danger'
            });
        });
    </script>
@endpush
