<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Form Edit Pemeriksaan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard/periksa-pasien'); ?>">Pemeriksaan Pasien</a></li>
                        <li class="breadcrumb-item active">Form Edit Pemeriksaan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form action="<?= site_url('/dokter/dashboard/periksa-pasien/edit-periksa/update') ?>" method="post">
                <input type="hidden" name="id" value="<?= $periksa['id']; ?>">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title">Form Edit Pemeriksaan</h3>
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
                                        <input type="text" class="form-control" value="<?= $daftarPoli['no_antrian'] ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>No. RM:</label>
                                        <input type="text" class="form-control" value="<?= $pasien['no_rm'] ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Tanggal:</label>
                                        <input type="text" class="form-control" value="<?= $tanggal ?>" readonly>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nama:</label>
                                        <input type="text" class="form-control" value="<?= $pasien['nama'] ?>" readonly>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Keluhan:</label>
                                        <input type="text" class="form-control" value="<?= $daftarPoli['keluhan'] ?>" readonly>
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
                                <textarea class="form-control" rows="4" name="catatan" placeholder="Masukkan catatan pemeriksaan..."><?= $periksa['catatan'] ?></textarea>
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
                                        <?php foreach ($selectedObat as $obat): ?>
                                            <tr>
                                                <td>
                                                    <select class="form-control nama-obat" name="obat[]" required>
                                                        <option value="">Pilih Obat</option>
                                                        <?php foreach ($obatList as $item): ?>
                                                            <option value="<?= $item['id'] ?>"
                                                                <?= ($item['id'] == $obat['id']) ? 'selected' : '' ?>>
                                                                <?= $item['nama_obat'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="kemasan" value="<?= $obat['kemasan'] ?>" readonly>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text">Rp</span>
                                                        </div>
                                                        <input type="text" class="form-control harga-obat" name="harga" value="<?= number_format($obat['harga'], 0, ',', '.') ?>" readonly>
                                                    </div>
                                                </td>
                                                <td style="text-align: center;">
                                                    <button type="button" class="btn btn-danger btn-delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-success mt-2" id="addObat">
                                    <i class="fas fa-plus"></i> Tambah Obat
                                </button>
                            </div>
                        </div>

                        <!-- Rincian Biaya -->
                        <div class="card" id="rincian-biaya">
                            <div class="card-header bg-light">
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
                                            <input type="text" class="form-control" id="total_biaya_obat" readonly>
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
                        <a href="<?= base_url('/dokter/dashboard/periksa-pasien') ?>" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.querySelector('table tbody');
        const addButton = document.getElementById('addObat');

        // Calculate initial totals
        calculateTotalBiaya();

        function addRow() {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
           <td>
               <select class="form-control nama-obat" name="obat[]" required>
                   <option value="">Pilih Obat</option>
                   <?php foreach ($obatList as $obat): ?>
                       <option value="<?= $obat['id'] ?>"><?= $obat['nama_obat'] ?></option>
                   <?php endforeach; ?>
               </select>
           </td>
           <td>
               <input type="text" class="form-control" name="kemasan" readonly>
           </td>
           <td>
               <div class="input-group">
                   <div class="input-group-prepend">
                       <span class="input-group-text">Rp</span>
                   </div>
                   <input type="text" class="form-control harga-obat" name="harga" readonly>
               </div>
           </td>
           <td style="text-align: center;">
               <button type="button" class="btn btn-danger btn-delete">
                   <i class="fas fa-trash"></i>
               </button>
           </td>
       `;
            tableBody.appendChild(newRow);

            // Add event listener to new select element
            const newSelect = newRow.querySelector('.nama-obat');
            newSelect.addEventListener('change', function() {
                handleObatSelect(this);
            });
        }

        function handleObatSelect(select) {
            const row = select.closest('tr');
            const kemasanInput = row.querySelector('input[name="kemasan"]');
            const hargaInput = row.querySelector('input[name="harga"]');
            const obatId = select.value;

            if (!obatId) {
                kemasanInput.value = '';
                hargaInput.value = '';
                calculateTotalBiaya();
                return;
            }

            fetch(`/dokter/pemeriksaan/getPilihObat/${obatId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        kemasanInput.value = data.data.kemasan;
                        hargaInput.value = formatRupiah(data.data.harga);
                        calculateTotalBiaya();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function calculateTotalBiaya() {
            const biayaJasa = parseCurrency(document.getElementById('biaya_jasa').value);
            let totalObat = 0;

            document.querySelectorAll('.harga-obat').forEach(input => {
                totalObat += parseCurrency(input.value);
            });

            document.getElementById('total_biaya_obat').value = formatRupiah(totalObat);
            document.getElementById('total_biaya').value = formatRupiah(biayaJasa + totalObat);
        }

        function formatRupiah(angka) {
            return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function parseCurrency(value) {
            return parseInt(value.replace(/\./g, '')) || 0;
        }

        // Event Listeners
        addButton.addEventListener('click', addRow);

        tableBody.addEventListener('click', function(event) {
            if (event.target.closest('.btn-delete')) {
                const row = event.target.closest('tr');
                row.remove();
                calculateTotalBiaya();
            }
        });

        // Add event listeners to existing select elements
        document.querySelectorAll('.nama-obat').forEach(select => {
            select.addEventListener('change', function() {
                handleObatSelect(this);
            });
        });

        // Handle form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            const selectedObats = document.querySelectorAll('select[name="obat[]"]');
            if (selectedObats.length === 0) {
                e.preventDefault();
                alert('Pilih minimal satu obat!');
            }
        });
    });
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>