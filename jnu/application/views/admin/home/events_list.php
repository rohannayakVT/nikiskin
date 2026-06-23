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
            <i class="fa fa-calendar"></i> &nbsp; Events
          </h3>
        </div>
        <div class="d-inline-block float-right">
          <button class="btn btn-success" onclick="open_event_popup()">
            <i class="fa fa-plus"></i> Add Event
          </button>

          <!-- Modal -->
          <div class="modal fade" id="eventModal">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">

                <!--<div class="modal-header">-->
                <!--  <h4 class="modal-title" style="font-weight:500;">Add Event</h4>-->
                <!--  <button type="button" class="close" data-dismiss="modal">&times;</button>-->
                <!--</div>-->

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
        <table id="na_datatable" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Event Date</th>
              <th>Title</th>
              <th>Subtitle</th>
              <th>Status</th>
              <th>Created</th>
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
var table = $('#na_datatable').DataTable({
    "processing": true,
    "serverSide": false,
    "ajax": "<?= base_url('admin/home/datatable_json_events'); ?>",
    "order": [[6, 'desc']], // created_at
    "columnDefs": [
        {
            "targets": 0,
            "render": function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
        { "targets": 1, "orderable": false }, // photo
        { "targets": 4, "orderable": false }, // subtitle
        { "targets": 5, "orderable": false }, // status
        { "targets": 7, "orderable": false }  // action
    ]
});
</script>

<script>
function open_event_popup(){
    $.post("<?= base_url('admin/home/event_form'); ?>", {
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#eventModal").modal("show");
        $("#eventModal .modal-title").text("Add Event");
        $("#eventModal .modal-body").html(response);
    });
}
</script>

<script>
function edit_event(id){
    $.post("<?= base_url('admin/home/edit_event'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>':
        '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#eventModal").modal("show");
        $("#eventModal .modal-title").text("Edit Event");
        $("#eventModal .modal-body").html(response);
    });
}
</script>
