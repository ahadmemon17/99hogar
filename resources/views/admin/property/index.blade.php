@extends('admin.layouts.main')
@section('title')
Proprety list
@endsection
@section('content')

<!-- Content -->
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Proprety</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="admin/dashboard" class="pjax">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Pending Proprety list</li>
        </ol>
    </nav>
</div>

<!-- Invoice List Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <h4 class="mb-0">Pending Proprety list</h4>
        <a href="{{ route('admin/property-list/create') }}" class="btn btn-primary pjax flex-shrink-0">
            <i class="icon-base bx bx-plus me-1"></i>
            Create Property
        </a>
    </div>
    <div class="card-datatable table-responsive">
        <table class=" table table-bordered" id="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Property Title</th>
                     <th>Address</th>
                    <th>Price</th>
                    <th>Date Published</th>
                    <th>Posted By</th>
                    <th>Username</th>
                    <th>Contact Details</th>
                    <th>Purpose</th>
                    <th>Category</th>
                    <th>property Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- / Content -->


<!--Bootstrap Tables-->
@endsection
@push('scripts')
<script>
    documentReady(function() {
        datatableObj = $('#data-table').DataTable({
            stateSave: true,
            ajax: dataTableAjax({
                url: '{{route("admin/property-list/list")}}',
                method: 'POST'
            }),
            columns: [

                {
                    data: "id",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "image",
                    responsivePriority: 6
                }, //,visible:false
                  {
                    data: "property_title",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Address",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Price",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Date_Published",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Posted_By",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Username",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Contact_Details",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Purpose",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "Category",
                    responsivePriority: 6
                }, //,visible:false
                {
                    data: "property_Type",
                    responsivePriority: 6
                },
                {
                    data: "Status",
                    responsivePriority: 1
                }, //,visible:false
                {
                    data: "action",
                    bSortable: false,
                    responsivePriority: 2
                }
            ],
            responsive: true,
            serverSide: true,
            "order": [
                [0, "desc"]
            ]
        });
    });
</script>
@endpush