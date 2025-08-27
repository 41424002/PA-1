<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <style>
        .main-logo {
            height: 85px;
            width: auto;
            max-width: 300px;
            object-fit: contain;
        }

        .mini-logo {
            height: 45px;
            width: auto;
            max-width: 50px;
            object-fit: contain;
        }

        .navbar-brand-wrapper {
            background-color: #fff;
        }
    </style>
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
      <a class="navbar-brand brand-logo mr-5">
        <img src="{{ asset('images/Logo.png') }}" alt="Hotel Balige Beach Logo" class="main-logo"/>
      </a>
      <a class="navbar-brand brand-logo-mini" href="#">
        <img src="{{ asset('images//Logo.png') }}" alt="HBB Logo" class="mini-logo"/>
      </a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
      <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
        <span class="icon-menu"></span>
      </button>
      <ul class="navbar-nav mr-lg-2">
        
      </ul>
      <ul class="navbar-nav navbar-nav-right">
        <li class="nav-item nav-profile dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
            <img src="{{ asset('assets/images/faces/face28.jpg') }}" alt="profile"/>
          </a>
          <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item">
                <i class="ti-power-off text-danger"></i>
                Logout
              </button>
            </form>
          </div>
        </li>
      </ul>
    </div>
  </nav>
