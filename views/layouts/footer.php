    </div>
    <!-- END AREA KONTEN -->

</div>
<!-- END MAIN CONTENT -->

<!-- ============================================================
     SCRIPT JAVASCRIPT
     ============================================================ -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 Bundle (termasuk Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>
<!-- Custom App JS -->
<script src="<?= asset('js/app.js') ?>"></script>

<?php if (!empty($extraScripts)): ?>
    <?php foreach ($extraScripts as $script): ?>
    <script src="<?= asset($script) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($inlineScript)): ?>
<script>
<?= $inlineScript ?>
</script>
<?php endif; ?>

</body>
</html>
