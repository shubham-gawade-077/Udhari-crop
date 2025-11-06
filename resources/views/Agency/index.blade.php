@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary"><i class="fas fa-users me-2"></i>Agency List</h4>
                    <button type="button" class="btn btn-sm btn-falcon-primary" id="btn-add-agency"><i class="fas fa-plus me-1"></i> Add Agency</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="agency-table">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Agency</th>
                                    <th style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Agency Modal -->
<div class="modal fade" id="agencyModal" tabindex="-1" aria-labelledby="agencyModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
    <h5 class="modal-title" id="agencyModalLabel">Add Agency</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <form id="agencyForm">
        <div class="modal-body">
            <input type="hidden" name="agency_id" id="agency_id">
            @if(auth()->user()->roleType === null || auth()->user()->roleType === 2)
                <div class="mb-3">
                    <label class="form-label" for="customer-select">Customer</label>
                    <select class="form-control" id="customer-select" name="client_id" required>
                        <option value="">Select Customer</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (isset($agency) && $agency->client_id == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="mb-3">
                <label for="agency_name" class="form-label">Name</label>
                <input type="text" class="form-control" id="agency_name" name="name" required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="saveAgencyBtn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('styles')
    <!-- Falcon theme core CSS (assumes you have it in your layout) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(function() {
        var table = $('#agency-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('agency.datatable') !!}",
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
            ],
            language: {
                emptyTable: '<div class="text-center p-4"><i class="fas fa-user-slash fa-2x text-muted mb-2"></i><br>No Agency found</div>'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'asc']],
        });

        // Open Add Agency Modal
        $('#btn-add-agency').on('click', function() {
            $('#agencyForm')[0].reset();
            $('#agency_id').val('');
            $('#agencyModalLabel').text('Add Agency');
            $('#agencyModal').modal('show');
        });

        // Handle Edit button click (delegated)
        $('#agency-table').on('click', '.btn-edit', function() {
            var agencyId = $(this).data('id');
            $.get("{{ url('agency') }}/" + agencyId + "/edit", function(data) {
                $('#agency_id').val(data.id);
                $('#agency_name').val(data.name);
                $('#agency_type').val(data.parent_id); // Set the type for editing
                // Set customer-select value if present in data
                if (data.client_id) {
                    $('#customer-select').val(data.client_id);
                }
                $('#agencyModalLabel').text('Edit Agency');
                $('#agencyModal').modal('show');
            });
        });

        // Handle form submit for add/edit
        $('#agencyForm').on('submit', function(e) {
            e.preventDefault();
            var agencyId = $('#agency_id').val();
            var url = agencyId ? "{{ url('agency') }}/" + agencyId : "{{ route('agency.store') }}";
            var method = agencyId ? 'PUT' : 'POST';
            var token = "{{ csrf_token() }}";
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize() + '&_token=' + token + (agencyId ? '&_method=PUT' : ''),
                success: function(response) {
                    if (response.success) {
                        $('#agencyModal').modal('hide');
                        Swal.fire('Success!', response.message, 'success');
                        table.ajax.reload(null, false);
                        location.reload();
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save agency.';
                    Swal.fire('Error!', msg, 'error');
                }
            });
        });

        // Delegate click event for delete buttons
        $('#agency-table').on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // AJAX delete
                    var agencyId = $(this).data('id');
                    var token = "{{ csrf_token() }}";
                    var actionUrl = "{{ url('agency') }}/" + agencyId;

                    $.ajax({
                        url: actionUrl,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: token
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Deleted!', response.message, 'success');
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            var msg = 'Failed to delete agency.';
                            if (xhr.responseJSON) {
                                msg = xhr.responseJSON.message || xhr.responseJSON.error || msg;
                            }
                            Swal.fire('Error!', msg, 'error');
                        }
                    });
                }
            });
        });
    });
    </script>
@endpush
