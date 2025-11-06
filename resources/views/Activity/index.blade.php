

@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h4 class="mb-0 text-primary">
                        <i class="fas fa-history me-2"></i> Activity Logs
                    </h4>
                        
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="activity-log-table">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th>#</th>
                                    <th>Model</th>
                                    <th>Record ID</th>
                                    <th>Action</th>
                                    <th>Information</th>
                                    <th>User name</th>
                                    <th>IP Address</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            {{-- <tbody class="text-center">
                                @forelse($logs as $index => $log)
                                    <tr>
                                        <td>{{ $logs->firstItem() + $index }}</td>
                                        <td>{{ class_basename($log->model_name) }}</td>
                                        <td>{{ $log->model_id }}</td>
                                        <td>
                                            <span class="badge bg-{{ 
                                                $log->action == 'created' ? 'success' : 
                                                ($log->action == 'updated' ? 'warning' : 'danger') 
                                            }}">
                                                {{ ucfirst($log->action) }}
                                            </span>
                                        </td>
                                        <td>{{ $log->information }}</td>
                                        <td>{{ $log->user_name }}</td>
                                        <td>{{ $log->ip_address }}</td>
                                        <td>{{ $log->created_at->format('d M Y h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-muted py-4">
                                            <i class="fas fa-info-circle me-1"></i> No activity logs found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>  --}}
                        </table>
                    </div>

                    {{-- Pagination --}}
                    {{-- <div class="d-flex justify-content-center my-3 small-pagination">
                        {{ $logs->links() }}
                    </div>  --}}
                </div>
            </div>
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
var table = $('#activity-log-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: "{!! route('ActivityLog.datatable') !!}",
    },
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
        { data: 'model_name', name: 'model_name' },
        { data: 'model_id', name: 'model_id' },
        // { data: 'action', name: 'action' },
        { 
                data: 'action', 
                name: 'action', 
                className: 'text-center',
                render: function(data) {
                    let badgeClass = 'secondary';
                    if (data === 'created') badgeClass = 'success';
                    else if (data === 'updated') badgeClass = 'warning';
                    else if (data === 'deleted') badgeClass = 'danger';
                    return `<span class="badge bg-${badgeClass}">${data.charAt(0).toUpperCase() + data.slice(1)}</span>`;
                }
            },
        { data: 'information', name: 'information' },
        { data: 'user_name', name: 'user_name' },
        { data: 'ip_address', name: 'ip_address' },
        { data: 'created_at', name: 'created_at' },
        
            ],
            language: {
                emptyTable: '<div class="text-center p-4"><i class="fas fa-user-slash fa-2x text-muted mb-2"></i><br>No activity logs found</div>'
            },
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[1, 'asc']],
        });
});
</script>
@endpush
