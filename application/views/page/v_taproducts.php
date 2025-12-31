<div class="body-wrapper">
    <div class="body-header">
        <h3>Produk</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
           

            <!-- <button class="button secondary outline btn-Import-Perubahan-Harga">Import Perubahan Harga</button> -->

        </div>
        <table class="table table-border cell-border row-hover responsive-lg side-server" id="table-1">
            <thead>
                <tr class="tabel">
                   
                    <th class="center" style="min-width: 120px; ">Kode Produk</th>
                    <th class="center" style="min-width: 220px; ">Nama Produk</th>
                    <th>Kategori</th>
                    <!-- <th>Satuan</th> -->
					<th>Gambar</th>
                   
                </tr>
            </thead>

            <tbody id="body-table-1">
                <!-- add some item table -->
            </tbody>
        </table>
    </div>
</div>
<script src="<?= base_url('include/jquery-3.3.1.min.js') ?>"></script>
<script src="<?= base_url('include/DataTables/js/jquery.dataTables.js') ?>"></script>
<script>
    $(document).ready(function () {
	getData();
});


function getData() {

	$('#table-1').dataTable({
        "pageLength" : 10,
        //  scrollX: true,
        // responsive: true,
        "ajax": {
            url : '<?php echo site_url('Products/getData')?>',
            type : 'GET'
        },
	});
}



</script>
