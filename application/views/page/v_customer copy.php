<div class="body-wrapper">
    <div class="body-header">
        <h3>Customer</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
            <?php
            $Aksi = explode(',', $Menu[0]['Kd_Aksi']);
            $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
            $Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
            $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
            ?>

            <button class="button primary btn-Tambah <?= $Add ?>"><i class="mif-plus"></i></button>
            <button class="button info outline btn-Edit <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
            <button class="button alert outline btn-Hapus <?= $Del ?>>" disabled><i class="mif-bin"></i></button>


        </div>
        <table class="table table-border cell-border row-hover row-click responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 180px">Nama Customer</th>
                    <th>No. Telephone</th>
                    <th>Tanggal Bergabung</th>
                    <th>Alamat</th>
                    <th>Tipe Customer</th>
					<th>Total Belanja (Value)</th>
					<th>Total Belanja (Format Rp.)</th>
                    <th>Nilai Plafond</th>
                </tr>
            </thead>

            <tbody id="body-table-1">
                <!-- add some item table -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Customer
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Nama Customer</p>
                    <input type="text" data-role="input" class="uppercase-input" id="Nama" name="Nama" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>No. Telephone</p>
                    <input type="text" data-role="input" class="" id="No_Telp" name="No_Telp" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Pekerjaan</p>
                    <input type="text" data-role="input" class="" id="Pekerjaan" name="Pekerjaan">
                </div>

                <div class="cell-6">
                    <p>Alamat</p>
                    <textarea name="Alamat" id="Alamat" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Jenis Kelamin</p>
                    <select name="Jk" id="Jk" data-role="select" data-validate="required">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Pria">Pria</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Tanggal Bergabung</p>
                    <input type="text" data-role="calendarpicker" name="Tgl_Bergabung" id="Tgl_Bergabung" data-max-date="<?= date('yy-m-d') ?>" required>
                </div>

                <div class="cell-6">
                    <p>Status Customer</p>
                    <select name="Status" id="Status" data-role="select" data-validate="required">
                        <option value="">Pilih Status</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Kota</p>
                    <input type="text" data-role="input" name="Kota" id="Kota">
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Tipe Customer</p>
                    <select name="Id_Tipe" id="Id_Tipe" data-role="select" data-validate="required">
                        <option value="">Pilih Tipe</option>
                        <?php foreach ($Tipe as $key) : ?>
                            <option value="<?= $key['Id'] ?>"><?= $key['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nilai Plafond</p>
                    <input class="uang" type="text" name="Nilai_Plafond" id="Nilai_Plafond">
                </div>

            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan" form="form">Save</button>
    </div>
</div>
<!-- Akhir Modal -->
