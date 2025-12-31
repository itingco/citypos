<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="<?= base_url('include/jquery-3.3.1.min.js') ?>"></script>
<script src="<?= base_url('include/popper.min.js') ?>"></script>
<script src="<?= base_url('include/materialize/js/materialize.js') ?>"></script>
<script src="<?= base_url('include/jquery.timeago.js') ?>"></script>
<script src="<?= base_url('include/jquery-ui-1.12.1.custom/jquery-ui.js') ?>"></script>
<script src="<?= base_url('include/sweetAlert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('include/jquery.easing.1.3.js') ?>"></script>
<script src="<?= base_url('include/jquery.mask.min.js') ?>"></script>
<script src="<?= base_url('include/select2/js/select2.js') ?>"></script>
<script src="<?= base_url('include/table/pageTable.js') ?>"></script>

<script src="<?= base_url('include/datatables/jquery.dataTables.min.js') ?>"></script>

<!-- JS Fontawesome -->
<script src="<?= base_url('include/fontawesome/js/all.min.js') ?>"></script>



<script src="<?= base_url('include/js/s_base.js') ?>"></script>
<!-- Costum Script -->
<?php if ($js == '') : ?>

<?php else : ?>
    <script src="<?= base_url('include/js/' . $js . '') ?>"></script>
<?php endif ?>
</body>

</html>