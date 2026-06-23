<style>
    .form-control {
        width: 145%;
    }
    @media (min-width: 992px) {
        .modal-lg {
            max-width: 600px;
        }
    }
    </style>
<style>
.form-control {
    width: 145%;
}
@media (min-width: 992px) {
    .modal-lg {
        max-width: 600px;
    }
}
/* Modal header style */
.modal-header-custom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 10px;
    border-bottom: 1px solid #ddd;
    margin-bottom: 15px;
}
.modal-title-custom {
    font-size: 20px;
    font-weight: bold;
}
.modal-close-custom {
    font-size: 24px;
    font-weight: bold;
    cursor: pointer;
    color: #333;
}
</style>

<!-- Modal Header with Title and Close -->
<div class="modal-header-custom">
    <span class="modal-title-custom">Edit Team Member</span>
    <span class="modal-close-custom" onclick="closeEditTeamModal()">×</span>
</div>


<form id="editTeamForm" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $team['id']; ?>">
<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
       value="<?= $this->security->get_csrf_hash(); ?>">

<div class="row">

    <!-- Name -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name"
                   value="<?= $team['name']; ?>"
                   class="form-control" required>
        </div>
    </div>

    <!-- Designation -->
    <div class="col-md-8">
        <div class="form-group">
            <label>Designation</label>
            <input type="text" name="designation"
                   value="<?= $team['designation']; ?>"
                   class="form-control" required>
        </div>
    </div>

    <!-- Photo -->
    <!--<div class="col-md-8">-->
    <!--    <div class="form-group">-->
    <!--        <label>Photo</label>-->
    <!--        <input type="file" name="photo" class="form-control">-->

    <!--        <?php if(!empty($team['photo'])): ?>-->
    <!--            <br>-->
    <!--            <img src="<?= base_url($team['photo']); ?>" width="80">-->
    <!--        <?php endif; ?>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="col-md-8">
    <div class="form-group">
        <label>Photo</label>
            <small class="form-text text-muted">Recommended size: 300×270 pixels</small>

        <!--<input type="file" name="photo" class="form-control">-->
        <input type="file" name="photo" class="form-control" id="photoInput" onchange="previewNewPhoto(this)">


        <?php if(!empty($team['photo'])): ?>
            <br>
            <div class="photo-wrapper" style="position:relative; display:inline-block;">
                
                <img src="<?= base_url($team['photo']); ?>" width="80" id="teamPhoto">

                <!-- Cross Button -->
                <span class="remove-photo" onclick="removePhoto()" 
                      style="position:absolute; top:-8px; right:-8px; 
                             background:red; color:#fff; 
                             border-radius:50%; width:20px; height:20px; 
                             text-align:center; cursor:pointer; font-size:14px;">
                    ×
                </span>

            </div>

            <!-- Hidden field to tell backend -->
            <input type="hidden" name="remove_photo" id="remove_photo" value="0">
        <?php endif; ?>
    </div>
</div>


</div>

<div class="text-right">
    <button type="submit" class="btn btn-primary">
        <i class="fa fa-save"></i> Update
    </button>

    <button type="button" class="btn btn-secondary"
            onclick="cancelEditTeam()">
        Cancel
    </button>
</div>

</form>

<script>
$("#editTeamForm").submit(function(e){
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/home/update_team'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(response){
            $("#teamModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});

function cancelEditTeam() {
    if (confirm("Are you sure you want to cancel? Unsaved changes will be lost.")) {
        $("#teamModal").modal("hide");
    }
}
</script>
<script>
function removePhoto() {
    document.getElementById('teamPhoto').style.display = 'none';
    document.querySelector('.remove-photo').style.display = 'none';
    document.getElementById('remove_photo').value = '1';
}
</script>
<script>
function previewNewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('teamPhoto').src = e.target.result;
            document.getElementById('teamPhoto').style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);

        // If user selects new photo, cancel remove flag
        let removeField = document.getElementById('remove_photo');
        if (removeField) removeField.value = '0';
    }
}
</script>
<script>
$("#editTeamForm").submit(function(e){
    e.preventDefault();

    var formData = new FormData(this);

    $.ajax({
        url: "<?= base_url('admin/home/update_team'); ?>",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success:function(response){
            $("#teamModal").modal("hide");
            $('#na_datatable').DataTable().ajax.reload();
        }
    });
});

function cancelEditTeam() {
    if (confirm("Are you sure you want to cancel? Unsaved changes will be lost.")) {
        $("#teamModal").modal("hide");
    }
}

function closeEditTeamModal() {
    $("#teamModal").modal("hide");
}

function removePhoto() {
    document.getElementById('teamPhoto').style.display = 'none';
    document.querySelector('.remove-photo').style.display = 'none';
    document.getElementById('remove_photo').value = '1';
}

function previewNewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('teamPhoto').src = e.target.result;
            document.getElementById('teamPhoto').style.display = 'block';
        };

        reader.readAsDataURL(input.files[0]);

        // If user selects new photo, cancel remove flag
        let removeField = document.getElementById('remove_photo');
        if (removeField) removeField.value = '0';
    }
}
</script>
