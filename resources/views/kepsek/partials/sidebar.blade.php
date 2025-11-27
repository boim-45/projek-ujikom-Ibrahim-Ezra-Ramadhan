<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/kepsek/dashboard">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-crown"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Kepala Sekolah</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="/kepsek/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Monitoring & Laporan</div>

    <!-- Nav Item - Monitoring -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMonitoring"
            aria-expanded="true" aria-controls="collapseMonitoring">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Monitoring</span>
        </a>
        <div id="collapseMonitoring" class="collapse" aria-labelledby="headingMonitoring" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="/pelanggaran_siswa">Pelanggaran Siswa</a>
                <a class="collapse-item" href="/prestasi_siswa">Prestasi Siswa</a>
                <a class="collapse-item" href="/sanksi_siswa">Sanksi Siswa</a>
                <a class="collapse-item" href="/konseling_siswa">Konseling Siswa</a>
                <a class="collapse-item" href="/pelaksanaan_sanksi">Pelaksanaan Sanksi</a>
            </div>
        </div>
    </li>



    <!-- Nav Item - Data -->
    <li class="nav-item">
        <a class="nav-link" href="/kepsek/data">
            <i class="fas fa-fw fa-database"></i>
            <span>Seluruh Data</span>
        </a>
    </li>



    <!-- Nav Item - Analytics -->
    <li class="nav-item">
        <a class="nav-link" href="/kepsek/analytics">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Analytics</span>
        </a>
    </li>

    <!-- Nav Item - Laporan -->
    <li class="nav-item">
        <a class="nav-link" href="/kepsek/laporan-excel">
            <i class="fas fa-fw fa-file-excel"></i>
            <span>Generate Laporan</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -->