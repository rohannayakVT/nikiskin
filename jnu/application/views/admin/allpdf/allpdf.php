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
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp; All Pdf List</h3>
        </div>
        <div class="d-inline-block float-right">
          
        	 <div style="margin-right:12px;"> <a role="button" onclick="add_allpdf('')"  style="background:none;">
							<button class="btn btn-danger pull-right"><i class="fa fa-print"></i> Add Pdf</button>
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
             
              <th>Date</th>
              <th>Title</th>
              <th>Category</th>
			    <!--<th>Sub Category</th>-->
              <th>Document</th>
              <th width="100" class="text-right"><?= trans('action') ?></th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </section>  
</div>

<div class="modal fade" id="allpdf-modal">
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
    "ajax": "<?=base_url('admin/allpdf/datatable_json_allpdf')?>",
    "order": [[0,'asc']]
  });
</script>


<script type="text/javascript">
  function add_allpdf(id){
      
      if(id){
          $('.modal-title').html("Edit Pdf");
      } else {
          $('.modal-title').html("Add Pdf");
          
      }
     $.post('<?=base_url("admin/allpdf/add_edit_allpdf")?>',
    {
      '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>',
      id : id,
      status : $(this).is(':checked') == true?1:0
    },
    function(data){
      $('#allpdf-modal').modal('show');
      $('.modal-body').html(data);
    });
      
  }
</script>


// <script>
//     function change_category(val){
        
//         if(val=="Grievance Redressal" || val=="IPO"){
//             $('.subcategory').show();
//         } else {
//             $('.subcategory').hide();
//         }
//         $.post('<?=base_url("admin/allpdf/get_options")?>',
//         {
//           '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>',
//           cat : val,
//           status : $(this).is(':checked') == true?1:0
//         },
//         function(data){
//           $('#sub_category').html(data);
//         });
        
        
//     }
// </script>