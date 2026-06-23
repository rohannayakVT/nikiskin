
<style>
.form-control {
    width: 145%;
}
@media (min-width: 992px) {
    .modal-lg {
        max-width: 600px;
    }
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 10px;
    border-bottom: 1px solid #ddd;
}
.modal-title {
    font-size: 20px;
    font-weight: bold;
    margin-left: -15px;
}
.modal-close {
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
    color: #333;
}
</style>

<!-- Add Team Member Form -->
<div class="modal-header">
    <span class="modal-title">Add Team Member</span>
    <span class="modal-close" onclick="closeTeamModal()">×</span>
</div>
<?php echo form_open(base_url('admin/home/add_team'), 'class="form-horizontal" enctype="multipart/form-data"'); ?>

<div class="row">

    <!-- Name -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Name <span style="color:red">*</span></label>
            <input type="text" name="name" class="form-control" required>
        </div>
    </div>

    <!-- Designation -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Designation <span style="color:red">*</span></label>
            <input type="text" name="designation" class="form-control" required>
        </div>
    </div>

   

    <!--</div>-->
    <div class="form-group">
    <label>Photo <span style="color:red">*</span></label>
    <small class="form-text text-muted">Recommended size: 300×270 pixels</small>

    <div style="position:relative;">
        <input type="file" name="photo" id="photoInput"
               class="form-control" style="width: 90%;" required
               onchange="previewPhoto(this)">

        <!-- Cross Icon -->
        <span onclick="clearFile()" 
              style="position:absolute; top:8px; right:10px; 
                     cursor:pointer; color:red; font-size:18px;">
            ×
        </span>
    </div>

    <!-- Preview Image -->
    <br>
    <img id="photoPreview" src="" width="100" style="display:none; border:1px solid #ccc; padding:4px;">
</div>

</div>


    <!-- Buttons -->
    <div class="col-md-8 mt-3">
        <button type="submit" class="btn btn-primary">
            Save
        </button>

        <button type="button" class="btn btn-secondary"
                onclick="cancelTeamForm()">
            Cancel
        </button>
    </div>

</div>

<?php echo form_close(); ?>

<script>
function cancelTeamForm() {
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $('#teamModal').modal('hide'); // close modal
    }
}
</script>
<script>
function clearFile() {
    const fileInput = document.getElementById('photoInput');
    fileInput.value = '';   // remove selected file
}
</script>
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            var img = document.getElementById('photoPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);
    }
}

function clearFile() {
    var fileInput = document.getElementById('photoInput');
    var img = document.getElementById('photoPreview');

    fileInput.value = '';
    img.src = '';
    img.style.display = 'none';
}
</script>
<script>
function cancelTeamForm() {
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $('#teamModal').modal('hide'); // close modal
    }
}

// Close modal when clicking the top ×
function closeTeamModal() {
    $('#teamModal').modal('hide');
}

// Preview selected photo
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('photoPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Clear selected file and hide preview
function clearFile() {
    var fileInput = document.getElementById('photoInput');
    var img = document.getElementById('photoPreview');
    fileInput.value = '';
    img.src = '';
    img.style.display = 'none';
}
</script>

