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
<style>
/* Make the dropdown and buttons consistent */
.dropdown-menu {
    min-width: 120px;
}
.btn-success {
    background-color: #03172b;
}
.btn-success:hover{
    background-color: #03172b;
}

/* Rating stars style */
#na_datatable td:nth-child(5) i.fa-star,
#na_datatable td:nth-child(5) i.fa-star-o {
    font-size: 16px;      /* make stars bigger */
    margin-right: 2px;    /* space between stars */
    display: inline-block; /* keep them in one line */
    vertical-align: middle;
    color: #f1c40f;       /* yellow color */
}

/* Prevent stars from wrapping */
#na_datatable td:nth-child(5) {
    white-space: nowrap;
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- DataTables -->
<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 

<div class="content-wrapper">
  <section class="content">

    <!-- For Messages -->
    <?php $this->load->view('admin/includes/_messages.php') ?>

    <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title">
            <i class="fa fa-comment"></i> &nbsp; Testimonials
          </h3>
        </div>
        <div class="d-inline-block float-right">
         <button class="btn btn-success" onclick="open_testimonial_popup()">
    <i class="fa fa-plus"></i> Add Testimonial
</button>

<!-- Modal -->
<div class="modal fade" id="testimonialModal">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!--<div class="modal-header">-->
      <!--  <h4 class="modal-title" style="font-weight: 500;">Add Testimonial</h4>-->
      <!--  <button type="button" class="close" data-dismiss="modal">&times;</button>-->

      <!--</div>-->

      <div class="modal-body">
      </div>

    </div>
  </div>
</div>

        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body table-responsive">
        <table id="na_datatable" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Photo</th>
              <th>Name</th>
              <th>Designation</th>
              <th>Rating</th>
              <th>Description</th>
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
    "ajax": "<?= base_url('admin/home/datatable_json_testimonial'); ?>",
    "order": [[7, 'desc']], // sort by created_at by default
    "columnDefs": [
        {
            "targets": 0, // SL No column
            "render": function(data, type, row, meta) {
                return meta.row + 1; // auto-numbering
            }
        },
        { "targets": 1, "orderable": false }, // photo
        { "targets": 4, "orderable": false }, // rating stars
        { "targets": 5, "orderable": false }, // description
        { "targets": 8, "orderable": false }  // actions
    ]
});


</script>
<script>
function open_testimonial_popup(){
    $.post("<?= base_url('admin/home/testimonial_form'); ?>", {
        '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#testimonialModal").modal("show");
        $("#testimonialModal .modal-body").html(response);
    });
}
</script>
<script>
    function edit_testimonial(id)
{
    $.post("<?= base_url('admin/home/edit_testimonial'); ?>", {
        id: id,
        '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
    }, function(response){
        $("#testimonialModal").modal("show");
        $("#testimonialModal .modal-title").text("Edit Testimonial");
        $("#testimonialModal .modal-body").html(response);
    });
}
</script>

