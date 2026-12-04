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
  <h4 class="fw-bold py-3 mb-4">Property</h4>
  <nav aria-label="breadcrumb">
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a href="admin/dashboard" class="pjax">Dashboard</a>
      </li>
      <li class="breadcrumb-item">
        <a href="admin/property/pending" class="pjax">Pending Property</a>
      </li>
      <li class="breadcrumb-item active">Pending Property View</li>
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
        <div class="user-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <img class="img-fluid rounded mb-3 pt-1 mt-4" src="uploads/property_add/{{ $model->first_image }}" height="100" width="100" alt="Property image" />
            <div class="user-info text-center">
              <h4 class="mb-2">{{ $model->property_name }}</h4>
              <span class="badge bg-label-secondary mt-1">Upload By:- Owner</span>
            </div>
          </div>
        </div>
        <small class="card-text text-uppercase text-body-secondary small">Details</small>

        <div class="info-container">
          <ul class="list-unstyled my-3 py-1">
            <li class="d-flex align-items-center mb-4">
              <i class="icon-base bx bx-user"></i>
              <span class="fw-medium mx-2">Property Name:</span>
              <span>{{ $model->property_name }}</span>
            </li>
            <li class="d-flex mb-4">
              <i class="icon-base bx bx-envelope"></i>
              <span class="fw-medium mx-2">Property Address:</span>
              <span class="text-break">{{ $model->address }}</span>
            </li>
            <li class="d-flex align-items-center mb-4">
              <i class="icon-base bx bx-check"></i>
              <span class="fw-medium mx-2">Status:</span>
              @if($model->status == 0)
              <span class="badge rounded-pill bg-label-wa">Pending</span>
              @elseif($model->status == 1)
              <span class="badge rounded-pill bg-label-success">Approved</span>
              @elseif($model->status == 2)
              <span class="badge rounded-pill bg-label-danger">Rejected</span>  
            
              @endif
            </li>
          </ul>
          <div class="d-flex justify-content-center" style="gap: 10px;">   
             <button onclick="app.confirmAction(this);"
              data-action="{{ route('admin/pending-property/approved', ['id' => $model->id]) }}"
              class="btn btn-label-success" style="width: 150px; height: 45px;">
              Approved
            </button>
             <button onclick="app.confirmAction(this);"
              data-action="{{ route('admin/pending-property/reject', ['id' => $model->id]) }}"
              class="btn btn-label-danger" style="width: 150px; height: 45px;">
              Reject
            </button> 
            <button onclick="app.confirmAction(this);"
              data-action="{{ route('admin/pending-property/delete', ['id' => $model->id]) }}"
              class="btn btn-label-danger" style="width: 150px; height: 45px;">
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection