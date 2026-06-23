<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <section class="content">
    <!-- For Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>
    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp; STAFF (TEACHING)</h3>
        </div>
        <div class="d-inline-block float-right">
          <?php if($this->rbac->check_operation_permission('add')): ?>
            <a href="<?= base_url('admin/student/add'); ?>" class="btn btn-success"><i class="fa fa-plus"></i> <?= trans('add_new_student') ?></a>
        
          <?php endif; ?>
          
        	 <div style="margin-right:12px;"> <a role="button" onclick="add_school1('')"  style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Add STAFF (TEACHING)</button>
							</a></div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body table-responsive">
        <table id="na_datatable" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#<?= trans('id') ?></th>
             
              <th>Created Date</th>
              <th>Information</th>
              <th>Details</th>
              <th width="100" class="text-right"><?= trans('action') ?></th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </section>  
</div>

<div class="modal fade" id="school1-modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title"></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        Modal body..
      </div>

    

    </div>
  </div>
</div>

<!-- DataTables -->
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>

<script>
  //---------------------------------------------------
  var table = $('#na_datatable').DataTable( {
    "processing": true,
    "serverSide": false,
    "ajax": "<?=base_url('admin/examination/datatable_json_school1')?>",
    "order": [[0,'asc']]
  });
</script>


<script type="text/javascript">
  function add_school1(id){
      
      if(id){
          $('.modal-title').html("Edit school1");
      } else {
          $('.modal-title').html("Add school1");
          
      }
     $.post('<?=base_url("admin/examination/add_edit_school1")?>',
    {
      '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>',
      id : id,
      status : $(this).is(':checked') == true?1:0
    },
    function(data){
      $('#school1-modal').modal('show');
      $('.modal-body').html(data);
    });
      
  }
</script>


