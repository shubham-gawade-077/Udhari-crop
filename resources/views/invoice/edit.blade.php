@extends('layouts.app')

@section('title', 'Edit Invoice | Udhari CRM Dashboard')

@section('content')
<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <form id="invoice-edit-form" method="POST" action="{{ route('Invoice.update', $invoice->id) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Invoice Details</h5>
                </div>

                <div class="card-body bg-body-tertiary">
                    <div class="row g-3">

                        {{-- Invoice Number --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="invoice_number">Invoice Number</label>
                            <input class="form-control" id="invoice_number" name="invoice_number" type="text"
                                required value="{{ old('invoice_number', $invoice->invoice_number ?? '') }}" />
                        </div>

                        {{-- Customer --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="customer_id">Customer</label>
                            <select class="form-control" id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $invoice->customer_id ?? '') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->id ?? 'User '.$customer->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Client --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="client_id">Client</label>
                            <select class="form-control" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('client_id', $invoice->client_id ?? '') == $user->id ? 'selected' : '' }}>
                                        {{ $user->id ?? 'User '.$user->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Invoice Date --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="invoice_date">Invoice Date</label>
                            <input class="form-control" id="invoice_date" name="invoice_date" type="date"
                                required value="{{ old('invoice_date', $invoice->invoice_date ?? '') }}" />
                        </div>

                        {{-- Total Amount --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="total_amount">Total Amount</label>
                            <input class="form-control" id="total_amount" name="total_amount" type="number" step="0.01"
                                required value="{{ old('total_amount', $invoice->total_amount ?? '') }}" />
                        </div>

                        {{-- Received Amount --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="received_amount">Received Amount</label>
                            <input class="form-control" id="received_amount" name="received_amount" type="number" step="0.01"
                                required value="{{ old('received_amount', $invoice->received_amount ?? '') }}" />
                        </div>

                        {{-- Balance Due --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="balance_due">Balance Due</label>
                            <input class="form-control" id="balance_due" name="balance_due" type="number" step="0.01"
                                required value="{{ old('balance_due', $invoice->balance_due ?? '') }}" />
                        </div>

                        {{-- Payment Status --}}
                        <div class="col-lg-6">
                            <label class="form-label" for="payment_status">Payment Status</label>
                            <select class="form-control" id="payment_status" name="payment_status" type="text"required >
                            <option value="{{ old('payment_status', $invoice->payment_status ?? '') }}">{{$invoice->payment_status}}</option>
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
                            <input class="form-control" id="remarks" name="remarks" type="text"
                                value="{{ old('remarks', $invoice->remarks ?? '') }}" />
                        </div>
                    </div>
                </div>
            </div>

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
$(document).ready(function () {

    // ✅ Validation Rules
    $('#invoice-edit-form').validate({
        rules: {
            invoice_number: { required: true },
            customer_id: { required: true },
            client_id: { required: true },
            invoice_date: { required: true },
            total_amount: { required: true, number: true },
            received_amount: { required: true, number: true },
            balance_due: { required: true, number: true },
            payment_status: { required: true }
        },
        messages: {
            invoice_number: "Please enter invoice number",
            customer_id: "Please select a customer",
            client_id: "Please select a client",
            invoice_date: "Please select invoice date",
            total_amount: "Enter total amount",
            received_amount: "Enter received amount",
            balance_due: "Enter balance due",
            payment_status: "Please enter payment status"
        },
        errorClass: 'text-danger'
    });

    // ✅ Auto-calculate balance dynamically
    $('#total_amount, #received_amount').on('input', function() {
        const total = parseFloat($('#total_amount').val()) || 0;
        const received = parseFloat($('#received_amount').val()) || 0;
        $('#balance_due').val((total - received).toFixed(2));
    });

    // ✅ Optional: Load Agencies Dynamically
    function loadAgenciesByCustomer(customerId, selectedAgencyId = 0) {
        const $agencySelect = $('#customer-agency');
        if ($agencySelect.length === 0) return;

        $agencySelect.prop('disabled', true).html('<option>Loading...</option>');
        if (!customerId) return;

        $.ajax({
            url: '{{ route("agency.get-agencies-by-customer", ":customerId") }}'.replace(':customerId', customerId),
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                $agencySelect.html('<option value="">Select Agency</option>');
                if (data.success && Array.isArray(data.data)) {
                    $.each(data.data, function (i, agency) {
                        const selected = selectedAgencyId == agency.id ? ' selected' : '';
                        $agencySelect.append('<option value="' + agency.id + '"' + selected + '>' + agency.name + '</option>');
                    });
                }
                $agencySelect.prop('disabled', false);
            },
            error: function () {
                $agencySelect.html('<option value="0">Error loading agencies</option>');
            }
        });
    }

    // Auto-load if customer preselected
    const preselectedCustomerId = $('#customer_id').val();
    if (preselectedCustomerId) loadAgenciesByCustomer(preselectedCustomerId);

    // Trigger reload on change
    $(document).on('change', '#customer_id', function () {
        loadAgenciesByCustomer($(this).val());
    });
});
</script>
@endpush
