<div class="body-wrapper">
    <div class="body-header">
        <h3>Kategori Produk</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
            <?php
            $Aksi   = explode(',', $Menu[0]['Kd_Aksi']);
            $Add    = (in_array(1, $Aksi)) ? '' : 'd-none';
            $Edit   = (in_array(2, $Aksi)) ? '' : 'd-none';
            $Del    = (in_array(3, $Aksi)) ? '' : 'd-none';
            ?>

            <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
            <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
            <button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
        </div>
        <table class="table table-border cell-border row-hover row-click responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 180px">Kode Kategori</th>
                    <th>Keterangan Kategori</th>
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
        Kategori Produk
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">
                <div class="cell-6">
                    <p>Kode Kategori</p>
                    <input type="text" id="Kd_Kategori" name="Kd_Kategori" data-role="input" data-validate="required">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>
            <div class="row">
                <div class="cell">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea" data-validate="required"></textarea>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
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