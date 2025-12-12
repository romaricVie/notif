<!-- Navigation -->
<!-- ======= Header ======= -->
<style>
  .sidebar{
    background-color: #202020;
    
  }
</style>


  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="" class="logo d-flex align-items-center">
        <img src="{{asset('assets/img/logo.jpg')}}" alt="">
        <span class="d-none d-lg-block">échéancier</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->
    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{asset('assets/img/user.png')}}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{auth()->user()->name}}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
               <form 
                  method="POST"
                  action="{{route('logout')}}" 
                  class="nav-item" 
                  >

                 @csrf
                  <a class="dropdown-item d-flex align-items-center" type="submit">
                     <button type="submit" class="btn"><i class="bi bi-box-arrow-right"></i> Deconnexion</button type="submit">
                  </a>
               </form>
            </li>
                   <li><a href="{{route('users.index')}}" class="dropdown-item d-flex align-items-center"><i class="bi bi-person-check"></i>Administration</a></li>
 
          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav>

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

       <li class="nav-item">
        <a class="nav-link collapsed bg-black text-white" href="/">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
       </li><!-- End Dashboard Nav -->
       <li class="nav-item">
          <a class="nav-link collapsed bg-black text-white" href="{{route('echeanciers.index')}}">
               <i class="bi bi-list-task"></i><span>échéancier</span>
          </a>
       </li>
       <!--  Categorie Nav -->
       <li class="nav-item">
        <a class="nav-link collapsed bg-black text-white" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Etat échéancier</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="{{route('echeanciers.encours')}}" class="nav-link collapsed bg-black text-white">
              <i class="bi bi-circle"></i><span>En cours</span>
            </a>
          </li>
          <li>
            <a href="{{route('echeanciers.payer')}}" class="nav-link collapsed bg-black text-white">
              <i class="bi bi-circle"></i><span>Terminé</span>
            </a>
          </li>
        </ul>
       </li> <!-- End Categorie Nav -->
       <li class="nav-item">
          <a class="nav-link collapsed bg-black text-white" href="{{route('beneficiaire.index')}}">
               <i class="bi bi-person-check"></i><span>Bénéficiaire échéancier</span>
          </a>
       </li>
       <li class="nav-item">
          <a class="nav-link collapsed bg-black text-white" href="{{route('service.index')}}">
               <i class="bi bi-briefcase-fill"></i><span>Services</span>
          </a>
       </li>

    </ul>

  </aside><!-- End Sidebar-->