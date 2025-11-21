<?= $this->extend('pasien/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Pengajuan Periksa</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/pasien/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Poli</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Form Pendaftaran -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-edit"></i> Form Pendaftaran</h5>
                        </div>
                        <div class="card-body">
                            <!-- Update bagian form di view -->
                            <form action="<?= base_url('pasien/daftar-poli') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label for="nomorRekamMedis">Nomor Rekam Medis</label>
                                    <input type="text" id="nomorRekamMedis" class="form-control" value="<?= $no_rm ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="pilihPoli">Pilih Poli</label>
                                    <select id="pilihPoli" name="poli" class="form-control" required>
                                        <option value="">Pilih Poli</option>
                                        <?php foreach ($poliList as $poli): ?>
                                            <option value="<?= $poli['id'] ?>"><?= $poli['nama_poli'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pilihJadwal">Pilih Jadwal</label>
                                    <select id="pilihJadwal" name="jadwal" class="form-control" required>
                                        <option value="">Pilih Jadwal</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="keluhan">Keluhan</label>
                                    <textarea id="keluhan" name="keluhan" class="form-control" rows="3"
                                        placeholder="Deskripsikan keluhan Anda..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Pendaftaran Poli -->
                <div class="col-12 col-md-6 mb-3">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="fas fa-history"></i> Riwayat Pendaftaran Poli</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="thead-light" style="text-align: center;">
                                        <tr>
                                            <th>No.</th>
                                            <th>Poli</th>
                                            <th>Dokter</th>
                                            <th>Hari</th>
                                            <th>Jam</th>
                                            <th>Antrian</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($riwayatPendaftaran as $riwayat):
                                        ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td><?= $riwayat['nama_poli'] ?></td>
                                                <td><?= $riwayat['nama_dokter'] ?></td>
                                                <td><?= $riwayat['hari'] ?></td>
                                                <td style="text-align: center;">
                                                    <?= date('H:i', strtotime($riwayat['jam_mulai'])) ?> - <?= date('H:i', strtotime($riwayat['jam_selesai'])) ?>
                                                </td>
                                                <td style="text-align: center;">
                                                    <span class="badge badge-info"><?= $riwayat['no_antrian'] ?></span>
                                                </td>
                                                <td style="text-align: center;">
                                                    <?php if ($riwayat['status'] == 'Selesai'): ?>
                                                        <span class="badge badge-success">Selesai</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Menunggu</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="text-align: center;">
                                                    <?php if ($riwayat['status'] == 'Selesai'): ?>
                                                        <button class="btn btn-success btn-sm btn-riwayat" data-id="<?= $riwayat['id'] ?>">
                                                            Riwayat
                                                        </button>
                                                    <?php else: ?>
                                                        <!-- Update the button to include data attributes -->
                                                        <button class="btn btn-info btn-sm"
                                                            data-toggle="modal"
                                                            data-target="#detailModal"
                                                            data-id="<?= $riwayat['id'] ?>"
                                                            data-nama="<?= $riwayat['nama_pasien'] ?>"
                                                            data-no_rm="<?= $no_rm ?>"
                                                            data-no_antrian="<?= $riwayat['no_antrian'] ?>"
                                                            data-keluhan="<?= $riwayat['keluhan'] ?>"
                                                            data-nama_poli="<?= $riwayat['nama_poli'] ?>"
                                                            data-nama_dokter="<?= $riwayat['nama_dokter'] ?>"
                                                            data-jadwal="<?= $riwayat['hari'] ?>, <?= date('H:i', strtotime($riwayat['jam_mulai'])) ?> - <?= date('H:i', strtotime($riwayat['jam_selesai'])) ?>"
                                                            data-status="<?= $riwayat['status'] ?>"
                                                            data-created_at="<?= date('d/m/Y | H:i', strtotime($riwayat['created_at'])) ?>">
                                                            Detail
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Modal Popup -->
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">Detail Pemeriksaan Pasien</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <?php if (isset($riwayat) && !empty($riwayat)): ?>
                            <tr>
                                <th>Nama Pasien</th>
                                <td><?= $riwayat['nama_pasien'] ?></td>
                            </tr>
                            <tr>
                                <th>No. Rekam Medis</th>
                                <td><?= $no_rm ?></td>
                            </tr>
                            <tr>
                                <th>No. Antrian</th>
                                <td><?= $riwayat['no_antrian'] ?></td>
                            </tr>
                            <tr>
                                <th>Keluhan</th>
                                <td><?= $riwayat['keluhan'] ?></td>
                            </tr>
                            <tr>
                                <th>Poli</th>
                                <td><?= $riwayat['nama_poli'] ?></td>
                            </tr>
                            <tr>
                                <th>Dokter</th>
                                <td><?= $riwayat['nama_dokter'] ?></td>
                            </tr>
                            <tr>
                                <th>Jadwal</th>
                                <td><?= $riwayat['hari'] ?>, <?= $riwayat['jam_mulai'] ?> - <?= $riwayat['jam_selesai'] ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge badge-warning"><?= $riwayat['status'] ?></span></td>
                            </tr>
                            <tr>
                                <th>Waktu Pendaftaran</th>
                                <td><?= date('d/m/Y | H:i', strtotime($riwayat['created_at'])) ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <th colspan="2">Belum ada data riwayat pendaftaran</th>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->



    <div class="modal fade" id="riwayatModal" tabindex="-1" role="dialog" aria-labelledby="riwayatModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="riwayatModalLabel">Detail Riwayat Periksa</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Informasi Pasien</h6>
                            <table class="table table-bordered">
                                <tr class="thead-light">
                                    <th>Nama Pasien</th>
                                    <td class="nama-pasien"></td>
                                </tr>
                                <tr class="thead-light">
                                    <th>No. RM</th>
                                    <td class="no-rm"></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Informasi Pemeriksaan</h6>
                            <table class="table table-bordered">
                                <tr class="thead-light">
                                    <th>Tanggal Periksa</th>
                                    <td class="tgl-periksa"></td>
                                </tr>
                                <tr class="thead-light">
                                    <th>Keluhan</th>
                                    <td class="keluhan"></td>
                                </tr>
                                <tr class="thead-light">
                                    <th>Catatan</th>
                                    <td class="catatan"></td>
                                </tr>
                                <tr class="thead-light">
                                    <th>Biaya Pemeriksaan</th>
                                    <td class="biaya-periksa">Rp 150.000</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <h6>Obat yang Diberikan</h6>
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr style="text-align: center;">
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>Kemasan</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody class="obat-list">
                            <!-- Dynamic content -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-center">Total Biaya Obat</th>
                                <th class="total-obat"></th>
                            </tr>
                        </tfoot>
                    </table>

                    <h6>Total Biaya Keseluruhan</h6>
                    <table class="table table-bordered">
                        <tr class="thead-light">
                            <th>Biaya Pemeriksaan</th>
                            <td class="biaya-periksa"> Rp 150.000</td>
                        </tr>
                        <tr class="thead-light">
                            <th>Total Biaya Obat</th>
                            <td class="total-obat">: </td>
                        </tr>
                        <tr class="thead-light">
                            <th>Total Keseluruhan</th>
                            <td>: <strong class="total-keseluruhan"></strong></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" onclick="printRiwayat()">Cetak</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>

                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // Event handler untuk perubahan pilihan poli
        $('#pilihPoli').on('change', function() {
            var id_poli = $(this).val();
            $('#pilihJadwal').empty();
            $('#pilihJadwal').append('<option value="">Pilih Jadwal</option>');

            if (id_poli) {
                $.get('/pasien/get-jadwal', {
                    id_poli: id_poli
                }, function(data) {
                    data.forEach(function(jadwal) {
                        var jadwalText = jadwal.hari + ' | ' +
                            jadwal.jam_mulai + ' - ' +
                            jadwal.jam_selesai + ' | ' +
                            jadwal.nama_dokter;
                        $('#pilihJadwal').append(
                            $('<option></option>')
                            .val(jadwal.id)
                            .text(jadwalText)
                        );
                    });
                });
            }
        });
    });

    $(document).ready(function() {
        $('#detailModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var modal = $(this);

            modal.find('td:eq(0)').text(button.data('nama'));
            modal.find('td:eq(1)').text(button.data('no_rm'));
            modal.find('td:eq(2)').text(button.data('no_antrian'));
            modal.find('td:eq(3)').text(button.data('keluhan'));
            modal.find('td:eq(4)').text(button.data('nama_poli'));
            modal.find('td:eq(5)').text(button.data('nama_dokter'));
            modal.find('td:eq(6)').text(button.data('jadwal'));
            modal.find('td:eq(7) span').text(button.data('status'));
            modal.find('td:eq(8)').text(button.data('created_at'));
        });
    });


    $(document).ready(function() {
        $('.btn-riwayat').on('click', function() {
            var id = $(this).data('id');

            // Simpan ID ke dalam modal saat dibuka
            $('#riwayatModal').data('daftar-poli-id', id); // Tambahkan baris ini


            $.ajax({
                url: '<?= base_url('pasien/get-riwayat-detail') ?>',
                type: 'POST',
                data: {
                    id: id,
                    _token: $('meta[name="csrf_cookie_name"]').attr('content')
                },
                success: function(response) {
                    // Update modal content with actual data
                    $('#riwayatModal .nama-pasien').text(response.nama_pasien);
                    $('#riwayatModal .no-rm').text(response.no_rm);
                    $('#riwayatModal .tgl-periksa').text(response.tgl_periksa);
                    $('#riwayatModal .keluhan').text(response.keluhan);
                    $('#riwayatModal .catatan').text(response.catatan);
                    $('#riwayatModal .biaya-periksa').text('Rp ' + response.biaya_periksa.toLocaleString());

                    // Update obat table
                    var obatHtml = '';
                    var no = 1;
                    response.obat_list.forEach(function(obat) {
                        obatHtml += `<tr>
                        <td style="text-align: center;">${no++}</td>
                        <td>${obat.nama_obat}</td>
                        <td>${obat.kemasan}</td>
                        <td>Rp ${obat.harga.toLocaleString()}</td>
                    </tr>`;
                    });
                    $('#riwayatModal .obat-list').html(obatHtml);

                    // Update totals
                    $('#riwayatModal .total-obat').text('Rp ' + response.total_obat.toLocaleString());
                    $('#riwayatModal .total-keseluruhan').text('Rp ' + response.total_keseluruhan.toLocaleString());
                    $('#riwayatModal').modal('show');
                }
            });
        });
    });

    function printRiwayat() {
        // Ambil ID yang tersimpan di modal
        var id = $('#riwayatModal').data('daftar-poli-id');

        // Buat form temporary untuk melakukan POST
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('pasien/dashboard/generate-pdf-pasien') ?>';

        // Tambahkan input untuk ID
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        form.appendChild(input);

        // Tambahkan form ke body dan submit
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>