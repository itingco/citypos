<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Karyawan</h3>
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
            <button class="button alert outline btn-Hapus <?= $Del ?>" disabled><i class="mif-bin"></i></button>

        </div>
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th>Nama Karyawan</th>
                    <th>Alamat</th>
                    <th>No Hp</th>
                    <th>Jenis Kelamin</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody id="body-table-1">
                <!-- add some item table -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="ui modal" id="modal-1">
    <i class="closed close mif-cross"></i>
    <div class="header">
        Data Karyawan
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator">
            <div class="row">
                <input type="hidden" id="Id_Karyawan" name="Id_Karyawan">

                <div class="cell-6">
                    <p>Nama Karyawan</p>
                    <input type="text" data-role="input" class="" id="Nama_Karyawan" name="Nama_Karyawan" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Alamat</p>
                    <textarea name="Alamat" id="Alamat" rows="3" data-role="textarea"></textarea>
                </div>

            </div>
            <div class="row">
                <div class="cell-6">
                    <p>No Hp 1</p>
                    <input type="text" data-role="input" class="" id="No_Hp_1" name="No_Hp_1" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>No Hp 2</p>
                    <input type="text" data-role="input" class="" id="No_Hp_2" name="No_Hp_2">
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <p>Jenis Kelamin</p>
                    <select name="Jk" id="Jk" data-role="select" data-validate="required">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-Laki">Laki - Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="cell-6">
                    <p>Status Karyawan</p>
                    <select name="Status" id="Status" data-role="select" data-validate="required">
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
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