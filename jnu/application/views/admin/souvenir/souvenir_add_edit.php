<div class="modal-header-custom" style="display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:1px solid #ddd; margin-bottom:15px;">
    <span class="modal-title-custom" style="font-size:20px; font-weight:bold;">Edit Souvenir</span>
    <span class="modal-close-custom" style="font-size:24px; font-weight:bold; cursor:pointer;" onclick="closeEditTestimonialModal()">×</span>
</div>
<form method="post"
      action="<?= base_url('admin/souvenir/add_edit_souvenir'); ?>"
      enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $row['id'] ?? '' ?>">

    <div class="form-group">
        <label>Title *</label>
        <input type="text" name="title" class="form-control"
               value="<?= $row['title'] ?? '' ?>" required>
    </div>

    <div class="form-group">
        <label>Category *</label>
        <select name="category" class="form-control" required>
            <option value="">Select Category</option>
            <option value="Souvenir Messages" <?= (isset($row['category']) && $row['category']=='Souvenir Messages')?'selected':'' ?>>
                Souvenir Messages
            </option>
            <option value="Members’ Articles" <?= (isset($row['category']) && $row['category']=="Members’ Articles")?'selected':'' ?>>
                Members’ Articles
            </option>
        </select>
    </div>

    <div class="form-group">
        <label>PDF</label>
        <input type="file" name="pdf" class="form-control">
    </div>

    <button type="submit" name="submit" class="btn btn-primary">
        <?= isset($row['id']) ? 'Update' : 'Add' ?>
    </button>

</form>
