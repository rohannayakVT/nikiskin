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
      action="<?= base_url('admin/about_jnu/update_achievement'); ?>"
      enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $achievement['id']; ?>">

<!--<div class="modal-header">-->
<!--    <h5 class="modal-title">Edit Achievement</h5>-->
<!--    <button type="button" class="close" data-dismiss="modal">&times;</button>-->
<!--</div>-->

<div class="modal-body">

    <div class="form-group">
        <label>Photo</label><br>
        <?php if(!empty($achievement['photo'])): ?>
            <img src="<?= base_url($achievement['photo']); ?>" width="80" class="mb-2"><br>
        <?php endif; ?>
        <input type="file" name="photo" class="form-control">
        <small class="text-muted">Leave blank to keep old image</small>
    </div>

    <div class="form-group">
        <label>Title <span class="text-danger">*</span></label>
        <input type="text"
               name="title"
               value="<?= $achievement['title']; ?>"
               class="form-control"
               required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="4"><?= $achievement['description']; ?></textarea>
    </div>

</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Update</button>
    <!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>-->
</div>

</form>
