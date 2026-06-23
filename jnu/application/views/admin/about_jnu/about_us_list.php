<style>
.dropdown-menu {
    min-width: 120px;
}
.btn-success {
    background-color: #03172b;
}
.btn-success:hover{
    background-color: #03172b;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 

<div class="content-wrapper">
  <section class="content">

    <!-- Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>

    <!-- Header -->
    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-info-circle"></i> &nbsp; About JNU & AAJO
          </h3>
        </div>
        <div class="d-inline-block float-right">
          <!-- <button class="btn btn-success" onclick="open_about_us_popup()">
            <i class="fa fa-plus"></i> Add About Us
          </button> -->

          <!-- Modal -->
          <div class="modal fade" id="aboutUsModal">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">

                <div class="modal-header">
                  <h4 class="modal-title" style="font-weight:500;">Add About Us</h4>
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
        <table id="about_us_table" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Photo1</th>
              <th>Experience Year</th>
              <th>Title</th>
              <th>Subtitle</th>
              <th>Description</th>
              <th>Life Members Exp</th>
              <th>Annual Members Exp</th>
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
var table = $('#about_us_table').DataTable({
    "processing": true,
    "serverSide": false,
    "ajax": "<?= base_url('admin/about_jnu/datatable_json'); ?>",
    "order": [[ 9, 'desc' ]], // action column
    "columnDefs": [
        {
            "targets": 0,
            "render": function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
        { "targets": 1, "orderable": false }, // photo
        { "targets": 2, "orderable": false }, // photo1
        { "targets": 5, "orderable": false }, // subtitle
        { "targets": 6, "orderable": false }, // description
        { "targets": 7, "orderable": false }, // life members
        { "targets": 8, "orderable": false }, // annual members
        { "targets": 9, "orderable": false }  // action
    ]
});
</script>

<script>
function open_about_us_popup(){
    $.post("<?= base_url('admin/about_jnu/form'); ?>", {
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#aboutUsModal").modal("show");
        $("#aboutUsModal .modal-title").text("Add About Us");
        $("#aboutUsModal .modal-body").html(response);
    });
}

function edit_about_us(id){
    $.post("<?= base_url('admin/about_jnu/edit'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#aboutUsModal").modal("show");
        $("#aboutUsModal .modal-title").text("Edit About Us");
        $("#aboutUsModal .modal-body").html(response);
    });
}
</script>
