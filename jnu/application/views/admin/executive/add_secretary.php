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
<form method="post" action="<?= base_url('admin/executive/add_secretary'); ?>" enctype="multipart/form-data">

<input type="hidden"
       name="<?= $this->security->get_csrf_token_name(); ?>"
       value="<?= $this->security->get_csrf_hash(); ?>">

<div class="form-group">
    <label>Title <span class="text-danger">*</span></label>
    <input type="text" name="title" class="form-control" required>
</div>

<div class="form-group">
    <label>Designation <span class="text-danger">*</span></label>
    <input type="text" name="designation" class="form-control" required>
</div>

<div class="form-group">
    <label>Photo</label>
    <input type="file" name="photo" class="form-control">
</div>

<div class="text-right">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Save
    </button>
</div>

</form>
