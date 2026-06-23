<style>
.form-control {
    width: 100%;
}
@media (min-width: 992px) {
    .modal-lg {
        max-width: 600px;
    }
}
</style>

<form id="editAboutUsForm" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $about['id']; ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
           value="<?= $this->security->get_csrf_hash(); ?>">

    <div class="row">

        <!-- Main Photo & Secondary Photo side by side -->
        <div class="col-md-6">
            <div class="form-group">
                <label>Main Photo</label>
                <input type="file" name="photo" class="form-control">
                <?php if(!empty($about['photo'])): ?>
                    <br>
                    <img src="<?= base_url($about['photo']); ?>" width="80">
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Secondary Photo</label>
                <input type="file" name="photo1" class="form-control">
                <?php if(!empty($about['photo1'])): ?>
                    <br>
                    <img src="<?= base_url($about['photo1']); ?>" width="80">
                <?php endif; ?>
            </div>
        </div>

        <!-- Experience Year & Title side by side -->
        <div class="col-md-6">
            <div class="form-group">
                <label>Experience Year</label>
                <input type="number" name="exp_year" class="form-control"
                       value="<?= $about['exp_year']; ?>" min="0">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="<?= $about['title']; ?>" required>
            </div>
        </div>

        <!-- Subtitle full width -->
        <div class="col-md-12">
            <div class="form-group">
                <label>Subtitle</label>
                <textarea name="subtitle" class="form-control"><?= $about['subtitle']; ?></textarea>
            </div>
        </div>

        <!-- Description full width -->
        <div class="col-md-12">
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"><?= $about['description']; ?></textarea>
            </div>
        </div>

        <!-- Life Members Exp & Life Members Content side by side -->
        <div class="col-md-6">
            <div class="form-group">
                <label>Life Members Exp</label>
                <input type="text" name="life_members_exp" class="form-control"
                       value="<?= $about['life_members_exp']; ?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Life Members Content</label>
                <textarea name="life_members_content" class="form-control" rows="3"><?= $about['life_members_content']; ?></textarea>
            </div>
        </div>

        <!-- Annual Members Exp & Annual Members Content side by side -->
        <div class="col-md-6">
            <div class="form-group">
                <label>Annual Members Exp</label>
                <input type="text" name="annual_members_exp" class="form-control"
                       value="<?= $about['annual_members_exp']; ?>">
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Annual Members Content</label>
                <textarea name="annual_members_content" class="form-control" rows="3"><?= $about['annual_members_content']; ?></textarea>
            </div>
        </div>

    </div>

    <div class="text-right mt-3">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save"></i> Update
        </button>

        <button type="button" class="btn btn-secondary"
                onclick="cancelEditAboutUs()">
            Cancel
        </button>
    </div>

</form>

<script>
$("#editAboutUsForm").submit(function(e){
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/about_jnu/update'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(response){
            // Close the modal
            $("#aboutUsModal").modal("hide");

            // Reload DataTable so updated data appears instantly
            table.ajax.reload(null, false); // false = stay on current page
        },
        error: function(xhr, status, error){
            alert("Something went wrong! Please try again.");
            console.log(xhr.responseText);
        }
    });
});

</script>
