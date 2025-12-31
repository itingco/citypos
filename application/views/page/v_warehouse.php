<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Warehouse</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
  
        <div style="margin-top: 70px">
            <div id="tab-1" class="">
                <div class="">
                    <?php
                    $Aksi = explode(',', $Menu[0]['Kd_Aksi']);
                    $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
                    $Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
                    $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
                    ?>

                    <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th></th>
							<!-- <th class="center">Id</th> -->
							<th class="center">Nama Gerai</th>
							<th class="center">Invoice Type</th>
                            <th style="min-width: 150px;">Nama Warehouse</th>
							<th>Tanggal Input</th>
							<th style="min-width: 150px;">Discount</th>
                            <!-- <th>Kota</th>
                            <th>Provinsi</th> -->
							<!-- <th>Kategori</th> -->
                        
                        </tr>
                    </thead>

                    <tbody id="body-table-1">
                        <!-- add some item table -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Warehouse
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="id_warehouse" name="id_warehouse">

                <div class="cell-6">
                    <p>Pilih Gerai</p>
                    <select name="gerai" id="gerai" data-role="select" data-validate="required">
                        <option value="">Pilih Gerai</option>
                        <?php foreach ($gerai as $key) : ?>
                            <option value="<?= $key['id_gerai'] ?>"><?= $key['nama_gerai'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
				<div class="cell-6">
                    <p>Nama Warehouse</p>
                    <input type="text" id="nama_warehouse" name="nama_warehouse" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
				<div class="cell-6">
                    <p>Discount (%)</p>
                    <input type="number" id="diskon" name="diskon" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <!-- <div class="cell-6">
                    <p>Kategori</p>
					<select name="kategori" id="kategori" data-role="select" data-validate="required">
                        <option value="">Pilih Kategori</option>
                       
                            <option value="DAGANG">DAGANG</option>
							<option value="SPAREPART">SPAREPART</option>
                      
                    </select>
                </div> -->
			
			

                <!-- <div class="row">
                    <div class="cell">
                        <p>Tanggal Berlaku</p>
                        <input type="date" data-role="input" id="tgl_berlaku" name="tgl_berlaku" >
                    </div>
                </div>
				<div class="row">
                    <div class="cell">
                        <p>Tanggal Expired</p>
                        <input type="date" data-role="input" id="tgl_expired" name="tgl_expired" >
                    </div>
                </div> -->

                
            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1" form="form-1">Save</button>
    </div>
</div>
<!-- Akhir Modal -->


