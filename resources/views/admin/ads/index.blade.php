@extends('admin.layouts.main')
@section('title')
Pages
@endsection
@section('content')
<!-- Content -->
<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Advrtisement</h4>
    
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="admin/dashboard" class="pjax">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">Advrtisement</li>
        </ol>

    </nav>
</div>

<!-- Invoice List Table -->
<div class="card">
    <div class="card-header justify-content-between">
        <h4 class="align-middle d-sm-inline-block d-none">Advrtisement</h4>
               <a href="advrtisement/create" class="btn btn-primary d-sm-inline-block d-none pjax" style="float: inline-end;">Create</a>
    </div>
    <div class="card-datatable table-responsive">
        <table class=" table table-bordered" id="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Type of Page</th>
                    <th>View Number set</th>
                    <th>Created at</th>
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
            url: '{{route("admin/advrtisement/list")}}',
            method: 'POST'
        }),
        columns: [

            {
                data: "id",
                responsivePriority: 6
            }, //,visible:false
            {
                data: "Image",
                responsivePriority: 6
            }, //,visible:false
               {
                   data: "type_of_page",
                   responsivePriority: 6
               }, //,visible:false
               {
                   data: "view_number_set",
                   responsivePriority: 6
               }, //,visible:false
                {
                   data: "created_at",
                   responsivePriority: 5
               },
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