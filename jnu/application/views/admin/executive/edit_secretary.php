<style>
    .form-control {
        width: 95%;
    }
    @media (min-width: 992px) {
        .modal-lg {
            max-width: 600px;
        }
    }
    </style>
<form id="editSecretaryForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $secretary['id']; ?>">
<input type="hidden"
       name="<?= $this->security->get_csrf_token_name(); ?>"
       value="<?= $this->security->get_csrf_hash(); ?>">

<div class="form-group">
    <label>Title <span class="text-danger">*</span></label>
    <input type="text"
           name="title"
           value="<?= $secretary['title']; ?>"
           class="form-control"
           required>
</div>

<div class="form-group">
    <label>Designation <span class="text-danger">*</span></label>
    <input type="text"
           name="designation"
           value="<?= $secretary['designation']; ?>"
           class="form-control"
           required>
</div>

<div class="form-group">
    <label>Photo</label>
    <input type="file" name="photo" class="form-control">

    <?php if($secretary['photo']): ?>
        <br>
        <img src="<?= base_url($secretary['photo']); ?>" width="80">
    <?php endif; ?>
</div>

<div class="text-right">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Update
    </button>
</div>

</form>

<script>
$("#editSecretaryForm").submit(function(e){
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/executive/update_secretary'); ?>",
        type: "POST",
        data: formData,
        contentType:false,
        processData:false,
        success:function(){
            $("#secretaryModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});
</script>
