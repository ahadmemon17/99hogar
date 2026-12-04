@extends('layouts.real') @section('title', 'Inquiries') @section('content')
<style>
    body::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(-66deg, rgb(243 158 150 / 20%) 14%, rgb(94 129 244 / 25%) 86%);
        z-index: -1;
    }

    .residential-section {
        display: none;
    }

    .text-danger {
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .is-invalid {
        border-color: #dc3545;
    }

    .dashboard-section {
        display: block !important;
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
        border-radius: 0 !important;
        float: unset !important;
    }
    header .container-fluid {
        padding: 0 !important;
    }
    .site-nav .main-logo {
        display: none !important;
    }
    .site-nav .site-navigation .site-menu {
        width: 100% !important;
        justify-content: center;
    }
    .sidebar-logo {
        text-align: center;
        padding-bottom: 10px;
    }

    .form-control:hover,
    .form-control:active,
    .form-control:focus {
        color: #212529;
        background-color: #fff;
        border-color: #8090a5 !important;
        outline: 0;
        -webkit-box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 32, 74, 0.25) !important;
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
            left: 0;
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
        .mob-post.d-block.d-md-none .loggedin-icn {
            bottom: -10px !important;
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
        <div id="inquiries-block" class="dashboard-section">
            <div class="common-title d-flex justify-content-between gap-2 flex-wrap pb-3 align-items-start">
                <h2 class="pb-0">Inquiries</h2>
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
                        <tr>
                            <td class="img-td">
                                <div class="tbl-img-wrap">
                                    <img src="new_theme/images/img_2.jpg" alt="Property Image" class="tbl-img" /> <br />
                                    <div class="tbl-img-content">
                                        <h6 class="mb-0">Flate</h6>
                                        <span> 402, Yaman, Chandlodiya, Ahmedabad, Gujarat </span>
                                    </div>
                                </div>
                            </td>
                            <td>25 May 2025</td>
                            <td>
                                <span style="background-color: #fff4cc; padding: 4px 10px; border-radius: 6px"
                                    >Pending</span
                                >
                            </td>
                            <td>Sell</td>

                            <td class="detail-td">
                                <div class="detail-col">
                                    <h6 class="mb-0">₹50,000</h6>
                                    <span>Total Area: 5000 Sq.Ft</span>
                                </div>
                            </td>
                            <td>
                                <div class="tbl-icn-row">
                                    <a href="javascript:void(0)" class="tbl-icn" title="Edit"
                                        ><i class="la la-edit"></i
                                    ></a>
                                    <a href="javascript:void(0)" class="tbl-icn" title="Delete"
                                        ><i class="la la-trash"></i
                                    ></a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
