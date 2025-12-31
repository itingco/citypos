<div class="body-wrapper">
    <div class="body-header">
        <h3>Sales Order (SO)</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <?php
        $Aksi = isset($Menu[0]['Kd_Aksi']) ? explode(',', $Menu[0]['Kd_Aksi']) : array();
        $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
        $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
        ?>

        <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
        <button class="button alert outline btn-Batal-1 <?= $Del ?>" disabled><i class="mif-cancel"></i></button>
        <button class="button outline primary btn-Print"><i class="mif-printer"></i></button>


        <div class="form disabled mt-4">
            <form class="" action="" id="form" method="POST" data-role="validator">
                <div class="row">
                    <div class="cell-lg-9 cell-md-12">
                        <div class="row">
                            <div class="cell-md-6 cell-sm-12">
                                <p>No Order</p>
                                <input type="text" data-role="input" class="" id="No_Order" name="No_Order" data-validate="required" data-clear-button="false">
                                <span class="invalid_feedback" id="invalid-kode">
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                            <div class="cell-md-6 cell-sm-12">
                                <p>Customer</p>
                                <select name="Id_Customer" id="Id_Customer" data-role="select" data-validate="required">
                                    <option value="">Pilih Customer</option>
                                    <?php foreach ($Customer as $key) : ?>
                                        <option value="<?= $key['Id'] ?>"><?= $key['Nama'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="cell-md-6 cell-sm-12">
                                <p>Tanggal Order</p>
                                <input type="text" value="" dataTanggal="<?= date('Y-m-d') ?>" id="Tgl_Order" name="Tgl_Order" readonly>
                                <!-- <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" id="Tgl_Transaksi" name="Tgl_Transaksi"> -->
                                <span class="invalid_feedback">
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                            <!-- <div class="cell-md-6 cell-sm-12">
                                <p>Karyawan</p>
                                <select name="Id_Karyawan" id="Id_Karyawan" data-role="select" data-validate="required">
                                    <option value="">Pilih Karyawan</option>
                                    <?php foreach ($Karyawan as $vals) : ?>
                                        <option value="<?= $vals['Id_Karyawan'] ?>"><?= $vals['Nama_Karyawan'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div> -->
                        </div>

                        <div class="row">
                            <div class="cell-lg-6 cell-md-12">
                                <p>Barcode</p>
                                <input type="text" data-role="input" class="" id="Barcode" name="Barcode" data-custom-buttons="btnCari" autocomplete="off">

                                <span class="invalid_feedback" id='msg_feed'>
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="cell-lg-3 cell-md-12">
                        <div class="img">
                            <img src="" alt="" id="view-img">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <table class="table table-border cell-border row-hover responsive" id="table-form">
                        <thead>
                            <tr>
                                <th class="center" style="max-width: 90px;">Kode Produk</th>
                                <th>Nama Produk</th>
                                <th style="width: 85px;">Qty</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="body-table-form">
                            <!-- add some item table -->
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="">
                <button type="button" class="ui button outline info btn-cancel">Cancel</button>
                <button type="submit" class="ui button outline primary btn-save">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Dialog Data Produk -->
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk / Paket</div>
    <div class="dialog-content h-100">

        <div class="row">
            <div class="cell-4">
                <p>Pilih Kategori</p>
                <select name="" id="Pilih-Kategori">
                    <option value="1">Produk</option>
                </select>
            </div>
        </div>
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center">Harga</th>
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


<!-- Dialog Data Produk -->
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center">Harga</th>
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

<!-- Modal Print -->
<div class="ui modal large extra" id="modal-print">
    <i class="closed mif-cross"></i>
    <div class="header">
        Cetak
    </div>
    <div class="content">
        <form action="" id="form-cetak" target=”_blank” method="POST" data-role="validator">
            <div class="row">
                <div class="cell-6">
                    <p>No Transaksi</p>
                    <input type="text" class="No_Trans" id="No_Trans" name="No_Transaksi" autocomplete="off">
                    <div class="list-search d-none">

                    </div>
                </div>
                <div class="cell-6">
                    <p>Cara Bayar</p>
                    <select name="Kd_Pembayaran" id="Kd_Pembayaran" data-role="select" data-validate="required">
                        <option value="">Pilih Pembayaran</option>
                        <?php foreach ($Pembayaran as $val) : ?>
                            <option value="<?= $val['Kd_Pembayaran'] ?>"><?= $val['Nama_Pembayaran'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="cell-6">
                    <p>Total</p>
                    <input type="text" class="Tot" id="Tot" data-clear-button="false" readonly>
                </div>
                <div class="cell-6 Tanda animated">
                    <p>Bank</p>
                    <select name="Kode_Bank" id="Kode_Bank" data-role="select">
                        <option value="">Pilih Bank</option>
                        <?php foreach ($Bank as $value) : ?>
                            <option value="<?= $value['Kode_Bank'] ?>"><?= $value['Kode_Bank'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row Jth Tanda animated">
                <div class="cell-6">
                    <p>* Tanggal Jatuh Tempo</p>
                    <input type="text" class="JthTemp" id="JthTemp" name="JthTempo" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="false">
                </div>
                <div class="cell-6">
                    <p>No. Referensi</p>
                    <input type="text" data-role="input" id="input-6" class="Ref" name="No_Ref" data-clear-button="false">
                </div>
            </div>

            <div class="row">
                <div class="cell-6">
                    <p>* Nominal Bayar</p>
                    <input type="text" class="uang Bayar" name="Bayar" data-clear-button="false">
                </div>
                <div class="cell-6">
                    <p>Kembalian</p>
                    <input type="text" class="Kembalian" id="Kembalian" data-clear-button="false" readonly>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <div class="row ">
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-1">Print Struk 58mm</button>
            </div>
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-2">Print Struk 80mm</button>
            </div>
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-3">Print INVOICE</button>
            </div>
        </div>
    </div>
</div>
<!-- Akhir Modal -->