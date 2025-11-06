@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-3 mb-4">
            <div class="card shadow-none bg-light rounded-xl-3">
                <div class="card-header bg-body-tertiary">
                    <h6 class="mb-0">Filter</h6>
                </div>
                <div class="card-body">
                    <form id="filterForm">
                        <div class="mb-2">
                            <label class="mb-1">Status</label>
                            <select class="form-select form-select-sm" name="status_id">
                                <option value="">All</option>
                                @foreach($filterData['followStatusData'] as $status)
                                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="mb-1">Staff</label>
                            <select class="form-select form-select-sm" name="staff_id">
                                <option value="">All</option>
                                @foreach ($filterData['getStaffData'] as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="mb-1">Followup Type</label>
                            <select class="form-select form-select-sm" name="followup_type_id">
                                <option value="">All</option>
                                @foreach ($filterData['followTypeData'] as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label for="ticketTag" class="form-label">Tag</label>
                            <select class="form-select" id="ticketTag" name="tag">
                                <option selected disabled>Select tag</option>
                                <option value="Hot Lead">Hot Lead</option>
                                <option value="Warm / Medium Lead">Warm / Medium Lead</option>
                                <option value="Cold Lead">Cold Lead</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="lead-service_interest">Service Interest</label>
                            <select class="form-select" id="lead-service_interest" name="service_interest">
                                <option value="">Select</option>
                                <option value="Yes" >Yes</option>
                                <option value="No" >No</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="lead-industry">Industry</label>
                            <select class="form-select" id="lead-industry" name="industry">
                                <option value="">Select Industry</option>
                                @foreach($filterData['industries'] as $industry)
                                    <option value="{{ $industry->id }}" {{ old('industry', $user->industry ?? '') == $industry->id ? 'selected' : '' }}>
                                        {{ $industry->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="lead-subindustry">Subindustry</label>
                            <select class="form-select" id="lead-subindustry" name="subindustry">
                                <option value="">Select Subindustry</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="lead-leadtype">Type</label>
                            <select class="form-select" id="lead-leadtype" name="leadtype">
                                <option value="">Select Type</option>
                                <option value="mfg" style="color: #007bff;" >MFG</option>
                                <option value="tredres" style="color: #28a745;">Tredres</option>
                                <option value="agency" style="color: #dc3545;" >Agency</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="lead-demo">Demo Leads</label>
                            <select class="form-select" id="lead-demo" name="demo">
                                <option value="">Select</option>
                                <option value="1" style="color: #007bff;" >yes</option>
                                <option value="0" style="color: #28a745;">no</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="mb-1">Next Followup Date</label>
                            <input type="date" class="form-control form-control-sm" name="next_followup_date" />
                        </div>
                        <div class="card-footer border-top py-x1">
                            <button class="btn btn-primary w-100" type="submit">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="followup-table">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Lead</th>
                                    <th>Status</th>
                                    <th>Staff</th>
                                    <th>Last Contact Date</th>
                                    <th>Next Followup Date</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
    $(function() {
        var table = $('#followup-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('followup.datatable') !!}",
                data: function(d) {
                    d.status_id = $('#filterForm select[name=status_id]').val();
                    d.staff_id = $('#filterForm select[name=staff_id]').val();
                    d.followup_type_id = $('#filterForm select[name=followup_type_id]').val();
                    d.tag = $('#filterForm select[name=tag]').val();
                    d.service_interest = $('#filterForm select[name=service_interest]').val();
                    d.industry = $('#filterForm select[name=industry]').val();
                    d.subindustry = $('#filterForm select[name=subindustry]').val();
                    d.leadtype = $('#filterForm select[name=leadtype]').val();
                    d.demo = $('#filterForm select[name=demo]').val();
                    d.next_followup_date = $('#filterForm input[name=next_followup_date]').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'leadData', name: 'leadData' },
                { data: 'status', name: 'status' },
                { data: 'staff_id', name: 'staff_id',
                    render: function(data, type, row, meta) {
                        // Add onchange event to select
                        if (type === 'display') {
                            // Add a unique id for each select
                            var selectId = 'staff-select-' + row.DT_RowIndex;
                            // Replace <select ...> with <select ... onchange="onStaffChange(this, ' + row.id + ')">
                            data = data.replace('<select', '<select id="' + selectId + '" onchange="onStaffChange(this, ' + row.id + ')")');
                        }
                        return data;
                    }
                },
                { data: 'last_contact_date', name: 'last_contact_date' },
                { data: 'next_followup_date', name: 'next_followup_date' }
            ],
            language: {
                emptyTable: '<div class="text-center p-4"><i class="fas fa-user-slash fa-2x text-muted mb-2"></i><br>No Follow Up found</div>'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'asc']],
        });

        // Filter form submit handler
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();
        });
    });

    // AJAX function for staff change
    function onStaffChange(selectElem, followUpId) {
        var staffId = selectElem.value;
        var url = "{{ route('followup.update', ':id') }}"; // placeholder
        url = url.replace(':id', followUpId);

        $.ajax({
            url: url,
            method: 'PUT',
            data: {
                staff_id: staffId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                table.ajax.reload(null, false);
            },
            error: function(xhr) {
                alert('Failed to update staff.');
            }
        });
    }
    $('#lead-industry').on('change', function() {
        populateSubindustries(this.value);
    });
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

    </script>
@endpush
