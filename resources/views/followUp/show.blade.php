@extends('layouts.app')

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex align-items-center justify-content-between">
        <button class="btn btn-falcon-default btn-sm" type="button">
            <span class="fas fa-arrow-left"></span>
        </button>
        <div class="d-flex">
            <button class="btn btn-sm btn-falcon-default d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#contactDetailsOffcanvas" aria-controls="contactDetailsOffcanvas">
                <span class="fas fa-tasks" data-fa-transform="shrink-2"></span>
                <span class="ms-1">To-do</span>
            </button>
            <div class="bg-300 mx-3 d-xl-none" style="width:1px; height:29px"></div>
            <button class="btn btn-falcon-default btn-sm me-2" type="button">
                <a href="{{ route('lead.edit', $leadData->id) }}">
                    <span class="fas fa-edit"></span>
                    <span class="d-none d-xl-inline-block ms-1">Lead Edit</span>
                </a>
            </button>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-xxl-3 col-xl-4 order-xl-1">
        <div class="position-xl-sticky top-0">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between py-2">
                    <h6 class="mb-0">Contact Information</h6>
                    <div class="dropdown font-sans-serif btn-reveal-trigger">
                        
                    </div>
                </div>
                <div class="card-body bg-body-tertiary">
                    <div class="card border rounded-3 bg-white dark__bg-1000 shadow-none">
                        <div class="bg-holder bg-card d-none d-sm-block d-xl-none" style="background-image:url(../../assets/img/icons/spot-illustrations/corner-2.png);"></div>
                        <!--/.bg-holder-->
                        <div class="card-body row g-0 flex-column flex-sm-row flex-xl-column z-1 align-items-center">
                            <div class="col-auto text-center me-sm-x1 me-xl-0">
                                <span class="ticket-preview-avatar d-inline-block rounded-circle bg-primary text-white fw-bold fs-2" style="width:48px; height:48px; line-height:48px; vertical-align:middle; text-align:center; color:black  !important">
                                    {{ strtoupper(substr($leadData->name, 0, 1)) }}
                                </span>
                            </div>
                            <div class="col-sm-8 col-md-6 col-lg-4 col-xl-12 ps-sm-1 ps-xl-0">
                                <p class="fw-semi-bold mb-0 text-800 text-center text-sm-start text-xl-center mb-3 mt-3 mt-sm-0 mt-xl-3">{{ $leadData->name }}</p>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-primary btn-sm px-2 text-nowrap w-50" data-bs-toggle="modal" data-bs-target="#newTicketModal">
                                        <span class="fas fa-plus me-1" data-fa-transform="shrink-3 down-1"></span>
                                        <span class="fs-11">New Ticket</span>
                                    </button>
                                    <a href="tel:{{ $leadData->mobile }}" class="btn btn-sm btn-falcon-default w-50">
                                        <span class="fas fa-phone-alt me-1" data-fa-transform="shrink-4"></span>
                                        <span class="fs-11">Call</span>
                                    </a>
                                </div>
                            <!-- Modal moved to bottom for proper rendering -->
                            </div>
                        </div>
                    </div>
                    <div class="border rounded-3 p-x1 mt-3 bg-white dark__bg-1000 row mx-0 g-0">
                        <div class="col-md-6 col-xl-12 pe-md-4 pe-xl-0">
                            <div class="mb-4">
                                <h6 class="mb-1 false">Email</h6>
                                <a class="fs-10" href="mailto:{{ $leadData->email }}">{{ $leadData->email }}</a>
                            </div>
                            <div class="mb-4">
                                <h6 class="false mb-1">Phone Number</h6>
                                <a class="fs-10" href="tel:{{ $leadData->mobile }}">{{ $leadData->mobile }}</a>
                            </div>
                            <div class="mb-4 mb-md-0 mb-xl-4">
                                <h6 class="false false">Source Type</h6>
                                <p class="mb-0 text-700 fs-10">{{ $leadData->leadSource->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-12 ps-md-4 ps-xl-0">
                            <div class="mb-4">
                                <h6 class="false false">Subscription</h6>
                                <p class="mb-0 text-700 fs-10">Active</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="false false">Referred By</h6>
                                <p class="mb-0 text-700 fs-10">{{ $leadData->referrer_by??"-" }}</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="false false">Created By</h6>
                                <p class="mb-0 text-700 fs-10">{{ $leadData->staff->name??"-" }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xxl-9 col-xl-8">
            <div class="card overflow-hidden">
                <div class="tab-content">
                    <div class="card-body bg-body-tertiary tab-pane active" id="timeline" role="tabpanel" aria-labelledby="contact-timeline-tab">
                        <div class="timeline-vertical py-0">
                            <!-- add currrent followup differnt card view -->
                            <div class="bg-white dark__bg-1100 d-md-flex d-xl-inline-block d-xxl-flex align-items-center p-x1 rounded-3 shadow-sm card-view-height">
                                <p class="col-12">{{ $followUpData->notes ?? "-"}}</p>
                            </div>
                            @forelse($tickets as $ticket)
                            <div class="timeline-item {{ $loop->even ? 'timeline-item-end' : 'timeline-item-start' }} mb-3">
                                <div class="timeline-icon icon-item icon-item-lg text-primary border-300">
                                    <span class="fs-8 fas fa-envelope"></span>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 timeline-item-time">
                                        <div>
                                            <h6 class="mb-0 text-700">{{ \Carbon\Carbon::parse($ticket->created_at)->format('Y') }}</h6>
                                            <p class="fs-11 text-500 font-sans-serif">{{ \Carbon\Carbon::parse($ticket->created_at)->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="timeline-item-content arrow-bg-white">
                                            <div class="timeline-item-card bg-white dark__bg-1100 shadow-lg rounded-4 p-3 position-relative">
                                                <div class="position-absolute top-0 end-0 me-3 mt-3">
                                                    <span class="badge bg-{{ $ticket->priority_color }} text-white px-3 py-2 shadow-sm" style="font-size:0.85rem; letter-spacing:0.5px;">
                                                        <span class="fas fa-exclamation-circle me-1"></span>
                                                        {{ $ticket->priority }}
                                                    </span>
                                                </div>
                                                <p class="fs-10 border-bottom mb-3 pb-4 text-600 d-flex align-items-center gap-2">
                                                    <span class="fas fa-sticky-note text-primary"></span>
                                                    {{ $ticket->notes }}
                                                </p>
                                                <div class="d-flex flex-wrap pt-2 align-items-center gap-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="far fa-clock text-secondary"></span>
                                                        <span class="mb-0 text-600 lh-base">{{ \Carbon\Carbon::parse($ticket->created_at)->format('h:i A') }}</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2 d-flex align-items-center gap-2 shadow-sm">
                                                            <span class="fas fa-tag"></span>
                                                            <span><strong>Type:</strong> {{ $ticket->followupType->name ?? '-' }}</span>
                                                        </span>
                                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success px-3 py-2 d-flex align-items-center gap-2 shadow-sm">
                                                            <span class="fas fa-info-circle"></span>
                                                            <span><strong>Status:</strong> {{ $ticket->followupStatus->name ?? '-' }}</span>
                                                        </span>
                                                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info px-3 py-2 d-flex align-items-center gap-2 shadow-sm">
                                                            <span class="fas fa-user"></span>
                                                            <span><strong>Staff:</strong> {{ $ticket->staff->name ?? '-' }}</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5">
                                <span class="fs-4 text-muted">No activity on this lead</span>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection

<!-- New Ticket Modal (moved for proper Bootstrap behavior) -->
<div class="modal fade" id="newTicketModal" tabindex="-1" aria-labelledby="newTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newTicketModalLabel">Add New Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="popup-ticket-form" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="ticketNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="ticketNotes" rows="3" placeholder="Enter notes..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="staffAssign" class="form-label">Assign Staff</label>
                        <select class="form-select" id="staffAssign">
                            <option selected disabled>Select staff</option>
                            @foreach($getStaffData as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ticketType" class="form-label">Type</label>
                        <select class="form-select" id="ticketType">
                            <option selected disabled>Select type</option>
                            @foreach($followType as $followTypedata)
                                <option value="{{ $followTypedata->id }}">{{ $followTypedata->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ticketStatus" class="form-label">Status</label>
                        <select class="form-select" id="ticketStatus">
                            <option selected disabled>Select status</option>
                            @foreach($followStatus as $followStatusData)
                                <option value="{{ $followStatusData->id }}">{{ $followStatusData->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nextFollowupDate" class="form-label">Next Followup Date</label>
                        <input type="date" class="form-control" id="nextFollowupDate" />
                    </div>
                    <div class="mb-3">
                        <label for="demoStartDate" class="form-label">Demo Start Date</label>
                        <input type="date" class="form-control" id="demoStartDate" name="demo_start_date" />
                    </div>
                    <div class="mb-3">
                        <label for="demoEndDate" class="form-label">Demo End Date</label>
                        <input type="date" class="form-control" id="demoEndDate" name="demo_end_date" />
                    </div>
                    <div class="mb-3">
                        <label for="ticketTag" class="form-label">Tag</label>
                        <select class="form-select" id="ticketTag" name="tag">
                            <option selected disabled>Select tag</option>
                            <option value="Hot Lead">Hot Lead</option>
                            <option value="Warm / Medium Lead">Warm / Medium Lead</option>
                            <option value="Cold Lead">Cold Lead</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="ticketAttachment" class="form-label">Attachment</label>
                        <input type="file" class="form-control" id="ticketAttachment" name="attachment" />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="newTicketForm">Save Ticket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(function () {
    // Handle submit for any popup ticket form
    $(document).on('submit', '.popup-ticket-form', function (e) {
        e.preventDefault();

        let form = $(this),
            saveBtn = form.closest('.modal-content').find('.btn-primary'),
            notes = form.find('#ticketNotes'),
            staff = form.find('#staffAssign'),
            type = form.find('#ticketType'),
            status = form.find('#ticketStatus'),
            nextDate = form.find('#nextFollowupDate'),
            demoStart = form.find('#demoStartDate'),
            demoEnd = form.find('#demoEndDate'),
            tag = form.find('#ticketTag'),
            attachment = form.find('#ticketAttachment'),
            valid = true;

        // clear old errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').remove();

        // validate fields
        if (!$.trim(notes.val())) {
            valid = false;
            notes.addClass('is-invalid').after('<div class="invalid-feedback">Notes are required.</div>');
        }
        if (!staff.val()) {
            valid = false;
            staff.addClass('is-invalid').after('<div class="invalid-feedback">Please select staff.</div>');
        }
        if (!type.val()) {
            valid = false;
            type.addClass('is-invalid').after('<div class="invalid-feedback">Please select type.</div>');
        }
        if (!status.val()) {
            valid = false;
            status.addClass('is-invalid').after('<div class="invalid-feedback">Please select status.</div>');
        }
        if (!nextDate.val()) {
            valid = false;
            nextDate.addClass('is-invalid').after('<div class="invalid-feedback">Please select next followup date.</div>');
        }
        // Optionally validate new fields if required
        // if (!demoStart.val()) { ... }
        // if (!demoEnd.val()) { ... }
        // if (!tag.val()) { ... }
        // if (!attachment.val()) { ... }

        if (!valid) return;

        saveBtn.prop('disabled', true).text('Saving...');

        let formData = new FormData();
        formData.append('notes', notes.val());
        formData.append('staff_id', staff.val());
        formData.append('type_id', type.val());
        formData.append('status_id', status.val());
        formData.append('next_followup_date', nextDate.val());
        formData.append('lead_id', "{{ $leadData->id }}");
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('demo_start_date', demoStart.val());
        formData.append('demo_end_date', demoEnd.val());
        formData.append('tag', tag.val());
        if (attachment[0].files.length > 0) {
            formData.append('attachment', attachment[0].files[0]);
        }

        $.ajax({
            url: '{{ route("followup.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                saveBtn.prop('disabled', false).text('Save Ticket');
                if (res.success) {
                    bootstrap.Modal.getOrCreateInstance(form.closest('.modal')[0]).hide();
                    location.reload();
                } else if (res.errors) {
                    $.each(res.errors, function (key, msg) {
                        let el = form.find('#ticket' + key.charAt(0).toUpperCase() + key.slice(1));
                        if (el.length === 0 && key === 'next_followup_date') el = form.find('#nextFollowupDate');
                        if (el.length === 0 && key === 'demo_start_date') el = form.find('#demoStartDate');
                        if (el.length === 0 && key === 'demo_end_date') el = form.find('#demoEndDate');
                        if (el.length === 0 && key === 'tag') el = form.find('#ticketTag');
                        if (el.length === 0 && key === 'attachment') el = form.find('#ticketAttachment');
                        el.addClass('is-invalid').after('<div class="invalid-feedback">' + msg[0] + '</div>');
                    });
                } else {
                    alert('Failed to save ticket.');
                }
            },
            error: function () {
                saveBtn.prop('disabled', false).text('Save Ticket');
                alert('An error occurred. Please try again.');
            }
        });
    });

    // Trigger form submit when Save Ticket button is clicked
    $(document).on('click', '.popup-ticket-form .btn-primary', function () {
        $(this).closest('form').submit();
    });
});
</script>
@endpush