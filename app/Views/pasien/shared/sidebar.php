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
                <?php if (session()->get('role') == 'pasien'): ?>
                    <?php if (session()->get('pasien_nama')): ?>
                        <a class="d-block"><?= esc(session()->get('pasien_nama')); ?></a> <!-- Menampilkan nama dokter -->
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>



        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item <?= (uri_string() == 'pasien/dashboard' || uri_string() == '') ? 'menu-open' : '' ?>">
                    <a href="<?= site_url('pasien/dashboard') ?>" class="nav-link <?= (uri_string() == 'pasien/dashboard' || uri_string() == '') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">Pelayanan</li>
                <li class="nav-item <?= (uri_string() == 'pasien/dashboard/poli' || uri_string() == '') ? 'menu-open' : '' ?>">
                    <a href="<?= site_url('pasien/dashboard/poli') ?>" class="nav-link <?= (uri_string() == 'pasien/dashboard/poli' || uri_string() == '') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-hospital"></i>
                        <p>Poli</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>