<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelanggaran"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Data Master</span>
                </a>
                <div id="collapsePelanggaran" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="guru">Guru</a>
                        <a class="collapse-item" href="siswa">Siswa</a>
                        <a class="collapse-item" href="orangtua">Orang Tua</a>
                        <a class="collapse-item" href="kelas">Kelas</a>
                        <a class="collapse-item" href="tahun_ajaran">Tahun Ajaran</a>
                        <a class="collapse-item" href="jenis_pelanggaran">Jenis Pelanggaran</a>
                        <a class="collapse-item" href="jenis_prestasi">Jenis Prestasi</a>

                    </div>
                </div>
            </li>

<li class="nav-item active">
                <a class="nav-link" href="user">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Manajemen User</span></a>
            </li>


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

            <li class="nav-item active">
                <a class="nav-link" href="/laporan">
                    <i class="fas fa-fw fa-file-excel"></i>
                    <span>Generate Laporan</span></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="backup">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Backup & Restore</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->