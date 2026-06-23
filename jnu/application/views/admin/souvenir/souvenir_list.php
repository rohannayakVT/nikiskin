<style>
.dropdown-menu {
    min-width: 120px;
}

.btn-success {
    background-color: #03172b;
    border-color: #03172b;
}
.btn-success:hover {
    background-color: #03172b;
}

/* Prevent wrapping */
#souvenir_datatable td {
    white-space: nowrap;
}
</style>
<link rel="stylesheet"
 href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<script src="<?= base_url() ?>assets/bootstrap/js/bootstrap.min.js"></script>

<style>
.dropdown-menu {
    min-width: 120px;
}
.dropdown-toggle::after {
    display: none;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">
<div class="content-wrapper">
  <section class="content">

    <?php $this->load->view('admin/includes/_messages.php') ?>

    <!-- Header Card -->
    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-file-pdf-o"></i> &nbsp; Souvenir PDFs
          </h3>
        </div>

        <div class="d-inline-block float-right">
          <button class="btn btn-success" onclick="open_souvenir_popup(0)">
            <i class="fa fa-plus"></i> Add Souvenir
          </button>
        </div>
      </div>
    </div>

    <!-- Table Card -->
    <div class="card">
      <div class="card-body table-responsive">
        <table id="souvenir_datatable" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Title</th>
              <th>Category</th>
              <th>PDF</th>
              <th width="100" class="text-right">Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

  </section>
</div>
<div class="modal fade" id="souvenirModal">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!--<div class="modal-header">-->
      <!--  <h4 class="modal-title" id="souvenirModalTitle">Add Souvenir</h4>-->
      <!--  <button type="button" class="close" data-dismiss="modal">&times;</button>-->
      <!--</div>-->

      <div class="modal-body"></div>

    </div>
  </div>
</div>
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<script>
var table = $('#souvenir_datatable').DataTable({
    "processing": true,
    "serverSide": false,
    "ajax": "<?= base_url('admin/souvenir/datatable_json_souvenir'); ?>",
    "order": [[1, 'desc']], // Date
    "columnDefs": [
        {
            "targets": 0,
            "render": function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
        { "targets": 4, "orderable": false }, // PDF
        { "targets": 5, "orderable": false }  // Action
    ]
});
</script>
<script>
function open_souvenir_popup(id)
{
    $.post("<?= base_url('admin/souvenir/add_edit_souvenir'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#souvenirModal").modal("show");
        $("#souvenirModalTitle").text(id ? "Edit Souvenir" : "Add Souvenir");
        $("#souvenirModal .modal-body").html(response);
    });
}
</script>
