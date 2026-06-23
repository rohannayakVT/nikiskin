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
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp; Job Work & Party Name</h3>
        </div>
        <div class="d-inline-block float-right">
          
        	 <div style="margin-right:12px;"> <a role="button" onclick="add_job_work('')"  style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Add Data</button>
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
             
             
              <th>Title</th>
              <th>Category</th>
			    <th>Sub Category</th>
             
              <th width="100" class="text-right"><?= trans('action') ?></th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </section>  
</div>

<div class="modal fade" id="job_work-modal">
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
    "ajax": "<?=base_url('admin/job_work/datatable_json_job_work')?>",
    "order": [[0,'asc']]
  });
</script>


<script type="text/javascript">
  function add_job_work(id){
      
      if(id){
          $('.modal-title').html("Edit Data");
      } else {
          $('.modal-title').html("Add Data");
          
      }
     $.post('<?=base_url("admin/job_work/add_edit_job_work")?>',
    {
      '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>',
      id : id,
      status : $(this).is(':checked') == true?1:0
    },
    function(data){
      $('#job_work-modal').modal('show');
      $('.modal-body').html(data);
    });
      
  }
</script>


<script>
    function change_category(val){
        
        if(val=="Party Name"){
            $('.subcategory').show();
        } else {
            $('.subcategory').hide();
        }
        $.post('<?=base_url("admin/job_work/get_options")?>',
        {
          '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>',
          cat : val,
          status : $(this).is(':checked') == true?1:0
        },
        function(data){
          $('#sub_category').html(data);
        });
        
        
    }
</script>