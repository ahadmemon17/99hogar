<style>
    #layout-menu .admin-brand-favicon-wrap {
        display: none;
    }

    #layout-menu .admin-brand-full {
        display: inline-block;
    }

    html.layout-compact.layout-menu-fixed.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .admin-brand-favicon-wrap {
        display: inline-flex;
    }

    html.layout-compact.layout-menu-fixed.layout-menu-collapsed:not(.layout-menu-hover) #layout-menu .admin-brand-full {
        display: none;
    }
    
</style>
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme" data-bg-class="bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin/dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo admin-brand-favicon-wrap">
                <span class=" me-2">
                    <img src="{{ $general->getFileUrl(config('setting.app_favicon'), 'logo') }}"
                        alt="{{ config('setting.app_name') }}" class="rounded h-px-44 admin-brand-favicon" />
                </span>
            </span>
            <img src="{{ $general->getFileUrl(config('setting.app_logo'), 'logo') }}"
                alt="{{ config('setting.app_name') }}" style="height: 60px !important; width: 190px;" class="rounded h-px-44 admin-brand-full" />
        </a>
    
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base bx bx-chevron-left"></i>
        </a>
    </div>
    <div class="menu-divider mt-0"></div>
    <div class="menu-inner-shadow" style="display: none;"></div>
    <ul class="menu-inner py-1 ps ps--active-y">
        <li class="menu-item active-menu" data-active_menu_links="admin/dashboard">
            <a href="{{ route('admin/dashboard') }}" class="menu-link pjax">
                <i class="menu-icon icon-base bx bx-home-smile"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li> 
        <li class="menu-item active-menu" data-active_menu_links="admin/plans,admin/plans/create,admin/plans/*">
            <a href="{{ route('admin/plans') }}" class="menu-link pjax">
                <i class="menu-icon icon-base bx bx-credit-card"></i>
                <div data-i18n="Plans">Plans</div>
            </a>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Content</span>
        </li>
        <li class="menu-item active-menu" data-active_menu_links="admin/web-setting">
            <a href="{{ route('admin/web-setting') }}" class="menu-link pjax">
                <i class="menu-icon icon-base bx bx-palette"></i>
                <div data-i18n="Website Colors">Website Colors</div>
            </a>
        </li>
        @if($sessionUser->hasPermission('admin_user'))
        <!-- <li class="menu-item active-menu"
                        data-active_menu_links="admin/user,admin/user/create,admin/user/view,admin/user/update">
                        <a href="{{ route('admin/user') }}" class="menu-link pjax" data-pjax-cache="true">
                            <i class="menu-icon icon-base bx bx-user"></i>
                            <div data-i18n="Users">Users</div>
                        </a>
                    </li> -->
        @endif
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-user"></i>
                <div data-i18n="Users">Users</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/user/create">
                    <a href="{{ route('admin/user/create') }}" class="menu-link pjax">
                        <div data-i18n="Add Users">Add Users</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/owner-user">
                    <a href="{{ route('admin/owner-user') }}" class="menu-link pjax">
                        <div data-i18n="Owner List">Owner List</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/agent-user">
                    <a href="{{ route('admin/agent-user') }}" class="menu-link pjax">
                        <div data-i18n="Agents List">Agents List</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/builder-user">
                    <a href="{{ route('admin/builder-user') }}" class="menu-link pjax">
                        <div data-i18n="Builder List">Builder List</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="{{route('admin/property-list')}}" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-home"></i>
                <div data-i18n="Proparty">Proparty</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="{{ route('admin/pending-property') }}">
                    <a href="{{ route('admin/pending-property') }}" class="menu-link pjax">
                        <div data-i18n="Pending List">Pending List</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="{{ route('admin/approved-property') }}">
                    <a href="{{ route('admin/approved-property') }}" class="menu-link pjax">
                        <div data-i18n="Approved List">Approved List</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="{{ route('admin/rejected-property') }}">
                    <a href="{{ route('admin/rejected-property') }}" class="menu-link pjax">
                        <div data-i18n="Rejected List">Rejected List</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="{{route('admin/deleted-property')}}">
                    <a href="{{route('admin/deleted-property')}}" class="menu-link pjax">
                        <div data-i18n="Deleted Proparty">Deleted Proparty</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-collection"></i>
                <div data-i18n="Proparty Master">Proparty Master</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/property-master/make-category') }}" class="menu-link pjax">
                        <div data-i18n="Category">Category</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/property-master/make-type') }}" class="menu-link pjax">
                        <div data-i18n="Purpose">Purpose</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/property-master/make-feature') }}" class="menu-link pjax">
                        <div data-i18n="Property Type">Property Type</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-chart"></i>
                <div data-i18n="Attribute">Attribute</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Number of Bedroom">Number of Bedroom</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Construction Status">Construction Status</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Area">Area</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Furnishing Status">Furnishing Status</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Amenities">Amenities</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Property Facing">Property Facing</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Location Advantages">Location Advantages</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Property Features">Property Features</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Society/Building Features">Society/Building Features</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-envelope"></i>
                <div data-i18n="Inquiry">Inquiry</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Contact us">Contact us</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Proparty">Proparty</div>
                    </a>
                </li>

            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-pencil"></i>
                <div data-i18n="Blogs">Blogs</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/blog-list,admin/blog-list/create,admin/blog-list/edit">
                    <a href="{{ route('admin/blog-list') }}" class="menu-link pjax">
                        <div data-i18n="Blog list">Blog list</div>
                    </a>
                </li>
                <li class="menu-item active-menu" data-active_menu_links="admin/stories,admin/stories/create,admin/stories/edit">
                    <a href="{{ route('admin/stories') }}" class="menu-link pjax">
                        <div data-i18n="Latest Stories">Latest Stories</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu"
            data-active_menu_links="admin/user,admin/user/create,admin/user/view,admin/user/update">
            <a href="{{ route('admin/user') }}" class="menu-link pjax" data-pjax-cache="true">
                <i class="menu-icon icon-base bx bx-book-content"></i>
                <div data-i18n="Pages">Pages</div>
            </a>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-package"></i>
                <div data-i18n="Package Management">Package Management</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Proparty View Package">Proparty View Package</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Proparty Inquiry Package">Proparty Inquiry Package</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-filter"></i>
                <div data-i18n="Filter by Proparty">Filter by Proparty</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Exclusive Properties">Exclusive Properties</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu"
            data-active_menu_links="admin/user,admin/user/create,admin/user/view,admin/user/update">
            <a href="{{ route('admin/user') }}" class="menu-link pjax" data-pjax-cache="true">
                <i class="menu-icon icon-base bx bx-wallet"></i>
                <div data-i18n="Payment Details">Payment Details</div>
            </a>
        </li>
        <li class="menu-item active-menu" data-active_menu_links="admin/advrtisement,admin/advrtisement/update,admin/advrtisement/list,admin/advrtisement/create">
            <a href="{{ route('admin/advrtisement')}}" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-news"></i>
                <div data-i18n="Advrtisement">Advrtisement</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Property Page">Property Page</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item active-menu" data-active_menu_links="admin/reels,admin/reels/create,admin/reels/*">
            <a href="{{ route('admin/reels') }}" class="menu-link pjax">
                <i class="menu-icon icon-base bx bx-video"></i>
                <div data-i18n="Reels">Reels</div>
            </a>
        </li>
        @if($sessionUser->hasPermission(['admin_setting', 'admin_seo', 'admin_admin', 'admin_device', 'admin_user_activity', 'admin_page', 'admin_emailtemplate']))
        <li class="menu-item active-menu" data-active_menu_class="open">
            <a href="javascript:void(0);" class="menu-link menu-toggle pjax">
                <i class="menu-icon icon-base bx bx-cog"></i>
                <div data-i18n="Setting">Setting</div>
            </a>
            <ul class="menu-sub">
                @if($sessionUser->hasPermission('admin_setting'))
                <li class="menu-item active-menu" data-active_menu_links="admin/setting/update">
                    <a href="{{ route('admin/setting/update') }}" class="menu-link pjax">
                        <div data-i18n="Setting">Setting</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_seo'))
                <li class="menu-item active-menu"
                    data-active_menu_links="admin/seo/create,admin/seo/update,admin/seo/meta">
                    <a href="{{ route('admin/seo/meta') }}" class="menu-link pjax" data-pjax-cache="true"
                        data-active_menu_links="admin/seo/create">
                        <div data-i18n="Seo Meta">Seo Meta</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_admin'))
                <li class="menu-item active-menu"
                    data-active_menu_links="admin/admin,admin/admin/create,admin/admin/view,admin/admin/update">
                    <a href="{{ route('admin/admin') }}" class="menu-link pjax" data-pjax-cache="true">
                        <div data-i18n="Admin">Admin</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_device'))
                <li class="menu-item active-menu" data-active_menu_links="admin/device">
                    <a href="{{ route('admin/device') }}" class="menu-link pjax" data-pjax-cache="true">
                        <div data-i18n="Device">Device</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_user_activity'))
                <li class="menu-item active-menu" data-active_menu_links="admin/user-activity">
                    <a href="{{ route('admin/user-activity') }}" class="menu-link pjax" data-pjax-cache="true">
                        <div data-i18n="Activity">Activity</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_page'))
                <li class="menu-item active-menu" data-active_menu_links="admin/pages,admin/page/update">
                    <a href="{{ route('admin/page') }}" class="menu-link pjax" data-pjax-cache="true">
                        <div data-i18n="Pages">Pages</div>
                    </a>
                </li>
                @endif

                @if($sessionUser->hasPermission('admin_emailtemplate'))
                <li class="menu-item active-menu"
                    data-active_menu_links="admin/email-template,admin/email-template/update">
                    <a href="{{ route('admin/email-template') }}" class="menu-link pjax" data-pjax-cache="true">
                        <div data-i18n="Email Template">Email Template</div>
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif
        <li class="menu-item">
            <a href="{{ route('admin/auth/logout') }}" class="menu-link">
                <i class="menu-icon" style="font-size:12px;"><svg class="dropdown-icon" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        style="width:22px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>
</aside>