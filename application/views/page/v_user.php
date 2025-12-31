<div class="body-wrapper">
    <div class="body-header">
        <h3>Manajemen User</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
            <button class="button primary btn-Tambah-1"><i class="mif-plus"></i></button>
            <button class="button info outline btn-Edit-1" disabled><i class="mif-pencil"></i></button>
            <button class="button alert outline btn-Hapus-1" disabled><i class="mif-bin"></i></button>
        </div>
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 180px; width: 180px;">Username</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Level</th>
                    <th>Aksi</th>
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
        Data User
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_User" name="Id_User">

                <div class="cell-6">
                    <p>Username</p>
                    <input type="text" data-role="input" class="" id="Username" name="Username" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>


                <div class="cell-6">
                    <p>Nama</p>
                    <input type="text" data-role="input" class="" id="Nama" name="Nama">
                </div>

                <div class="cell-6">
                    <p>Password</p>
                    <input type="password" data-role="input" class="" id="Password" name="Password" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Email</p>
                    <input type="text" data-role="input" name="Email" id="Email" required>
                </div>

                <div class="cell-6">
                    <p>Ulang Password</p>
                    <input type="password" data-role="input" class="" id="Re-Password" name="Re-Password" data-validate="required">
                    <span class="invalid_feedback" id="invalid">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>User Level</p>
                    <select name="Kd_Level" id="Kd_Level" data-role="select" data-validate="required">
                        <option value="">Pilih Level</option>
                        <?php foreach ($Level as $key) : ?>
                            <option value="<?= $key['Kd_Level'] ?>"><?= $key['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Status</p>
                    <select name="Status" id="Status" data-role="select" data-validate="required">
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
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