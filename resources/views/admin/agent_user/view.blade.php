@extends('admin.layouts.main')
@section('title')
Agent Details
@endsection
@section('content')

<div class="breadcrumb-box">
    <h4 class="fw-bold py-3 mb-4">Agent Details</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin/dashboard" class="pjax">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="admin/agent-user" class="pjax">Agents</a></li>
            <li class="breadcrumb-item active">{{ $model->name }}</li>
        </ol>
    </nav>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $model->name }}</h5>
        <dl class="row mb-0">
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $model->email }}</dd>
            <dt class="col-sm-3">Phone</dt>
            <dd class="col-sm-9">{{ $model->phone }}</dd>
            <dt class="col-sm-3">City</dt>
            <dd class="col-sm-9">{{ optional($model->city_info)->city }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">{{ $model->status ? 'Active' : 'Inactive' }}</dd>
            <dt class="col-sm-3">Created At</dt>
            <dd class="col-sm-9">{{ $general->dateFormat($model->created_at) }}</dd>
        </dl>
        <a href="{{ route('admin/agent-user/update', ['id' => $model->id]) }}" class="btn btn-primary pjax">Edit</a>
        <a href="{{ route('admin/agent-user') }}" class="btn btn-secondary pjax">Back</a>
    </div>
</div>

@endsection