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
<form id="editPresidentForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $president['id']; ?>">
<input type="hidden"
       name="<?= $this->security->get_csrf_token_name(); ?>"
       value="<?= $this->security->get_csrf_hash(); ?>">

<!-- Title -->
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Title <span style="color:red">*</span></label>
            <input type="text"
                   name="title"
                   value="<?= $president['title']; ?>"
                   class="form-control"
                   required>
        </div>
    </div>
</div>

<!-- Designation -->
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Designation <span style="color:red">*</span></label>
            <input type="text"
                   name="designation"
                   value="<?= $president['designation']; ?>"
                   class="form-control"
                   required>
        </div>
    </div>
</div>

<!-- Photo -->
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">

            <?php if($president['photo'] != ""): ?>
                <br>
                <img src="<?= base_url($president['photo']); ?>" width="80">
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Button -->
<div class="row">
    <div class="col-md-12 text-right">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Update
        </button>
    </div>
</div>

</form>

<script>
$("#editPresidentForm").submit(function(e){
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/executive/update_president'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(){
            $("#presidentModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});
</script>
