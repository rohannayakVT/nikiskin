<div class="modal-header-custom" style="display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:1px solid #ddd; margin-bottom:15px;">
    <span class="modal-title-custom" style="font-size:20px; font-weight:bold;">Edit Testimonial</span>
    <span class="modal-close-custom" style="font-size:24px; font-weight:bold; cursor:pointer;" onclick="closeEditTestimonialModal()">×</span>
</div>
<form id="editTestimonialForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $testimonial['id']; ?>">
<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
       value="<?= $this->security->get_csrf_hash(); ?>">

<div class="row">

<div class="col-md-6">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="<?= $testimonial['name']; ?>" class="form-control" required>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Designation</label>
        <input type="text" name="designation" value="<?= $testimonial['designation']; ?>" class="form-control">
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Rating</label>
        <select name="rating" class="form-control">
            <?php for($i=1;$i<=5;$i++): ?>
                <option value="<?= $i ?>" <?= ($testimonial['rating']==$i)?'selected':''; ?>>
                    <?= $i ?> Star
                </option>
            <?php endfor; ?>
        </select>
    </div>
</div>

<div class="col-md-6">
    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="1" <?= ($testimonial['status']==1)?'selected':''; ?>>Active</option>
            <option value="0" <?= ($testimonial['status']==0)?'selected':''; ?>>Inactive</option>
        </select>
    </div>
</div>

<div class="col-md-12">
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="edit_description" class="form-control" rows="3"><?= $testimonial['description']; ?></textarea>

        <small id="editDescError" style="color:red; display:none;">
            Description must not exceed 20 words.
        </small>
    </div>
</div>

<!--<div class="col-md-12">-->
<!--    <div class="form-group">-->
<!--        <label>Photo</label>-->
<!--        <input type="file" name="photo" class="form-control">-->

<!--        <?php if($testimonial['photo']!=""): ?>-->
<!--    <br>-->
<!--    <img src="<?= base_url($testimonial['photo']); ?>" width="80">-->
<!--<?php endif; ?>-->
            
<!--    </div>-->
<!--</div>-->
 <div class="col-md-12">
    <div class="form-group">
        <label>Photo </label>
        <small class="form-text text-muted">Recommended size: 80×80 pixels</small>

        <div class="photo-wrapper" style="position:relative; display:inline-block;">
            <!-- Photo input -->
            <input type="file" name="photo" id="photoInput" class="form-control" onchange="previewPhoto(this)" style="width:145%;">

            <!-- Photo preview with cross -->
            <div style="position:relative; display:inline-block; margin-top:8px;">
                <img id="photoPreview" 
                     src="<?= base_url($testimonial['photo']); ?>" 
                     width="80" height="80" 
                     style="border:1px solid #ccc; padding:4px; object-fit:cover;">

                <!-- Cross icon always visible -->
                <span onclick="clearPhoto()" 
                      style="position:absolute; top:-8px; right:-8px; 
                             background:red; color:#fff; border-radius:50%; 
                             width:20px; height:20px; display:flex; 
                             align-items:center; justify-content:center; 
                             cursor:pointer; font-size:14px;">
                    ×
                </span>
            </div>
        </div>

    </div>
</div>

</div>

<div class="text-right">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Update
    </button>
</div>

</form>

<script>
    $("#editTestimonialForm").submit(function(e){
    e.preventDefault();

    let words = wordCount($('#edit_description').val());

    if (words > 20) {
        $('#editDescError').show();
        $('#edit_description').focus();
        return false; // STOP AJAX
    }

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/home/update_testimonial'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(response){
            $("#testimonialModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});

</script>
<script>
function wordCount(text) {
    text = text.trim();
    if (text === "") return 0;
    return text.split(/\s+/).length;
}

// Live typing validation
$('#edit_description').on('input', function () {
    let words = wordCount($(this).val());

    if (words > 20) {
        $('#editDescError').show();
    } else {
        $('#editDescError').hide();
    }
});
</script>

