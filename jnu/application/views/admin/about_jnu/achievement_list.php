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
            <i class="fa fa-trophy"></i> &nbsp; Achievement
          </h3>
        </div>

        <div class="d-inline-block float-right">
          <button class="btn btn-success" onclick="open_achievement_popup()">
            <i class="fa fa-plus"></i> Add Achievement
          </button>

          <!-- Modal -->
          <div class="modal fade" id="achievementModal">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">

                <div class="modal-header">
                  <h4 class="modal-title" style="font-weight:500;">Add Achievement</h4>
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
        <table id="achievement_table"
               class="table table-bordered table-striped"
               width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Title</th>
              <th>Description</th>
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
var table = $('#achievement_table').DataTable({
    "processing": true,
    "serverSide": false,
    "ajax": "<?= base_url('admin/about_jnu/achievement_datatable_json'); ?>",
    "order": [[ 4, 'desc' ]],
    "columnDefs": [
        {
            "targets": 0,
            "render": function (data, type, row, meta) {
                return meta.row + 1; // serial number
            }
        },
        { "targets": 1, "orderable": false }, // photo
        { "targets": 3, "orderable": false }, // description
        { "targets": 4, "orderable": false }  // action
    ]
});
</script>

<script>
function open_achievement_popup(){
    $.post("<?= base_url('admin/about_jnu/achievement_form'); ?>", {
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#achievementModal").modal("show");
        $("#achievementModal .modal-title").text("Add Achievement");
        $("#achievementModal .modal-body").html(response);
    });
}

function edit_achievement(id){
    $.post("<?= base_url('admin/about_jnu/edit_achievement'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#achievementModal").modal("show");
        $("#achievementModal .modal-title").text("Edit Achievement");
        $("#achievementModal .modal-body").html(response);
    });
}
</script>
