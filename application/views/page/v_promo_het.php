<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Promo HET</h3>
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
                            <th class="center" style="min-width: 150px;">Minimal Belanja</th>
							<th class="center" style="min-width: 150px;">Maximal Belanja</th>
                            <th>Discount (%)</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <!-- <th>Aksi</th> -->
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
        Promo HET
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Minimal Belanja</p>
                    <input type="text"  class="uang" id="min_belanja" name="min_belanja" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
				<div class="cell-6">
                    <p>Maximal Belanja</p>
                    <input type="text"  class="uang" id="max_belanja" name="max_belanja" data-validate="required" >
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Discount(%)</p>
                    <input type="text" data-role="input" class="" id="disc" name="disc"  data-validate="required" >
                </div>

                
				<div class="cell-6">
                    <p>Status</p>
                    <select name="Status" id="Status" data-role="select">
                        <option value="1">Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </div>

				<div class="cell-6">
                    <p>Keterangan</p>
					<textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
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


