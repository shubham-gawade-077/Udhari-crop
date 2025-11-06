@extends('layouts.app')

@section('title', 'Customer | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="invoice-create-form" method="POST" action="{{ route('Invoice.store') }}" class="row g-3">
            @csrf

            <!-- invoice Details -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Invoice Details</h5>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">
                            {{-- Invoice number --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="invoice_number">Invoice number</label>
                            <input class="form-control" id="invoice_number" name="invoice_number" type="text"/>
                        </div> 

                         {{-- customer id  --}}
                        {{-- @if(auth()->user()->roleType === null || auth()->user()->roleType === 2) --}}
                            <div class="col-lg-6">
                                <label class="form-label" for="customer_id">Customer ID</label>
                                <select class="form-control" id="customer_id" name="customer_id" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id', $customer->customer ?? '') == $customer->id ? 'selected' : '' }}>{{ $customer->id }}</option>
                                    @endforeach
                                </select>
                            </div>
                         {{-- @endif --}}
                            {{-- client ID --}}
                        <div class="col-lg-6">
                            {{-- @if(auth()->user()->roleType === null || auth()->user()->roleType === 3) --}}
                                    <label class="form-label" for="client_id">Client ID</label>
                                    <select class="form-control" id="client_id" name="client_id" required>
                                        <option value="">Select Client</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('client_id', $user->client_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->id }}</option>
                                        @endforeach
                                    </select>
                            {{-- @endif --}}
                        </div> 
                       <!-- Invoice Date -->
                        <div class="col-lg-6">
                            <label class="form-label" for="invoice_date">Invoice Date</label>
                            <input class="form-control" id="invoice_date" name="invoice_date" type="date"/>
                        </div>
                         
                            {{-- Total amount --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="total_amount">Total amount</label>
                            <input class="form-control" id="total_amount" name="total_amount" type="text"/>
                        </div>
                            {{-- received amount --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="received_amount">Received amount</label>
                            <input class="form-control" id="received_amount" name="received_amount" type="text"/>
                        </div>
                            {{--  balance due--}}
                        <div class="col-lg-6">
                            <label class="form-label" for="balance_due">Due balance</label>
                            <input class="form-control" id="balance_due" name="balance_due" type="text"/>
                        </div>
                            
                            {{-- payment status --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="payment_status">Payment ststus</label>
                          <select name="payment_status" class="form-control">
                            <option value="">-- Select Payment Status --</option>
                            <option value="DONE">DONE</option>
                            <option value="PENDING">PENDING</option>
                            <option value="PARTIAL">PARTIAL</option>
                            <option value="STATEMENT SENT">STATEMENT SENT</option>
                            <option value="NOT ANSWERED">NOT ANSWERED</option>
                        </select>

                        </div>
                            {{-- Remarks --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="remarks">Remarks</label>
                            <input class="form-control" id="remarks" name="remarks" type="textarea"/>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="col-12 d-flex justify-content-end mt-4">
                <button class="btn btn-primary" type="submit">Create Invoice</button>
            </div>
        </form>
    </div>
</div>      
@endsection
@push('scripts')
<script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
<script>
$(document).ready(function() {

    // ✅ FORM VALIDATION
    $('#invoice-create-form').validate({
        rules: {
            invoice_number: { required: true, maxlength: 50 },
            customer_id: { required: true },
            client_id: { required: true },
            invoice_date: { required: true, date: true },
            total_amount: { required: true, number: true, min: 0 },
            received_amount: { number: true, min: 0 },
            balance_due: { number: true, min: 0 },
            payment_status: { required: true },
            remarks: { maxlength: 500 }
        },
        messages: {
            invoice_number: { required: 'Please enter invoice number.' },
            customer_id: { required: 'Please select a customer.' },
            client_id: { required: 'Please select a client.' },
            invoice_date: { required: 'Please select an invoice date.' },
            total_amount: { required: 'Please enter total amount.' },
            payment_status: { required: 'Please select payment status.' }
        },
        errorClass: 'text-danger'
    });

    // ✅ PREVENT LETTERS IN NUMERIC FIELDS
    $(document).on('keypress', 'input[name="total_amount"], input[name="received_amount"], input[name="balance_due"]', function(e) {
        var charCode = e.which ? e.which : e.keyCode;
        if (charCode < 48 || charCode > 57) {
            e.preventDefault();
        }
    });

    // ✅ DYNAMIC AGENCY DROPDOWN (if you still use it)
    $(document).on('change', '#customer_id', function() {
        var customerId = $(this).val();
        var $agencySelect = $('#customer-agency');
        $agencySelect.prop('disabled', true).html('<option value="">Select Agency</option>');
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
                        $agencySelect.prop('disabled', false);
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
