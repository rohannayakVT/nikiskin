<div class="modal-header-custom" style="display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:1px solid #ddd; margin-bottom:15px;">
    <span class="modal-title-custom" style="font-size:20px; font-weight:bold;">Add Latest Event</span>
    <span class="modal-close-custom" style="font-size:24px; font-weight:bold; cursor:pointer;" onclick="closeEventModal()">×</span>
</div>
<?php echo form_open(base_url('admin/home/add_event'), 'class="form-horizontal" enctype="multipart/form-data"'); ?>

<div class="row">

    <!-- Event Date & Status side by side -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Event Date <span style="color:red">*</span></label>
            <input type="date" name="event_date" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Status <span style="color:red">*</span></label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
    </div>

    <!-- Title full width -->
    <div class="col-md-12">
        <div class="form-group">
            <label>Title <span style="color:red">*</span></label>
            <input type="text" name="title" class="form-control" required>
        </div>
    </div>

    <!-- Subtitle full width -->
    <div class="col-md-12">
        <div class="form-group">
            <label>Subtitle</label>
            <textarea name="subtitle" class="form-control"></textarea>
        </div>
    </div>

    <!-- Photo full width -->
    <div class="col-md-12">
        <div class="form-group">
            <label>Event Photo </label>
            <small class="form-text text-muted">Recommended size: 1024×683 pixels</small>

            <div style="position:relative;">
                <input type="file" name="photo" id="eventPhotoInput" class="form-control" required onchange="previewEventPhoto(this)">

                <!-- Cross icon to remove selected photo -->
                <span onclick="clearEventPhoto()" 
                      style="position:absolute; top:8px; right:10px; cursor:pointer; color:red; font-size:18px;">
                    ×
                </span>
            </div>

            <!-- Preview Image -->
            <br>
            <img id="eventPhotoPreview" src="" width="200" height="133" 
                 style="display:none; border:1px solid #ccc; padding:4px; object-fit:cover;">
        </div>

    <!-- Submit -->
    <div class="col-md-12 mt-3 text-right">
        <input type="submit" value="Save" class="btn btn-primary">

        <button type="button" class="btn btn-secondary"
                onclick="cancelEventForm()">
            Cancel
        </button>
    </div>

</div>

<?php echo form_close(); ?>

<script>
function cancelEventForm() {
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $("#eventModal").modal("hide");
    }
}

function closeEventModal() {
    $("#eventModal").modal("hide");
}

// Photo preview
function previewEventPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('eventPhotoPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Clear photo selection
function clearEventPhoto() {
    var fileInput = document.getElementById('eventPhotoInput');
    var img = document.getElementById('eventPhotoPreview');
    fileInput.value = '';
    img.src = '';
    img.style.display = 'none';
}
</script>
