  <!-- Sidebar -->

  <div class="sidebar">
      <div class="logo_content d-flex align-items-center justify-content-between">

          <i class="las la-arrow-circle-right" id="btn"></i>
      </div>
      <div class="sidebar-logo">
        <a href="{{ route('home') }}">
            <img src="{{ $general->getFileUrl(config('setting.app_logo'), 'logo') }}" alt="{{ config('setting.app_name') }}" class="main-logo">
        </a>
      </div>
      <ul class="nav_list list-unstyled heading_list">
          <li>
              <h6>MANAGE LISTING</h6>
          </li>
      </ul>
      <ul class="nav_list list-unstyled">
          <li>
              <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" data-target="dashboard-block">
                  <i class="las la-th-large"></i>
                  <span class="links_name">Dashboard</span>
              </a>
              <span class="tooltip">Dashboard</span>
          </li>
          <li>
              <a href="{{ route('add-property') }}" class="{{ request()->routeIs('add-property') ? 'active' : '' }}" data-target="add-property-block">
                  <i class="las la-plus-square"></i>
                  <span class="links_name">Add Property</span>
              </a>
              <span class="tooltip">Add property</span>
          </li>
          <li>
              <a href="{{ route('my-properties') }}" class="{{ request()->routeIs('my-properties') ? 'active' : '' }}" data-target="my-properties-block">
                  <i class="las la-user"></i>
                  <span class="links_name">My Properties</span>
              </a>
              <span class="tooltip">My properties</span>
          </li>
          <li>
              <a href="{{ route('my-reels') }}" class="{{ request()->routeIs('my-reels') ? 'active' : '' }}">
                  <i class="las la-video"></i>
                  <span class="links_name">My Reels</span>
              </a>
              <span class="tooltip">My Reels</span>
          </li>
          <li>
              <a href="{{ route('recently-view') }}" class="{{ request()->routeIs('recently-view') ? 'active' : '' }}" data-target="recently-viewed-block">
                  <i class="las la-eye"></i>
                  <span class="links_name">Recently Viewed</span>
              </a>
              <span class="tooltip">Recently viewed</span>
          </li>
          <li>
              <a href="{{ route('favorite-properties') }}" class="{{ request()->routeIs('favorite-properties') ? 'active' : '' }}" data-target="favorite-block">
                  <i class="las la-heart"></i>
                  <span class="links_name">Favorites</span>
              </a>
              <span class="tooltip">Favorites</span>
          </li>
          <li>
              <a href="{{ route('inquiries') }}" class="{{ request()->routeIs('inquiries') ? 'active' : '' }}" data-target="inquiries-block">
                  <i class="las la-envelope-open-text"></i>
                  <span class="links_name">Inquiries</span>
              </a>
              <span class="tooltip">Inquiries</span>
          </li>
          <li>
              <a href="{{ route('my-packages') }}" class="{{ request()->routeIs('my-packages') ? 'active' : '' }}" data-target="my-package-block">
                  <i class="las la-box"></i>
                  <span class="links_name">My Package</span>
              </a>
              <span class="tooltip">My Package</span>
          </li>

      </ul>
      <ul class="nav_list list-unstyled heading_list act-list">
          <li>
              <h6>MANAGE ACCOUNT</h6>
          </li>
      </ul>
      <ul class="nav_list list-unstyled">
          <li>
              <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}" data-target="my-profile-block">
                  <i class="las la-user"></i>

                  <span class="links_name">My profile</span>
              </a>
              <span class="tooltip">My profile</span>
          </li>

          <li>
              <a href="javascript:void(0)"
                  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="las la-sign-out-alt"></i>
                  <span class="links_name">Logout</span>
              </a>
              <span class="tooltip">Logout</span>

              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
              </form>
          </li>

      </ul>
  </div>

  <!-- <script>
document.addEventListener("DOMContentLoaded", function() {
    let btn = document.querySelector(".user-side #btn") || document.querySelector(".user-side #btn");
    let sidebar = document.querySelector(".user-side .sidebar");
    let searchBtn = document.querySelector(".user-side .bx-search");
    let body = document.querySelector("body");
    let homeContent = document.querySelector(".home_content.container-fluid");

    function setSidebarState() {
        if (window.innerWidth >= 1200) {
            sidebar.classList.add("active");
        } else {
            sidebar.classList.remove("active");
        }
    }

    setSidebarState();
    window.addEventListener("resize", setSidebarState);

    btn && btn.addEventListener("click", function() {
        sidebar.classList.toggle("active");
        // Toggle blur effect on body and home_content
        body.classList.toggle("blurred");
        homeContent.classList.toggle("blurred");

        if (btn.classList.contains("bx-menu")) {
            btn.classList.replace("bx-menu", "bx-menu-alt-right");
        } else {
            btn.classList.replace("bx-menu-alt-right", "bx-menu");
        }
    });

    if (searchBtn) {
        searchBtn.addEventListener("click", function() {
            sidebar.classList.toggle("active");
            body.classList.toggle("blurred");
            homeContent.classList.toggle("blurred");
        });
    }

    document.querySelectorAll(".nav_list a[data-target]").forEach(link => {
        link.addEventListener("click", function(e) {
            e.preventDefault();

            // Remove "active" from all sidebar links
            document.querySelectorAll(".nav_list a").forEach(a => a.classList.remove("active"));
            this.classList.add("active");

            // Hide all sections
            document.querySelectorAll(".dashboard-section").forEach(sec => {
                sec.classList.remove("active");
            });

            // Show the section with the matching id
            const target = this.getAttribute("data-target");
            if (target) {
                const targetEl = document.getElementById(target);
                if (targetEl) {
                    targetEl.classList.add("active");
                }
            }

            // Only close sidebar on screens smaller than 991px
            if (window.innerWidth < 991) {
                sidebar.classList.remove("active");
                body.classList.remove("blurred");
                homeContent.classList.remove("blurred");
            }
        });
    });
});
</script> -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    let btn = document.querySelector(".user-side #btn");
    let sidebar = document.querySelector(".user-side .sidebar");
    let body = document.querySelector("body");
    let homeContent = document.querySelector(".home_content.container-fluid");

    // Set initial sidebar state based on screen width
    // Active (open) on desktop (>=1200px), closed on mobile
    function setSidebarState() {
        if (window.innerWidth >= 1200) {
            sidebar.classList.add("active");
        } else {
            sidebar.classList.remove("active");
            body.classList.remove("blurred");
            homeContent && homeContent.classList.remove("blurred");
        }
    }

    // Set initial state on page load
    setSidebarState();

    // Update state on window resize
    window.addEventListener("resize", setSidebarState);

    if (btn) {
        btn.addEventListener("click", function () {
            sidebar.classList.toggle("active");
            body.classList.toggle("blurred");
            homeContent && homeContent.classList.toggle("blurred");

            if (btn.classList.contains("bx-menu")) {
                btn.classList.replace("bx-menu", "bx-menu-alt-right");
            } else {
                btn.classList.replace("bx-menu-alt-right", "bx-menu");
            }
        });
    }

});
</script>
  <!-- End Sidebar -->