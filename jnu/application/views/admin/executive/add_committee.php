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

<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php echo form_open(
    base_url('admin/executive/add_committee'),
    'class="form-horizontal" enctype="multipart/form-data"'
); ?>

<!-- Title -->
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Title <span style="color:red">*</span></label>
            <input type="text"
                   name="title"
                   class="form-control"
                   placeholder="Enter title"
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
                   class="form-control"
                   placeholder="Enter designation"
                   required>
        </div>
    </div>
</div>

<!-- Photo -->
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label>Photo <span style="color:red">*</span></label>
            <input type="file"
                   name="photo"
                   class="form-control"
                   accept="image/*"
                   required>
        </div>
    </div>
</div>

<!-- Buttons -->
<div class="row">
    <div class="col-md-12 text-right">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Save
        </button>

        <button type="button"
                class="btn btn-secondary"
                onclick="cancelCommitteeForm()">
            Cancel
        </button>
    </div>
</div>

<?php echo form_close(); ?>

<script>
function cancelCommitteeForm()
{
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $("#committeeModal").modal("hide");
    }
}
</script>
