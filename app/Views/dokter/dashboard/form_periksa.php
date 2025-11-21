<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Form Pemeriksaan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard/periksa-pasien'); ?>">Pemeriksaan Pasien</a></li>
                        <li class="breadcrumb-item active">Form Pemeriksaan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Form Pemeriksaan -->
            <form action="<?= site_url('/dokter/dashboard/periksa-pasien/periksa/simpan') ?>" method="post">
                <input type="hidden" name="id_daftar_poli" value="<?= $daftarPoli['id']; ?>">

                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Form Pemeriksaan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Informasi Pasien -->
                        <div class="card">
                            <div class="card-header bg-light">
                                <h3 class="card-title">Informasi Pasien</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>No. Antrian:</label>
                                        <input type="text" class="form-control" value="<?= $no_antrian ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>No. RM:</label>
                                        <input type="text" class="form-control" value="<?= $no_rm ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Tanggal:</label>
                                        <input type="text" class="form-control" value="<?= $tanggal ?>" readonly>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nama:</label>
                                        <input type="text" class="form-control" value="<?= $nama ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Keluhan:</label>
                                        <input type="text" class="form-control" value="<?= $keluhan ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan Pemeriksaan -->
                        <div class="card">
                            <div class="card-header bg-info">
                                <h3 class="card-title">Catatan Pemeriksaan</h3>
                            </div>
                            <div class="card-body">
                                <textarea class="form-control" rows="4" name="catatan" placeholder="Masukkan catatan pemeriksaan..."></textarea>
                            </div>
                        </div>

                        <!-- Resep Obat -->
                        <div class="card">
                            <div class="card-header bg-secondary">
                                <h3 class="card-title">Resep Obat</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead class="thead-light">
                                        <tr style="text-align: center;">
                                            <th>Nama Obat</th>
                                            <th>Kemasan</th>
                                            <th>Harga</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Template row -->
                                        <tr>
                                            <td>
                                                <select class="form-control" id="nama_obat" name="obat[]" required>
                                                    <option value="">Pilih Obat</option>
                                                    <?php foreach ($obatList as $obat): ?>
                                                        <option value="<?= $obat['id'] ?>"><?= $obat['nama_obat'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </td>
                                            <td>
                                                <input type="text" class="form-control" id="kemasan" name="kemasan" readonly>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp</span>
                                                    </div>
                                                    <input type="text" class="form-control" id="harga" name="harga" readonly>
                                                </div>
                                            </td>
                                            <td style="text-align: center;"><button type="button" class="btn btn-danger btn-delete"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-success mt-2"><i class="fas fa-plus"></i> Tambah Obat</button>
                            </div>
                        </div>

                        <!-- Rincian Biaya -->
                        <div class="card" id="rincian-biaya" style="display: none;">
                            <div class=" card-header bg-light">
                                <h3 class="card-title">Rincian Biaya</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Biaya Jasa:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" id="biaya_jasa" value="150.000" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Total Biaya Obat:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" id="total_biaya_obat" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Total Biaya:</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" class="form-control" id="total_biaya" name="biaya_periksa" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="<?= base_url('/dokter/dashboard/periksa-pasien') ?>" type="button" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Pemeriksaan</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- /.content -->

    <!-- /.content -->

</div>

<!-- Script -->
<?= $this->section('scripts') ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.querySelector('table tbody'); // Body tabel
        const addButton = document.querySelector('.btn-success'); // Tombol tambah obat
        const biayaJasaInput = document.getElementById('biaya_jasa'); // Input biaya jasa
        const totalBiayaObatInput = document.getElementById('total_biaya_obat'); // Input total biaya obat
        const totalBiayaInput = document.getElementById('total_biaya'); // Input total biaya keseluruhan

        // Fungsi untuk menghitung total biaya obat
        function calculateTotalBiayaObat() {
            let total = 0;

            tableBody.querySelectorAll('tr').forEach(row => {
                const hargaInput = row.querySelector('input[name="harga"]');
                const harga = parseInt(hargaInput.value.replace(/\./g, '')) || 0;
                total += harga;
            });

            totalBiayaObatInput.value = formatRibuan(total);
            calculateTotalBiaya(); // Update total biaya keseluruhan
        }

        // Fungsi untuk menghitung total biaya keseluruhan
        function calculateTotalBiaya() {
            const biayaJasa = parseInt(biayaJasaInput.value.replace(/\./g, '')) || 0;
            const totalBiayaObat = parseInt(totalBiayaObatInput.value.replace(/\./g, '')) || 0;

            const total = biayaJasa + totalBiayaObat;
            totalBiayaInput.value = formatRibuan(total);
        }

        // Fungsi untuk menambahkan baris baru
        function addRow() {
            const newRow = document.createElement('tr');

            newRow.innerHTML = `
            <td>
                <select class="form-control" id="nama_obat" name="obat[]" required>
                                                    <option value="">Pilih Obat</option>
                                                    <?php foreach ($obatList as $obat): ?>
                                                        <option value="<?= $obat['id'] ?>"><?= $obat['nama_obat'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
            </td>
            <td>
                <input type="text" class="form-control" id="kemasan" name="kemasan" readonly>
            </td>
            <td>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                    </div>
                    <input type="text" class="form-control" id="harga" name="harga" readonly>
                </div>
            </td>
            <td style="text-align: center;">
                <button type="button" class="btn btn-danger btn-delete"><i class="fas fa-trash"></i></button>
            </td>
        `;

            tableBody.appendChild(newRow);
        }

        // Fungsi untuk menghapus baris
        function deleteRow(button) {
            const rows = tableBody.querySelectorAll('tr');
            const row = button.closest('tr');

            if (rows.length > 1) {
                row.remove();
            } else {
                row.querySelector('select#nama_obat').value = '';
                row.querySelector('input[name="kemasan"]').value = '';
                row.querySelector('input[name="harga"]').value = '';
            }

            calculateTotalBiayaObat(); // Update total biaya obat
            checkAndHideRincianBiaya(); // Periksa dan sembunyikan rincian biaya jika tidak ada obat
        }

        // Event listener untuk tombol tambah obat
        addButton.addEventListener('click', function() {
            addRow();
        });

        // Event listener untuk tombol hapus (gunakan event delegation)
        tableBody.addEventListener('click', function(event) {
            if (event.target && event.target.closest('.btn-delete')) {
                deleteRow(event.target.closest('.btn-delete'));
            }
        });

        // Event listener untuk perubahan pilihan obat
        tableBody.addEventListener('change', function(event) {
            if (event.target && event.target.matches('select#nama_obat')) {
                const obatId = event.target.value;
                const row = event.target.closest('tr');
                const kemasanInput = row.querySelector('input[name="kemasan"]');
                const hargaInput = row.querySelector('input[name="harga"]');

                if (!obatId) {
                    kemasanInput.value = '';
                    hargaInput.value = '';
                    calculateTotalBiayaObat();
                    checkAndHideRincianBiaya(); // Sembunyikan rincian biaya jika tidak ada obat
                    return;
                }

                // AJAX Request
                fetch(`<?= base_url('dokter/pemeriksaan/getPilihObat') ?>/${obatId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            kemasanInput.value = data.data.kemasan;
                            hargaInput.value = formatRibuan(data.data.harga);
                            calculateTotalBiayaObat(); // Update total biaya obat
                            checkAndShowRincianBiaya(); // Tampilkan rincian biaya setelah memilih obat
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });

        // Fungsi untuk format angka ke format ribuan
        function formatRibuan(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Fungsi untuk memeriksa dan menampilkan rincian biaya
        function checkAndShowRincianBiaya() {
            const rows = tableBody.querySelectorAll('tr');
            const hasObat = Array.from(rows).some(row => row.querySelector('select#nama_obat').value !== "");
            if (hasObat) {
                document.getElementById('rincian-biaya').style.display = 'block'; // Tampilkan rincian biaya
            }
        }

        // Fungsi untuk memeriksa dan menyembunyikan rincian biaya
        function checkAndHideRincianBiaya() {
            const rows = tableBody.querySelectorAll('tr');
            const hasObat = Array.from(rows).some(row => row.querySelector('select#nama_obat').value !== "");
            if (!hasObat) {
                document.getElementById('rincian-biaya').style.display = 'none'; // Sembunyikan rincian biaya jika tidak ada obat
            }
        }
    });
</script>


<?= $this->endSection() ?>

<?= $this->endSection() ?>