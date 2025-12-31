<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Promo Khusus</h3>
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
                    <th class="center" style="min-width: 180px">Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Minimum Belanja</th>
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
                    <p>Kode Produk</p>
                    <input type="text" data-role="input" class="" id="Kd_Produk" name="Kd_Produk" data-custom-buttons="btnCari" autocomplete="off" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nama Produk</p>
                    <input type="text" data-role="input" class="" id="Nama" name="Nama" readonly>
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

<!-- Dialog Data Produk -->
<div class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">

        <!-- <div class="row">
            <div class="cell-4">
                <p>Pilih Kategori</p>
                <select name="" id="Pilih-Kategori">
                    <option value="1">Produk</option>
                    <option value="2">Service / Promo</option>
                </select>
            </div>
        </div> -->
        <table class="table table-border cell-border row-hover responsive side-server" id="table-2">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Harga 1</th>
                    <th class="text-center">Harga 2</th>
                    <th class="text-center">Harga 3</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->