<!-- Modal Header with Title and Close -->
<div class="modal-header-custom" style="display:flex; justify-content:space-between; align-items:center; padding-bottom:10px; border-bottom:1px solid #ddd; margin-bottom:15px;">
    <span class="modal-title-custom" style="font-size:20px; font-weight:bold;">Add Testimonial</span>
    <span class="modal-close-custom" style="font-size:24px; font-weight:bold; cursor:pointer;" onclick="closeTestimonialModal()">×</span>
</div>
<?php echo form_open(base_url('admin/home/add_testimonial'), 'class="form-horizontal" enctype="multipart/form-data"'); ?>

<div class="row">

    <!-- Name & Designation side by side -->
    <div class="col-md-6">
        <div class="form-group">
            <label>Name <span style="color:red">*</span></label>
            <input type="text" name="name" class="form-control" required>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Designation <span style="color:red">*</span></label>
            <input type="text" name="designation" class="form-control" required>
        </div>
    </div>

    <!-- Description full width -->
    <!--<div class="col-md-12">-->
    <!--    <div class="form-group">-->
    <!--        <label>Description<span style="color:red">*</span></label>-->
    <!--        <textarea name="description" class="form-control" required></textarea>-->
    <!--    </div>-->
    <!--</div>-->
<div class="col-md-12">
    <div class="form-group">
        <label>Description <span style="color:red">*</span></label>
        <textarea name="description" id="description" class="form-control" required></textarea>
        <small id="descError" style="color:red; display:none;">
            Description must not exceed 20 words.
        </small>
    </div>
</div>

    <!-- Rating & Status side by side -->
    <div class="col-md-6">
    <div class="form-group">
        <label>Rating <span style="color:red">*</span></label><br>

        <input type="hidden" name="rating" id="rating" value="0">

        <i class="fa fa-star rating-star" data-value="1"></i>
        <i class="fa fa-star rating-star" data-value="2"></i>
        <i class="fa fa-star rating-star" data-value="3"></i>
        <i class="fa fa-star rating-star" data-value="4"></i>
        <i class="fa fa-star rating-star" data-value="5"></i>
    </div>
</div>

<style>
.rating-star{
    font-size: 22px;
    color: #ccc;
    cursor: pointer;
}
.rating-star.active{
    color: #f1c40f;
}
</style>

<script>
$('.rating-star').on('click', function () {
    let rating = $(this).data('value');
    $('#rating').val(rating);

    $('.rating-star').removeClass('active');
    $('.rating-star').each(function () {
        if ($(this).data('value') <= rating) {
            $(this).addClass('active');
        }
    });
});
</script>


    <div class="col-md-6">
        <div class="form-group">
            <label>Status<span style="color:red">*</span></label>
            <select name="status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
    </div>

    <!-- Photo full width -->
    <!--<div class="col-md-12">-->
    <!--    <div class="form-group">-->
    <!--        <label>Photo</label>-->
    <!--        <input type="file" name="photo" class="form-control" required>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="col-md-12">
        <div class="form-group">
            <label>Photo <span style="text-muted">(Recommended size: 80×80 pixels)</span></label>

            <div style="position:relative;">
                <input type="file" name="photo" id="photoInput" class="form-control" required onchange="previewPhoto(this)">

                <!-- Cross icon to remove selected photo -->
                <span onclick="clearPhoto()" 
                      style="position:absolute; top:8px; right:10px; cursor:pointer; color:red; font-size:18px;">
                    ×
                </span>
            </div>

            <!-- Preview Image -->
            <br>
            <img id="photoPreview" src="" width="80" height="80" style="display:none; border:1px solid #ccc; padding:4px; object-fit:cover;">
        </div>
    </div>


    <!-- Submit -->
    <div class="col-md-12 mt-3 text-right">
        <input type="submit" value="Save" class="btn btn-primary">

        <button type="button" class="btn btn-secondary"
                onclick="cancelTestimonialForm()">
            Cancel
        </button>
    </div>

</div>

<?php echo form_close(); ?>

<script>
function cancelTestimonialForm() {
    if (confirm("Are you sure you want to cancel? Unsaved data will be lost.")) {
        $("#testimonialModal").modal("hide");
    }
}

function closeTestimonialModal() {
    $("#testimonialModal").modal("hide");
}

// Photo preview
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('photoPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Clear photo selection
function clearPhoto() {
    var fileInput = document.getElementById('photoInput');
    var img = document.getElementById('photoPreview');
    fileInput.value = '';
    img.src = '';
    img.style.display = 'none';
}

// Star rating
$('.rating-star').on('click', function () {
    let rating = $(this).data('value');
    $('#rating').val(rating);

    $('.rating-star').removeClass('active');
    $('.rating-star').each(function () {
        if ($(this).data('value') <= rating) {
            $(this).addClass('active');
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
$('#description').on('input', function () {
    let words = wordCount($(this).val());

    if (words > 20) {
        $('#descError').show();
    } else {
        $('#descError').hide();
    }
});

// Stop form submit if >20 words
$('form').on('submit', function (e) {
    let words = wordCount($('#description').val());

    if (words > 20) {
        e.preventDefault(); // stop submit
        $('#descError').show();
        $('#description').focus();
    }
});
</script>

