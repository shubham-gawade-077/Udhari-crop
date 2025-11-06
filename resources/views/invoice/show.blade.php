    @extends('layouts.app')

    @section('title', 'Customer | Udhari CRM Dashboard')

    @section('content')
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('Invoice.edit', $invoice->id) }}" class="btn btn-primary shadow">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
            <div class="card mb-4 shadow rounded-4 border-0">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h4 class="mb-0"><i class="fas fa-user-circle me-2"></i>Invoice Details</h4>
                </div>
                <div class="card-body bg-light">
                    <div class="row g-4">
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-id-card me-1"></i> Full Name</label>
                            <div class="fs-5">{{ $invoice->invoice_number }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-envelope me-1"></i> Email</label>
                            <div>{{ $invoice->customer_id }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-mobile-alt me-1"></i> Mobile</label>
                            <div>{{ $invoice->client_id }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->invoice_date }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->total_amount }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->received_amount }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->balance_due }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->payment_status }}</div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-2">
                            <label class="form-label fw-bold text-secondary"><i class="fas fa-phone me-1"></i> Phone</label>
                            <div>{{ $invoice->remarks }}</div>
                        </div>
                        
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection