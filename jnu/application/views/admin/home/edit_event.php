<style>
.form-control {
    width: 145%;   /* 145% breaks layout, better 100% */
}
@media (min-width: 992px) {
    .modal-lg {
        max-width: 600px;
    }
}
.photo-wrapper {
    position: relative;
    display: inline-block;
}
.photo-remove {
    position: absolute;
    top: -8px;
    right: -8px;
    background: red;
    color: #fff;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    text-align: center;
    line-height: 20px;
    cursor: pointer;
    font-size: 14px;
}
</style>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; border-bottom:1px solid #ddd; padding-bottom:8px;">
    <h4 style="margin:0; font-weight:600;">Edit Latest Event</h4>
    <span style="font-size:22px; cursor:pointer;" onclick="closeEditEvent()">×</span>
</div>
<form id="editEventForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $event['id']; ?>">
<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
       value="<?= $this->security->get_csrf_hash(); ?>">

<div class="row">

    <!-- Event Date -->
  <div class="row g-3">

    <!-- Event Date -->
    <div class="col-md-4">
        <div class="form-group">
            <label>Event Date</label>
           <input type="date" name="event_date"
       value="<?= date('Y-m-d', strtotime($event['event_date'])); ?>"
       class="form-control" required>

        </div>
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <div class="form-group" style="margin-left: 102px;">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="1" <?= ($event['status']==1)?'selected':''; ?>>Active</option>
                <option value="0" <?= ($event['status']==0)?'selected':''; ?>>Inactive</option>
            </select>
        </div>
    </div>

</div>



    <!-- Title -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title"
                   value="<?= $event['title']; ?>"
                   class="form-control" required>
        </div>
    </div>

    <!-- Subtitle -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Subtitle</label>
            <textarea name="subtitle"
                      class="form-control"><?= $event['subtitle']; ?></textarea>
        </div>
    </div>

    <!-- Status -->
    <!--<div class="col-md-8">-->
    <!--    <div class="form-group">-->
    <!--        <label>Status</label>-->
    <!--        <select name="status" class="form-control">-->
    <!--            <option value="1" <?= ($event['status']==1)?'selected':''; ?>>Active</option>-->
    <!--            <option value="0" <?= ($event['status']==0)?'selected':''; ?>>Inactive</option>-->
    <!--        </select>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Photo -->
    <div class="col-md-12">
    <div class="form-group">
        <label>Photo</label>
        <small class="form-text text-muted">
            Recommended size: 1024 × 683 pixels
        </small>

        <input type="file" name="photo" id="editEventPhotoInput"
               class="form-control" style="width: 82%;" onchange="previewEditEventPhoto(this)">

        <br>

        <!-- Existing Photo -->
        <?php if(!empty($event['photo'])): ?>
        <div class="photo-wrapper" id="oldPhotoWrapper">
            <img src="<?= base_url($event['photo']); ?>" 
                 id="oldEventPhoto"
                 width="120"
                 style="border:1px solid #ccc; padding:3px;">
            <span class="photo-remove" onclick="removeOldPhoto()">×</span>
        </div>
        <?php endif; ?>

        <!-- New Preview -->
        <div class="photo-wrapper" id="newPhotoWrapper" style="display:none;">
            <img id="newEventPhotoPreview" width="120"
                 style="border:1px solid #ccc; padding:3px;">
            <span class="photo-remove" onclick="clearNewPhoto()">×</span>
        </div>
    </div>
</div>

</div>

<div class="text-right">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Update
    </button>

    <button type="button" class="btn btn-secondary"
            onclick="cancelEditEvent()">
        Cancel
    </button>
</div>

</form>


<script>
$("#editEventForm").submit(function(e){
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/home/update_event'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(response){
            $("#eventModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});

function cancelEditEvent() {
    if (confirm("Are you sure you want to cancel? Unsaved changes will be lost.")) {
        $("#eventModal").modal("hide");
    }
}

function closeEditEvent(){
    $("#eventModal").modal("hide");
}

// Preview new photo instantly
function previewEditEventPhoto(input){
    if(input.files && input.files[0]){
        var reader = new FileReader();
        reader.onload = function(e){
            $("#newEventPhotoPreview").attr("src", e.target.result);
            $("#newPhotoWrapper").show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Remove old photo view only
function removeOldPhoto(){
    $("#oldPhotoWrapper").hide();
}

// Clear newly selected photo
function clearNewPhoto(){
    $("#editEventPhotoInput").val('');
    $("#newPhotoWrapper").hide();
}
</script>
