 <!-- latest jquery-->
 <script src="<?=base_url()?>assets/js/jquery.min.js"></script>
<!-- Bootstrap js-->
<script src="<?=base_url()?>assets/js/bootstrap/bootstrap.bundle.min.js"></script>
<!-- feather icon js-->
<script src="<?=base_url()?>assets/js/icons/feather-icon/feather.min.js"></script>
<script src="<?=base_url()?>assets/js/icons/feather-icon/feather-icon.js"></script>
<!-- scrollbar js-->
<script src="<?=base_url()?>assets/js/scrollbar/simplebar.min.js"></script>
<script src="<?=base_url()?>assets/js/scrollbar/custom.js"></script>
<!-- Sidebar jquery-->
<script src="<?=base_url()?>assets/js/config.js"></script>
<!-- Plugins JS start-->
<script src="<?=base_url()?>assets/js/sidebar-menu.js"></script>
<script src="<?=base_url()?>assets/js/sidebar-pin.js"></script>
<script src="<?=base_url()?>assets/js/clock.js"></script>
<script src="<?=base_url()?>assets/js/slick/slick.min.js"></script>
<script src="<?=base_url()?>assets/js/slick/slick.js"></script>
<script src="<?=base_url()?>assets/js/header-slick.js"></script>
<script src="<?=base_url()?>assets/js/chart/apex-chart/apex-chart.js"></script>
<script src="<?=base_url()?>assets/js/chart/apex-chart/stock-prices.js"></script>
<script src="<?=base_url()?>assets/js/counter/counter-custom.js"></script>
<script src="<?=base_url()?>assets/js/notify/bootstrap-notify.min.js"></script>
<!--script src="<?=base_url()?>assets/js/dashboard/default.js"></script-->
<script src="<?=base_url()?>assets/js/dashboard/data-charts.js"></script>
<script src="<?=base_url()?>assets/js/notify/index.js"></script>
<!-- Required datatable js -->
<script src="<?=base_url()?>assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="<?=base_url()?>assets/js/datatable/datatables/dataTables1.js"></script>
<script src="<?=base_url()?>assets/js/datatable/datatables/dataTables.bootstrap5.js"></script>
<script src="<?=base_url()?>assets/js/datatable/datatables/dataTables.select.js"></script>
<script src="<?=base_url()?>assets/js/datatable/datatables/select.bootstrap5.js"></script>
<script src="<?=base_url()?>assets/js/select2/select2.full.min.js"></script>
<script src="<?=base_url()?>assets/js/custom/datatables.responsive.min.js"></script>
<script src="<?=base_url()?>assets/js/datepicker/date-picker/datepicker.js"></script>
<script src="<?=base_url()?>assets/js/typeahead/handlebars.js"></script>
<script src="<?=base_url()?>assets/js/typeahead/typeahead.bundle.js"></script>
<script src="<?=base_url()?>assets/js/typeahead/typeahead.custom.js"></script>
<script src="<?=base_url()?>assets/js/typeahead-search/handlebars.js"></script>
<script src="<?=base_url()?>assets/js/typeahead-search/typeahead-custom.js"></script>
<script src="<?= base_url('assets/js/html5-form-validation/dist/jquery.validation.min.js') ?>"></script>
<script src="<?= base_url('assets/js/custom/jquery-confirm.min.js') ?>"></script>
<script src="<?= base_url('assets/js/custom/form-validator.js') ?>"></script>
<!-- Plugins JS Ends-->
<!-- Theme js-->
<script src="<?=base_url()?>assets/js/script.js"></script>
<script src="<?=base_url()?>assets/js/script1.js"></script>
<script src="<?=base_url()?>assets/js/theme-customizer/customizer.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/manage-datatable.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/dynamic-tabs.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/form-display.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/custom-functions.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/reference-manager.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/erp-toolbar.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/permission-engine.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/menu-tree-engine.js"></script>
 <script src="<?= base_url() ?>assets/js/custom/table-editor.js"></script>
<script>
      $.extend(true, $.fn.dataTable.defaults, {
            language: {
                  paginate: {
                        previous: "‹ Previous",
                        next: "Next ›"
                  }
            },
            drawCallback: function () {
                  const wrapper = $(this.api().table().container());
                  const pager = wrapper.find('.dataTables_paginate');
                  pager.addClass("cuba-pagination");
            }
      });
</script>
 <!-- include script & Plugins -->
 <?= $this->renderSection('script') ?>