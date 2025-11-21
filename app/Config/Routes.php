<?php

use CodeIgniter\Router\RouteCollection;

$routes->setAutoRoute(true);

/**
 * @var RouteCollection $routes
 */

//Ini Adalah Jalur Routes Halaman Utama dari Dashboard Page Welcome ke Prelogin
$routes->get('/', 'Pages::welcomepage');
$routes->get('/prelogin', 'Pages::preloginpage');

//Kemudian Ini Adalah Jalur Routes Halaman Login dan Registernya
$routes->get('/auth/login', 'Auth::loginpage');
$routes->post('/auth/doLogin', 'Auth::doLogin');

$routes->get('registerpage', 'Auth::registerpage');
$routes->post('/auth/doRegister', 'Auth::doRegister');

// Routes Logoutnya
$routes->get('/auth/logout', 'Auth::logout');


//INI ADALAH KUMPULAN ROUTES ROLE ADMIN
//Kemudian Ini Adalah Jalur Routes dari login ke Halaman Dashboard Admin
$routes->get('/admin/dashboard', 'Admin\Dashboard::dashboard');


//Rouste Kelola Dokter milik Admin
$routes->get('/admin/dashboard/kelola-dokter', 'Admin\KelolaDokter::kelolaDokter');
$routes->get('admin/dashboard/kelola-dokter/tambah', 'Admin\KelolaDokter::tambahDokter');
$routes->post('admin/dashboard/kelola-dokter/simpan', 'Admin\KelolaDokter::simpanDokter');
$routes->get('admin/dashboard/kelola-dokter/hapus/(:num)', 'Admin\KelolaDokter::hapusDokter/$1');
$routes->get('admin/dashboard/kelola-dokter/edit/(:num)', 'Admin\KelolaDokter::editDokter/$1');
$routes->post('admin/dashboard/kelola-dokter/update/(:num)', 'Admin\KelolaDokter::updateDokter/$1');

//Rotes Kelola Pasien milik Admin
$routes->get('/admin/dashboard/kelola-pasien', 'Admin\KelolaPasien::kelolaPasien');
$routes->post('/admin/dashboard/kelola-pasien/tambah', 'Admin\KelolaPasien::tambahPasien');
$routes->post('admin/dashboard/kelola-pasien/simpan', 'Admin\KelolaPasien::simpanPasien');
$routes->get('/admin/dashboard/kelola-pasien/hapus/(:num)', 'Admin\KelolaPasien::hapusPasien/$1');
$routes->get('/admin/dashboard/kelola-pasien/edit/(:num)', 'Admin\KelolaPasien::editPasien/$1'); // Halaman Edit Pasien
$routes->post('/admin/dashboard/kelola-pasien/update/(:num)', 'Admin\KelolaPasien::updatePasien/$1');      // Proses Update Pasien


//Rouste Kelola Poli milik Admin
$routes->get('/admin/dashboard/kelola-poli', 'Admin\KelolaPoli::kelolaPoli');
$routes->post('/admin/dashboard/tambah-poli', 'Admin\KelolaPoli::tambahPoli');
$routes->get('/admin/dashboard/hapus-poli/(:num)', 'Admin\KelolaPoli::hapusPoli/$1');
$routes->post('/admin/dashboard/update-poli/(:num)', 'Admin\KelolaPoli::updatePoli/$1');
$routes->get('/admin/dashboard/edit-poli/(:num)', 'Admin\KelolaPoli::editPoli/$1');

//Rotes Kelola Obat milik Admin
$routes->get('/admin/dashboard/kelola-obat', 'Admin\KelolaObat::kelolaObat');
$routes->post('/admin/dashboard/tambah-obat', 'Admin\KelolaObat::tambahObat');
$routes->get('/admin/dashboard/hapus-obat/(:num)', 'Admin\KelolaObat::hapusObat/$1');
$routes->post('/admin/dashboard/update-obat/(:num)', 'Admin\KelolaObat::updateObat/$1');
$routes->get('/admin/dashboard/edit-obat/(:num)', 'Admin\KelolaObat::editObat/$1');




//Ini adalah Kumpulan Routes Role Dokter
//Kemudian Ini Adalah Jalur Routes dari login ke Halaman Dashboard dokter
$routes->get('/dokter/dashboard', 'Dokter\Dokter::dokter');

//Routes Manage Profile milik Dokter
$routes->get('/dokter/dashboard/manage-profile', 'Dokter\ManageProfile::profile');
$routes->post('/dokter/dashboard/update-profile', 'Dokter\ManageProfile::update');


//Routes Kelola Jadwal milik Dokter
$routes->get('/dokter/dashboard/kelola-jadwal', 'Dokter\KelolaJadwal::kelolaJadwal');
$routes->get('/dokter/dashboard/hapus-jadwal/(:num)', 'Dokter\KelolaJadwal::hapusJadwal/$1');
$routes->post('/dokter/dashboard/tambah-jadwal', 'Dokter\KelolaJadwal::tambahJadwal');
$routes->post('/dokter/dashboard/edit-jadwal', 'Dokter\KelolaJadwal::editJadwal');
$routes->post('/dokter/dashboard/check-hari', 'Dokter\KelolaJadwal::checkHari');


// Routes Pemeriksaan Pasien milik Dokter
$routes->get('/dokter/dashboard/periksa-pasien', 'Dokter\Pemeriksaan::daftarPeriksa');
$routes->get('/dokter/dashboard/periksa-pasien/periksa/(:num)', 'Dokter\Pemeriksaan::formPeriksa/$1');
$routes->post('/dokter/dashboard/periksa-pasien/periksa/simpan', 'Dokter\Pemeriksaan::simpanPemeriksaan');
$routes->get('/dokter/dashboard/periksa-pasien/edit-periksa/(:num)', 'Dokter\Pemeriksaan::editPeriksa/$1');
$routes->post('/dokter/dashboard/periksa-pasien/edit-periksa/update', 'Dokter\Pemeriksaan::updatePeriksa');
$routes->get('/dokter/dashboard/periksa-pasien/get-selected-obat/(:num)', 'Dokter\Pemeriksaan::getSelectedObat/$1');


//Routes  Pemeriksaan Pasien milik Dokter
$routes->get('/dokter/dashboard/riwayat-periksa-pasien', 'Dokter\RiwayatPeriksa::daftarRiwayat');
$routes->post('dokter/riwayat-periksa/detail', 'Dokter\RiwayatPeriksa::getDetailRiwayat');



//Ini adalah Kumpulan Routes Role Pasien
//Kemudian Ini Adalah Jalur Routes dari login ke Halaman Dashboard Pasien
$routes->get('/pasien/dashboard', 'Pasien\Pasien::pasien');
$routes->get('/pasien/dashboard/poli', 'Pasien\PengajuanPeriksa::pengajuanPeriksa');
$routes->get('/pasien/get-jadwal', 'Pasien\PengajuanPeriksa::getJadwalByPoli');
$routes->post('/pasien/daftar-poli', 'Pasien\PengajuanPeriksa::savePendaftaran');
$routes->post('/pasien/get-riwayat-detail', 'Pasien\PengajuanPeriksa::getRiwayatDetail');

//Routes Manage Profile milik Pasien
$routes->get('/pasien/dashboard/manage-profile-pasien', 'Pasien\ManageProfilePasien::profilePasien');
$routes->post('/pasien/dashboard/update-profile-pasien', 'Pasien\ManageProfilePasien::updateProfilePasien');

$routes->post('/pasien/dashboard/generate-pdf-pasien', 'Pasien\GeneratePdfPasien::generatePdf');
$routes->post('/pasien/dashboard/generate-detail-pdf', 'Pasien\GeneratePdfPasien::generateDetailPdf');
