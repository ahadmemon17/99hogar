@extends('admin.layouts.main')
@section('title')
Agent Users
@endsection
@section('content')

<?php $sessionUser = auth()->user(); ?>

<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Agent Users</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="admin/dashboard" class="pjax">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Agent Users</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-datatable text-nowrap">
        <div class="row card-header flex-column flex-md-row pb-0">
            <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto mt-0">
                <h5 class="card-title mb-0 text-md-start text-center">Agents</h5>
            </div>
            <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto mt-0">
                <div class="dt-buttons btn-group flex-wrap mb-0">
                    @if($sessionUser->hasPermission('admin/user/create'))
                    <a href="{{ route('admin/user/create', ['seller_type' => 2]) }}" class="btn create-new btn-primary pjax" type="button">
                        <span class="d-flex align-items-center gap-2">
                            <i class="icon-base bx bx-plus icon-sm"></i>
                            <span class="d-none d-sm-inline-block">Create</span>
                        </span>
                    </a>
                    @endif
                </div>
            </div>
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
                        <th>Actions</th>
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
                url: '{{ route("admin/agent-user/list") }}',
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
                { data: "created_at", responsivePriority: 4 },
                { data: "action", orderable: false, responsivePriority: 1 }
            ],
            responsive: true,
            serverSide: true,
            order: [[0, "desc"]]
        });
    });
</script>
@endpush