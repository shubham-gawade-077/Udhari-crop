@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary"><i class="fas fa-users me-2"></i>Follow Up Status List</h4>
                    <button type="button" class="btn btn-sm btn-falcon-primary" id="btn-add-followstatus"><i class="fas fa-plus me-1"></i> Add Follow Up Status</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="follow-status-table">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Name</th>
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

<!-- Follow Up Status Modal -->
<div class="modal fade" id="followStatusModal" tabindex="-1" aria-labelledby="followStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
            <div class="modal-header">
        <h5 class="modal-title" id="followStatusModalLabel">Add Follow Up Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
    <form id="followStatusForm">
        <div class="modal-body">
          <input type="hidden" name="follow_status_id" id="follow_status_id">
          <div class="mb-3">
            <label for="follow_status_name" class="form-label">Name</label>
            <input type="text" class="form-control" id="follow_status_name" name="name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="saveFollowStatusBtn">Save</button>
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
        var table = $('#follow-status-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('follow-status.datatable') !!}",
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
            ],
            language: {
                emptyTable: '<div class="text-center p-4"><i class="fas fa-user-slash fa-2x text-muted mb-2"></i><br>No Follow Up Status found</div>'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'asc']],
        });

        // Open Add Follow Up Status Modal
        $('#btn-add-followstatus').on('click', function() {
            $('#followStatusForm')[0].reset();
            $('#follow_status_id').val('');
            $('#followStatusModalLabel').text('Add Follow Up Status');
            $('#followStatusModal').modal('show');
        });

        // Handle Edit button click (delegated)
        $('#follow-status-table').on('click', '.btn-edit', function() {
            var followStatusId = $(this).data('id');
            $.get("{{ url('follow-status') }}/" + followStatusId + "/edit", function(data) {
                $('#follow_status_id').val(data.id);
                $('#follow_status_name').val(data.name);
                $('#followStatusModalLabel').text('Edit Follow Up Status');
                $('#followStatusModal').modal('show');
            });
        });

        // Handle form submit for add/edit
        $('#followStatusForm').on('submit', function(e) {
            e.preventDefault();
            var followStatusId = $('#follow_status_id').val();
            var url = followStatusId ? "{{ url('follow-status') }}/" + followStatusId : "{{ route('follow-status.store') }}";
            var method = followStatusId ? 'PUT' : 'POST';
            var token = "{{ csrf_token() }}";
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize() + '&_token=' + token + (followStatusId ? '&_method=PUT' : ''),
                success: function(response) {
                    if (response.success) {
                        $('#followStatusModal').modal('hide');
                        Swal.fire('Success!', response.message, 'success');
                        table.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save follow up status.';
                    Swal.fire('Error!', msg, 'error');
                }
            });
        });

        // Delegate click event for delete buttons
    $('#follow-status-table').on('click', '.btn-delete', function(e) {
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
                    var followStatusId = $(this).data('id');
                    var token = "{{ csrf_token() }}";
                    var actionUrl = "{{ url('follow-status') }}/" + followStatusId;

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
                            var msg = 'Failed to delete follow up status.';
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
