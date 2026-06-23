<style>
.dropdown-menu {
    min-width: 120px;
}
.btn-success {
    background-color: #03172b;
}
.btn-success:hover {
    background-color: #03172b;
}
</style>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- DataTables -->
<link rel="stylesheet"
      href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css">

<div class="content-wrapper">
  <section class="content">

    <!-- Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>

    <!-- Header -->
    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-bullseye"></i> &nbsp; Objective
          </h3>
        </div>

        <div class="d-inline-block float-right">
          <!-- <button class="btn btn-success" onclick="open_objective_popup()">
            <i class="fa fa-plus"></i> Add Objective
          </button> -->

          <!-- Modal -->
          <div class="modal fade" id="objectiveModal">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">

                <div class="modal-header">
                  <h4 class="modal-title" style="font-weight:500;">Add Objective</h4>
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body"></div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="card">
      <div class="card-body table-responsive">
        <table id="objective_table"
               class="table table-bordered table-striped"
               width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Title</th>
              <th>Description</th>
              <th>Title 1</th>
              <th>Title 2</th>
              <th width="100" class="text-right">Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

  </section>
</div>

<!-- DataTables -->
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<script>
var table = $('#objective_table').DataTable({
    "processing": true,
    "serverSide": false,
    "ajax": "<?= base_url('admin/about_jnu/objective_datatable_json'); ?>",
    "order": [[ 6, 'desc' ]],
    "columnDefs": [
        {
            "targets": 0,
            "render": function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
        { "targets": 1, "orderable": false }, // photo
        { "targets": 3, "orderable": false }, // description
        { "targets": 4, "orderable": false }, // title1
        { "targets": 5, "orderable": false }, // title2
        { "targets": 6, "orderable": false }  // action
    ]
});
</script>

<script>
function open_objective_popup(){
    $.post("<?= base_url('admin/about_jnu/objective_form'); ?>", {
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#objectiveModal").modal("show");
        $("#objectiveModal .modal-title").text("Add Objective");
        $("#objectiveModal .modal-body").html(response);
    });
}

function edit_objective(id){
    $.post("<?= base_url('admin/about_jnu/edit_objective'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#objectiveModal").modal("show");
        $("#objectiveModal .modal-title").text("Edit Objective");
        $("#objectiveModal .modal-body").html(response);
    });
}
</script>
