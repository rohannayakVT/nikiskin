<?php echo form_open(base_url('admin/about_jnu/add'), 'class="form-horizontal" enctype="multipart/form-data"'); ?>

<div class="row">

    <!-- Main Photo -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Main Photo<span style="color:red">*</span></label>
            <input type="file" name="photo" class="form-control" required>
        </div>
    </div>

    <!-- Secondary Photo -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Secondary Photo <span style="color:red">*</span></label>
            <input type="file" name="photo1" class="form-control" required>
        </div>
    </div>

    <!-- Experience Year -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Experience Year <span style="color:red">*</span></label>
            <input type="text" name="exp_year" class="form-control" min="0" required>
        </div>
    </div>

    <!-- Title -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Title <span style="color:red">*</span></label>
            <input type="text" name="title" class="form-control" required>
        </div>
    </div>

    <!-- Subtitle -->
    <div class="col-md-12">
        <div class="form-group">
            <label>Subtitle <span style="color:red">*</span></label>
            <textarea name="subtitle" class="form-control" required></textarea>
        </div>
    </div>

    <!-- Description -->
    <div class="col-md-12">
        <div class="form-group">
            <label>Description <span style="color:red">*</span></label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>
    </div>

    <!-- Life Members -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Life Members Exp <span style="color:red">*</span></label>
            <input type="text" name="life_members_exp" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Annual Members Exp <span style="color:red">*</span></label>
            <input type="text" name="annual_members_exp" class="form-control" required>
        </div>
    </div>

   

    <!-- Annual Members -->
     <div class="col-md-6">
        <div class="form-group">
            <label>Life Members Content <span style="color:red">*</span></label>
            <textarea name="life_members_content" class="form-control" rows="3" required></textarea>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Annual Members Content <span style="color:red">*</span></label>
            <textarea name="annual_members_content" class="form-control" rows="3" required></textarea>
        </div>
    </div>

    <!-- Submit Buttons -->
    <div class="col-md-12 mt-3 text-right">
        <input type="submit" value="Save" class="btn btn-primary">

        <button type="button" class="btn btn-secondary"
                onclick="cancelAboutUsForm()">
            Cancel
        </button>
    </div>

</div>

<?php echo form_close(); ?>

<script>
function cancelAboutUsForm() {
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $("#aboutUsModal").modal("hide");
    }
}
</script>
