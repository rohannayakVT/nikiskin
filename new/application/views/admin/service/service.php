<!-- DataTables CSS -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 

<!-- Content Wrapper -->
<div class="content-wrapper">
  <section class="content">
    <!-- For Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>

    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp;Service List</h3>
        </div>
        <div class="d-inline-block float-right">
          <div style="margin-right:12px;">
            <button class="btn btn-danger pull-right" onclick="add_service('')">
              <i class="fa fa-plus"></i> Add Service
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body table-responsive">
        <table id="na_datatable" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#<?= trans('id') ?></th>
              <th style="width:20%">Title</th>
              <th style="width:5%">Content</th>
              <th style="width:50%">Price</th>
              <th>Photo</th>
              <th width="50" class="text-right"><?= trans('action') ?></th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </section>  
</div>

<!-- Service Modal -->
<div class="modal fade" id="service-modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        Loading...
      </div>
    </div>
  </div>
</div>

<!-- DataTables JS -->
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<script>
  // Initialize DataTable
  var table = $('#na_datatable').DataTable({
    "processing": true,
    "serverSide": true, // Set true if you are using server-side processing
    "ajax": "<?= base_url('admin/service/datatable_json_service') ?>",
    "order": [[0, 'asc']]
  });

  // Add/Edit Service
  function add_service(id){
    var title = id ? "Edit Service" : "Add Service";
    $('.modal-title').html(title);

    $.post('<?= base_url("admin/service/add_edit_service") ?>', {
      '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>',
      id: id
    }, function(data){
      $('#service-modal').modal('show');
      $('.modal-body').html(data);
    });
  }
</script>
