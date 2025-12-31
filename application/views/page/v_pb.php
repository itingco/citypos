<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Promo Bonus</h3>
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
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 180px">Keterangan</th>
                    <th>Kategori</th>
                    <th>Min Belanja</th>
                    <th>Diskon (%)</th>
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
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Promo Khusus
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea data-role="textarea" name="Keterangan" id="Keterangan" rows="3"></textarea>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Kode Kategori</p>
                    <input type="text" data-role="input" class="" id="Kd_Kategori" name="Kd_Kategori" data-custom-buttons="btnCari" autocomplete="off">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Minimum Total Belanja</p>
                    <input type="text" class="uang" id="Min_Belanja" name="Min_Belanja" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Diskon (%)</p>
                    <input type="text" class="" id="Diskon" name="Diskon" data-validate="required">
                    <span class="notify-message">
                        Use "." for comma.
                    </span>
                </div>

                <div class="cell-6">
                    <p>Status</p>
                    <select name="Status" id="Status" data-role="select">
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

<!-- Dialog Data Kategori -->
<div class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Kategori</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive side-server" id="table-2">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Kategori</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-2">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->