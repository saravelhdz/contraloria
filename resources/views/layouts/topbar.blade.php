  <!-- ========== Topbar Start ========== -->
  <div class="navbar-custom">
      <div class="topbar container-fluid">
          <div class="d-flex align-items-center gap-lg-2 gap-1">

              <!-- Topbar Brand Logo -->
              <div class="logo-topbar">
                  <!-- Logo light -->
                  <a href="/dashboard" class="logo-light">
                      <span class="logo-lg">
                          <img src="{{ asset('img/Honestidad-CS.svg') }}" alt="logo"
                              style="filter: grayscale(100%) brightness(300%);">
                      </span>
                      <span class="logo-sm">
                          <img src="{{ asset('img/CS.svg') }}" alt="small logo"
                              style="filter: grayscale(100%) brightness(300%);">
                      </span>
                  </a>

                  <!-- Logo Dark -->
                  <a href="/dashboard" class="logo-dark">
                      <span class="logo-lg">
                          <img src="{{ asset('img/Honestidad-CS.svg') }}" alt="dark logo">
                      </span>
                      <span class="logo-sm">
                          <img src="{{ asset('img/CS.svg') }}" alt="small logo">
                      </span>
                  </a>
              </div>

              <!-- Sidebar Menu Toggle Button -->
              <button class="button-toggle-menu">
                  <i class="mdi mdi-menu"></i>
              </button>

              <!-- Horizontal Menu Toggle Button -->
              <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                  <div class="lines">
                      <span></span>
                      <span></span>
                      <span></span>
                  </div>
              </button>
          </div>

          <ul class="topbar-menu d-flex align-items-center gap-3">

              <li class="d-none d-sm-inline-block">
                  <div class="nav-link" id="light-dark-mode" data-bs-toggle="tooltip" data-bs-placement="left"
                      title="Theme Mode">
                      <i class="ri-moon-line font-22"></i>
                  </div>
              </li>

              <li class="d-none d-md-inline-block">
                  <a class="nav-link" href="" data-toggle="fullscreen">
                      <i class="ri-fullscreen-line font-22"></i>
                  </a>
              </li>

              <li class="dropdown">
                  <a class="nav-link dropdown-toggle arrow-none nav-user px-2" data-bs-toggle="dropdown" href="#"
                      role="button" aria-haspopup="false" aria-expanded="false">
                      <span class="account-user-avatar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-user-square-rounded">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M12 13a3 3 0 1 0 0 -6a3 3 0 0 0 0 6z" />
                            <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                            <path d="M6 20.05v-.05a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v.05" />
                        </svg>
                    </span>
                      <span class="d-lg-flex flex-column gap-1 d-none">
                          <h5 class="my-0">{{ Auth::user()->name }}</h5>
                          <h6 class="my-0 fw-normal">
                              @if (Auth::user()->getRoleNames()->isNotEmpty())
                                  {{ Auth::user()->getRoleNames()->implode(', ') }}
                              @else
                                  Rol no asignado
                              @endif
                          </h6>
                      </span>

                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated profile-dropdown">
                      <!-- item-->
                      <div class=" dropdown-header noti-title">
                          <h6 class="text-overflow m-0">¡Bienvenido!</h6>
                      </div>

                      <!-- item-->
                      <a href="javascript:void(0);" class="dropdown-item">
                          <i class="mdi mdi-account-circle me-1"></i>
                          <span>Mi cuenta</span>
                      </a>

                      <!-- item-->
                      <a href="{{ route('logout') }}"
                          onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();"
                          class="dropdown-item">
                          <i class="mdi mdi-logout me-1"></i>
                          <span>{{ __('Logout') }}</span>
                      </a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                          @csrf
                      </form>
                  </div>
              </li>
          </ul>
      </div>
  </div>
  <!-- ========== Topbar End ========== -->