<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Gerai</h3>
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
							<th class="center">Kode Gerai</th>
							<th class="center">Kode Customer</th>
                            <th style="min-width: 150px;">Nama Gerai</th>
							<th>Warehouse</th>
							<th style="min-width: 150px;">Alamat</th>
                            <!-- <th>Kota</th>
                            <th>Provinsi</th> -->
							<th>Instagram</th>
                            <th>Service Center</th>
							<th>Call Center</th>
							<th>Greeting Teks</th>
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
        Gerai
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="id_gerai" name="id_gerai">

                <div class="cell-3">
                    <p>Kode Gerai</p>
                    <input type="text" id="kd_gerai" name="kd_gerai" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
				<div class="cell-3">
                    <p>Kode Customer</p>
                    <input type="text" id="kd_customer" name="kd_customer" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
				<div class="cell-6">
                    <p>Nama Gerai</p>
                    <input type="text" id="nama_gerai" name="nama_gerai" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Kota</p>
                    <input type="text" data-role="input" class="" id="kota" name="kota"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Provinsi</p>
                    <input type="text" data-role="input" class="" id="provinsi" name="provinsi"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Telp 1 (Service Center)</p>
                    <input type="text" data-role="input" class="" id="telp1" name="telp1"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Telp 2 (Call Center)</p>
                    <input type="text" data-role="input" class="" id="telp2" name="telp2"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Medsos IG</p>
                    <input type="text" data-role="input" class="" id="ig" name="ig"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Medsos Youtube</p>
                    <input type="text" data-role="input" class="" id="yt" name="yt"  data-validate="required" >
                </div>
				<div class="cell-6">
                    <p>Greeting Text</p>
                    <textarea name="greeting" id="greeting" rows="3" data-role="textarea"></textarea>
                </div>

				<div class="cell-6">
                    <p>Alamat</p>
					<textarea name="alamat" id="alamat" rows="3" data-role="textarea"></textarea>
                </div>
				<div class="cell-6">
                    <p>Warehouse</p>
					<input type="text" data-role="input" class="" id="warehouse" name="warehouse"  data-validate="required" >
                </div>
			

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


