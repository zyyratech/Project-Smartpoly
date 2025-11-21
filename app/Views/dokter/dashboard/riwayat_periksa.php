<?= $this->extend('dokter/layout') ?>
<?= $this->section('content') ?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Riwayat Pemeriksaan Pasien</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('/dokter/dashboard'); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Riwayat Pemeriksaan Pasien</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Riwayat Pemeriksaan Pasien</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr style="text-align: center;">
                                        <th>No</th>
                                        <th>No. Rekam Medis</th>
                                        <th>Nama Pasien</th>
                                        <th>Nomor Telpon</th>
                                        <th>Riwayat Pemeriksaan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($riwayat as $item): ?>
                                        <tr>
                                            <td style="text-align: center;"><?= $no++ ?></td>
                                            <td style="text-align: center;"><?= $item['no_rm'] ?></td>
                                            <td><?= $item['nama_pasien'] ?></td>
                                            <td><?= $item['no_hp'] ?></td>
                                            <td style="text-align: center;">
                                                <button class="btn btn-info btn-sm" onclick="showDetail(<?= $item['pasien_id'] ?>)">
                                                    <i class="fas fa-info-circle"></i> Detail
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->

    <!-- Modal -->
    <div class="modal  fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="detailModalLabel">Daftar Riwayat Pemeriksaan Pasien</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr style="text-align: center;">
                                <th>No</th>
                                <th>Tanggal Periksa</th>
                                <th>Nama Pasien</th>
                                <th>Nama Dokter</th>
                                <th>Keluhan</th>
                                <th>Catatan</th>
                                <th>Resep Obat</th>
                                <th>Biaya Pemeriksaan</th>
                            </tr>
                        </thead>
                        <tbody id="detailTableBody">
                            <!-- Data will be populated dynamically -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->
</div>


<?= $this->section('scripts') ?>
<script>
    function showDetail(pasienId) {
        $.ajax({
            url: '<?= base_url('dokter/riwayat-periksa/detail') ?>',
            type: 'POST',
            data: {
                pasien_id: pasienId
            },
            success: function(response) {
                if (response.success) {
                    let html = '';
                    response.data.forEach((item, index) => {
                        html += `
                        <tr>
                            <td style="text-align: center;">${index + 1}</td>
                            <td>${item.tgl_periksa}</td>
                            <td>${item.nama_pasien}</td>
                            <td>${item.nama_dokter}</td>
                            <td>${item.keluhan}</td>
                            <td>${item.catatan}</td>
                            <td>${item.resep_obat || '-'}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.biaya_periksa)}</td>
                        </tr>
                    `;
                    });
                    $('#detailTableBody').html(html);
                    $('#detailModal').modal('show');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching detail:', error);
                alert('Terjadi kesalahan saat mengambil data detail.');
            }
        });
    }
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>