<div class="body-wrapper">
    <div class="body-header">
        <h3>Akses Menu User</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
            <button type="submit" class="button primary simpan" form="form"><i class="mif-download"></i> Simpan</button>
            <a href="<?= base_url('user') ?>" class="button outline info btn-kembali"><i class="mif-undo"></i> Kembali</a>
        </div>
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th style="min-width: 300px;">Nama</th>
                    <th>Akses</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-1">
                <form method="POST" id="form">
                    <?= $Tampil; ?>
                </form>
            </tbody>
        </table>
    </div>
</div>