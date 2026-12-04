@extends('admin.layouts.main')
@section('title')
Pending Proprety list
@endsection
@section('content')

<!-- Content -->
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Pages</h4>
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
    <div class="card-header justify-content-between">
        <h4 class="align-middle d-sm-inline-block d-none">Pending Proprety list</h4>
    </div>
    <div class="card-datatable table-responsive">
        <table class=" table table-bordered" id="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Address</th>
                    <th>Price</th>
                    <th>Date Published</th>
                    <th>Posted By</th>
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
            url: '{{route("admin/pending-propertylist/list")}}',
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
                data: "Status",
                responsivePriority: 6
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