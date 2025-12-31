<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="<?= base_url('include/jquery-3.3.1.min.js') ?>"></script>
<!-- Metro 4 -->
<script src="<?= base_url('include/metro4/js/metro.js') ?>"></script>
<!-- Semantic UI -->
<script src="<?= base_url('include/semantic-ui/components/transition.js') ?>"></script>
<script src="<?= base_url('include/semantic-ui/components/dimmer.js') ?>"></script>
<script src="<?= base_url('include/semantic-ui/components/modal.js') ?>"></script>

<script src="<?= base_url('include/jquery.timeago.js') ?>"></script>
<!-- <script src="<?= base_url('include/jquery-ui-1.12.1.custom/jquery-ui.js') ?>"></script> -->
<script src="<?= base_url('include/sweetAlert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('include/jquery.easing.1.3.js') ?>"></script>
<script src="<?= base_url('include/jquery.mask.min.js') ?>"></script>
<script src="<?= base_url('include/select2/js/select2.js') ?>"></script>

<!-- Tooltip -->
<script src="<?= base_url('include/tooltip/js/tooltipster.bundle.js') ?>"></script>

<script src="<?= base_url('include/datatables/js/jquery.dataTables.js') ?>"></script>
<script src="<?= base_url('include/datatables/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= base_url('include/datatables/js/buttons.flash.min.js') ?>"></script>
<!-- <script src="<?= base_url('include/datatables/js/vfs_fonts.js') ?>"></script> -->
<script src="<?= base_url('include/datatables/js/jszip.min.js') ?>"></script>
<script src="<?= base_url('include/datatables/js/buttons.html5.min.js') ?>"></script>
<script src="<?= base_url('include/datatables/js/buttons.print.min.js') ?>"></script>

<!-- Moment js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js" ></script>

<!-- JS Fontawesome -->
<!-- <script src="<?= base_url('include/fontawesome/js/all.min.js') ?>"></script> -->

<script src="<?= base_url('include/highchart/highcharts.js') ?>"></script>
<script src="<?= base_url('include/highchart/modules/exporting.js') ?>"></script>
<script src="<?= base_url('include/js/s_base.js?v=1.0.4') ?>"></script>
<!-- Costum Script -->
<?php if ($js == '') : ?>

<?php else : ?>
    <script src="<?= base_url('include/js/' . $js . '') ?>"></script>
<?php endif ?>

<form id="keystorage" >
	<input type="hidden" name="var" id="var" value="" >
</form>


<!-- <script type="application/javascript">
    $( document ).ready(function() {

		
        // Store in `name` in the current tab
	
        
		function submitform(){
		// key = $('#var').val();
		// console.log('ini yang pertama kali baca key nya ' +key);
		// console.log(key)
            $.ajax({
                url: 'Transaksi/createKey',
                type: 'post',
                data:$('#keystorage').serialize(),
				success:function(e){
					console.log(e)
				}

            });

		}
        

        function getUserKey(){
			// var key = $('#var').val();
            $.ajax({
                url: 'Transaksi/kirimKey',
                type: 'post',
				data:$('#keystorage').serialize(),
                success:function(e){
					console.log(e)
                    if(e == 'false'){
                        submitform();
						// document.getElementById("keystorage").submit();
                        location.reload();
                    }else if(e == 'true' ){
                       console.log('login');
                    }else{
                        alert('Tidak bisa Buka Tab');
						// location.href = 'Login/out'
						close();
						window.close();
						location.href = 'Login/logout'
                    }
                }
            });
        }

        // Store in `name` in the current tab
        if (sessionStorage.getItem('keys') == null || sessionStorage.getItem('keys') == '' ) {
            sessionStorage.setItem('keys', Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15));
			let personName = sessionStorage.getItem("keys");
			console.log(personName)
			 $('#var').val(sessionStorage.getItem('keys'));
			// console.log(kunci)
			// setKeys();
            location.reload();
        }else{
            $('#var').val(sessionStorage.getItem('keys'));
			// console.log(sessionStorage.getItem('keys'));
            getUserKey();
        }


// 		sessionStorage.setItem("lastname", "ardho");
// let personName = sessionStorage.getItem("lastname");
// console.log(personName)
// sessionStorage.setItem('keys', Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15));
// 			let personName = sessionStorage.getItem("keys");
// 			console.log(personName)

        // var name = sessionStorage.getItem('keys');
    });
</script> -->
</body>

</html>
