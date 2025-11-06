@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary"><i class="fas fa-users me-2"></i>Industry List</h4>
                    <button type="button" class="btn btn-sm btn-falcon-primary" id="btn-add-industry"><i class="fas fa-plus me-1"></i> Add Industry</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="industry-table">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Industry</th>
                                    <th>Industry Parent</th>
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

<!-- Industry Modal -->
<div class="modal fade" id="industryModal" tabindex="-1" aria-labelledby="industryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="industryModalLabel">Add Industry</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="industryForm">
        <div class="modal-body">
          <input type="hidden" name="industry_id" id="industry_id">
          <div class="mb-3">
            <label for="industry_type" class="form-label">Type</label>
            <select class="form-select" id="industry_type" name="type">
              <option value="">Select Type</option>
              @foreach($industries as $industry)
                <option value="{{ $industry->id }}">{{ $industry->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label for="industry_name" class="form-label">Name</label>
            <input type="text" class="form-control" id="industry_name" name="name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="saveIndustryBtn">Save</button>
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
        var table = $('#industry-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{!! route('industry.datatable') !!}",
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                { data: 'name', name: 'name' },
                { data: 'parent_name', name: 'parent_name' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' },
            ],
            language: {
                emptyTable: '<div class="text-center p-4"><i class="fas fa-user-slash fa-2x text-muted mb-2"></i><br>No Industry found</div>'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'asc']],
        });

        // Open Add Industry Modal
        $('#btn-add-industry').on('click', function() {
            $('#industryForm')[0].reset();
            $('#industry_id').val('');
            $('#industryModalLabel').text('Add Industry');
            $('#industryModal').modal('show');
        });

        // Handle Edit button click (delegated)
        $('#industry-table').on('click', '.btn-edit', function() {
            var industryId = $(this).data('id');
            $.get("{{ url('industry') }}/" + industryId + "/edit", function(data) {
                $('#industry_id').val(data.id);
                $('#industry_name').val(data.name);
                $('#industry_type').val(data.parent_id); // Set the type for editing
                $('#industryModalLabel').text('Edit Industry');
                $('#industryModal').modal('show');
            });
        });

        // Handle form submit for add/edit
        $('#industryForm').on('submit', function(e) {
            e.preventDefault();
            var industryId = $('#industry_id').val();
            var url = industryId ? "{{ url('industry') }}/" + industryId : "{{ route('industry.store') }}";
            var method = industryId ? 'PUT' : 'POST';
            var token = "{{ csrf_token() }}";
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize() + '&_token=' + token + (industryId ? '&_method=PUT' : ''),
                success: function(response) {
                    if (response.success) {
                        $('#industryModal').modal('hide');
                        Swal.fire('Success!', response.message, 'success');
                        table.ajax.reload(null, false);
                        location.reload();
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save industry.';
                    Swal.fire('Error!', msg, 'error');
                }
            });
        });

        // Delegate click event for delete buttons
        $('#industry-table').on('click', '.btn-delete', function(e) {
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
                    var industryId = $(this).data('id');
                    var token = "{{ csrf_token() }}";
                    var actionUrl = "{{ url('industry') }}/" + industryId;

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
                            var msg = 'Failed to delete industry.';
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
