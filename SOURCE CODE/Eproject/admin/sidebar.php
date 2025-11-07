    <?php 
include('./connection.php');

?>
  <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.php" class="logo">
              <img
                src="assets/img/kaiadmin/logo_light.svg"
                alt="navbar brand"
                class="navbar-brand"
                height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active">
                <a
                  
                  href="./index.php"
                  class="collapsed"
                  aria-expanded="false"
                >

                  <p>Dashboard</p>
                
                </a>
                
              </li>
              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Managements</h4>
              </li>
              <li class="nav-item">
                <a href="./hospitals_add.php">
                  
              Hospital Management   
                 
                </a>
                
              <li class="nav-item">
                <a href="./doctor_add.php">
                  
                  <p>Doctor Management</p>
                 
                </a>
               
              </li>
              <li class="nav-item">
                <a  href="./patient_add.php">
                  
                  <p>Patients</p>
                  
                </a>
                
              </li>
              <li class="nav-item">
                <a  href="./frontend/form.php">
                  
                  <p>Appointment</p>
                 
                </a>    
               
              </li>
              <li class="nav-item">
                <a  href="./patient_add.phpX">
                 
                  <p>User Managment</p>
                 
                </a>
               
              </li>
              
            </ul>
          </div>
        </div>
      </div>