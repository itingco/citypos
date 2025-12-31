<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Supplier</h3>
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
                    <th>Nama Supplier</th>
                    <th>Keterangan</th>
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
    <i class="close icon"></i>
    <div class="header">
        Data Customer
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Supplier" name="Id_Supplier">

                <div class="cell">
                    <p>Nama Supplier</p>
                    <input type="text" data-role="input" class="" id="Nama" name="Nama" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

            </div>
            <div class="row">
                <div class="cell">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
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