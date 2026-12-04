@extends('layouts.real')
@section('title', 'My Properties')
 
@section('content')
<style>
    body::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        -66deg,
        rgb(243 158 150 / 20%) 14%,
        rgb(94 129 244 / 25%) 86%
    );
    z-index: -1;
    }
    .dashboard-section {
        display: block !important
    }

    .dashboard-section.active {
        /* display: block; */
    }

    .site-footer {
        display: none !important;
    }

    .footer-m__fixed-links {
        z-index: 9999999999 !important;
    }

    body {
        overflow: unset;
    }
    .site-nav {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    position: fixed !important; 
    }
    .menu-bg-wrap {
            max-width: 100% !important;
                border-radius: 0  !important; 
                float: unset !important;
    }
    header .container-fluid {
            padding: 0 !important;
    }
    .site-nav .main-logo {
        display : none !important;
    }
    .site-nav .site-navigation .site-menu {
        width: 100% !important;
            justify-content: center;
    }
    .sidebar-logo {
  
    text-align: center;
    padding-bottom: 10px;
}
@media (max-width: 991px) {
    header .container-fluid {
        max-width: 100% !important;
    }
    .user-side .sidebar #btn {
               top: 54px !important;
        left: 133%;
        background: #5e81f4;
        border-radius: 0 50px 50px 0;
        font-size: 33px;
    }
    .user-side .sidebar {
            left: -100px;
    }
    .user-side .sidebar.active {
        left :0 ;
    }
      .mob-post {
        right: 100px;
        /* width: 169px; */
        top: -1px;
    }
  .mob-post a span {
    top: -6px;
  }
    .mob-post.d-block.d-md-none .loggedin-icn {
                bottom: -10px !important;
    }   
     .user-profile-nav-mobile {
        top: 8px;
    }
}
@media (max-width: 991.98px) {
    .loggedin-icn {
        bottom: -1px !important;
    }
}

</style>
<div class="user-side main-dash-page">
    @include('site.sidebar')
    <div class="home_content container-fluid">
        <div id="my-properties-block" class="dashboard-section  main-boxes">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                <h2 class="pb-0">My Properties</h2>
            </div>
            <div class="common-tbls">
                <table class="table table-hover bg-white rounded rounded-2">
                    <thead>
                        <tr>
                            <th scope="col">Listing Title</th>
                            <th scope="col">Date Published</th>
                            <th scope="col">Status</th>
                            <th scope="col">Purpose</th>
                            <th scope="col">Details</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($properties as $property)
                        <tr>
                            <td class="img-td">
                                @php
                                    $propertyImages = json_decode($property->property_images ?? '[]', true);
                                    $propertyImages = is_array($propertyImages) ? $propertyImages : [];
                                    $imageName = $property->first_image ?: ($propertyImages[0] ?? null);
                                    $imagePath = $imageName && file_exists(public_path('uploads/property_add/' . basename($imageName)))
                                        ? asset('uploads/property_add/' . basename($imageName))
                                        : asset('uploads/no-property.png');
                                @endphp
                                <div class="tbl-img-wrap">
                                    <img src="{{ $imagePath }}" alt="{{ $property->property_name }} image" class="tbl-img">
                                    <div class="tbl-img-content">
                                        <h6 class="mb-0">{{ $property->property_name }}</h6>
                                        
                                        <span>
                                            {{ $property->address }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($property->add_date)->format('d F Y') }}</td>
                            <td>
                                @if($property->status == 0)
                                <span style="background-color:#fff4cc; padding:4px 10px; border-radius:6px;">
                                    Pending
                                </span>
                                @elseif($property->status == 1)
                                <span style="background-color:#d4edda; padding:4px 10px; border-radius:6px;">
                                    Approved
                                </span>
                                @elseif($property->status == 2)
                                <span style="background-color:#f8d7da; padding:4px 10px; border-radius:6px;">
                                    Rejected
                                @endif
                            </td>
                            <td>Sell</td>
                            <td class="detail-td">
                                <div class="detail-col">
                                    <h6 class="mb-0">₹{{ $property->expectedprice }}</h6> <span>Total Area: {{$property->carpetarea}} Sq.Ft</span>
                                </div>
                            </td>
                            <td>
                                 
                                <div class="tbl-icn-row">
                                    <a href="{{ route('my-properties.view', $property) }}" class="tbl-icn" title="View property" aria-label="View property"><i class="la la-eye"></i></a>
                                    <a href="{{ route('edit-property', ['id' => $property->id]) }}" class="tbl-icn" title="Edit property" aria-label="Edit property"><i class="la la-edit"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection