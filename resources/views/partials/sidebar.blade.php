<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img  src="{{ asset('images/logo.png') }}"
              alt="CMS iMovies Logo"
              class="brand-image opacity-95 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">CMS iMovies</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>


              <li class="nav-item {{ request()->routeIs('adds.*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ request()->routeIs('adds.*') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-ui-checks-grid"></i>
                  <p>
                    Advertisements
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">

                     <li class="nav-item">
                        <a href="{{ route('adds.create') }}" class="nav-link {{ request()->routeIs('adds.create') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-circle"></i>
                        <p>Add New Advertisement</p>
                        </a>
                  </li>

                  <li class="nav-item">
                    <a href="{{ route('adds.index') }}" class="nav-link {{ request()->routeIs('adds.index') || request()->routeIs('adds.edit')  ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Advertisements List</p>
                    </a>
                  </li>
                   
                </ul>
              </li>
              
             <li class="nav-item {{ request()->routeIs('movieblogs.*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('movieblogs.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-box-seam-fill"></i>
                <p>
                  Movie Blogs
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <!-- Highlight if on the 'create' page -->
                  <a href="{{ route('movieblogs.create') }}" 
                    class="nav-link {{ request()->routeIs('movieblogs.create') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>New Movie Blogs</p>
                  </a>
                </li>

                <li class="nav-item">
                  <!-- Highlight if on 'index' or 'edit' page -->
                  <a href="{{ route('movieblogs.index') }}" 
                    class="nav-link {{ request()->routeIs('movieblogs.index') || request()->routeIs('movieblogs.edit') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Movie Blog List</p>
                  </a>
                </li>
              </ul>
            </li>

              

              <li class="nav-header">Report</li>


               <li class="nav-item">
                <a href="{{ route('reports.advertisement') }}" class="nav-link {{ request()->routeIs('reports.advertisement') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-box-arrow-in-right"></i>
                  <p>Advertisement</p>
                </a>
              </li>


              <li class="nav-item">
                <a href="{{ route('reports.movieblogs') }}" class="nav-link {{ request()->routeIs('reports.movieblogs') ? 'active' : '' }}">
                  <i class="nav-icon bi bi-box-arrow-in-right"></i>
                  <p>Movie Blog</p>
                </a>
              </li>

              

              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>