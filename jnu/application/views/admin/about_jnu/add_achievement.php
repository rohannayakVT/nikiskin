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
<form method="post"
      action="<?= base_url('admin/about_jnu/add_achievement'); ?>"
      enctype="multipart/form-data">

<!--<div class="modal-header">-->
<!--    <h5 class="modal-title">Add Achievement</h5>-->
<!--    <button type="button" class="close" data-dismiss="modal">&times;</button>-->
<!--</div>-->

<div class="modal-body">

    <div class="form-group">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div class="form-group">
        <label>Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>

</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-success">Save</button>
    <!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>-->
</div>

</form>
