@extends('admin.layouts.main')
@section('title')
Builder Users
@endsection
@section('content')

<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Builder Users</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="admin/dashboard" class="pjax">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Builder Users</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-datatable text-nowrap">
        <div class="card-header">
            <h5 class="card-title mb-0">Builders</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table table-bordered table-responsive" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Type</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
    documentReady(function() {
        datatableObj = $('#data-table').DataTable({
            ajax: dataTableAjax({
                url: '{{ route("admin/builder-user/list") }}',
                method: 'post',
            }),
            columns: [{ data: "id", responsivePriority: 4 },
                { data: "image", responsivePriority: 4 },
                { data: "name", responsivePriority: 4 },
                { data: "email", responsivePriority: 2 },
                { data: "role", responsivePriority: 2 },
                { data: "type", responsivePriority: 2 },
                { data: "phone", responsivePriority: 3 },
                { data: "city", responsivePriority: 4 },
                { data: "status", responsivePriority: 5 },
                { data: "created_at", responsivePriority: 4 }
            ],
            responsive: true,
            serverSide: true,
            order: [[0, "desc"]]
        });
    });
</script>
@endpush