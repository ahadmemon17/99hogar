@extends('admin.layouts.main')
@section('title')
User View
@endsection
@section('content')
<style>
  .btn-label-danger {
    display: unset !important;
  }
</style>
<div class="breadcrumb-box">
  <h4 class="fw-bold py-3 mb-4">Property Master</h4>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="admin/dashboard" class="pjax">Dashboard</a>
      </li>
      <li class="breadcrumb-item">
        <a href="admin/property-master/category" class="pjax">Category</a>
      </li>
      <li class="breadcrumb-item active">Category View</li>
    </ol>
  </nav>
</div>

<!-- Content -->
<div class="row">
  <!-- User Sidebar -->
  <div class="col-xl-12 col-lg-5 col-md-5 order-1 order-md-0">
    <!-- User Card -->
    <div class="card mb-4">
      <div class="card-body">
        <small class="card-text text-uppercase text-body-secondary small">Details</small>

        <div class="info-container">
          <ul class="list-unstyled my-3 py-1">
            <li class="d-flex align-items-center mb-4">
              <i class="icon-base bx bx-user"></i>
              <span class="fw-medium mx-2">Category Name:</span>
              <span>{{ $model->category_name}}</span>
            </li>
               <li class="d-flex mb-4">
               <i class="icon-base bx bx-envelope"></i>
               <span class="fw-medium mx-2">Created At:</span>
               <span class="text-break">{{ $model->created_at }}</span>
            </li>
          </ul>

          <div class="d-flex justify-content-center" style="gap: 10px;">
            <a href="{{ route('admin/property-master/make-category/update', ['id' => $model->id]) }}"
              class="btn btn-primary pjax" style="width: 150px; height: 45px;">
              Edit
            </a>

            <button onclick="app.confirmAction(this);"
              data-action="{{ route('admin/user/delete', ['id' => $model->id]) }}"
              class="btn btn-label-danger" style="width: 150px; height: 45px;">
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- /User Card -->
  </div>
  <!--/ User Sidebar -->
  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <!--/ User Pills -->
  
  </div>
  <!--/ User Content -->
</div>

<!-- Modals -->


@endsection