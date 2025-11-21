<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        <img src="<?php echo base_url() ?>/templates/img/Udinus.png" alt="Udinus Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">SMARTPOLY</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?php echo base_url() ?>/templates/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Admin</a>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item <?= (uri_string() == 'admin/dashboard' || uri_string() == '') ? 'menu-open' : '' ?>">
                    <a href="<?= site_url('admin/dashboard') ?>" class="nav-link <?= (uri_string() == 'admin/dashboard' || uri_string() == '') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">Kelola</li>
                <li class="nav-item <?= (uri_string() == 'admin/dashboard/kelola-dokter') ? 'menu-open' : '' ?>">
                    <a href="<?= site_url('admin/dashboard/kelola-dokter') ?>" class="nav-link <?= (uri_string() == 'admin/dashboard/kelola-dokter') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>Kelola Dokter</p>
                    </a>
                </li>
                <li class="nav-item <?= (uri_string() == '/admin/dashboard/kelola-pasien') ? 'menu-open' : '' ?>">
                    <a href="<?= site_url('admin/dashboard/kelola-pasien') ?>" class="nav-link <?= (uri_string() == 'admin/dashboard/kelola-pasien') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-injured"></i>
                        <p>
                            Kelola Pasien
                        </p>
                    </a>
                </li>

                <li class="nav-item has-treeview <?= (uri_string() == 'admin/dashboard/kelola-poli' || uri_string() == 'admin/dashboard/kelola-obat') ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-stethoscope"></i>
                        <p>
                            Klinik
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= site_url('admin/dashboard/kelola-poli') ?>" class="nav-link <?= (uri_string() == 'admin/dashboard/kelola-poli') ? 'active' : '' ?>">
                                <i class="nav-icon fas fa-clinic-medical"></i>
                                <p>Poli</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('admin/dashboard/kelola-obat') ?>" class="nav-link <?= (uri_string() == 'admin/dashboard/kelola-obat') ? 'active' : '' ?>">
                                <i class="far fas fa-pills nav-icon"></i>
                                <p>Obat</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>