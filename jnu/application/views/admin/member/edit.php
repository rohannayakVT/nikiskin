<div class="content-wrapper">
    <!-- <section class="content-header">
        <h1><?= $title ?></h1>
    </section> -->
    <section class="content-header">
    <h3 class="card-title non-member-title">
          <i class="fa fa-pencil"></i> Edit Member


    </h3>
</section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">

                    <div class="row g-3">
                         <!-- Profile Photo + File Input -->
        <div class="col-12 d-flex align-items-center mb-4">
            <!-- Photo Preview -->
        
            <!-- Photo Preview -->
            <div class="me-3">
                <?php if(!empty($member['profile_photo'])): ?>
                    <img id="profilePreview" 
                         src="<?= base_url('uploads/images/profile_photo/'.$member['profile_photo']); ?>" 
                         alt="Profile Photo" 
                         style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #ccc;">
                <?php else: ?>
                    <img id="profilePreview" 
                         src="<?= base_url('uploads/images/noimg.jpg'); ?>" 
                         alt="No Photo" 
                         style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #ccc;">
                <?php endif; ?>
            </div>

            <!-- File Input -->
            <div>
                <label class="form-label">Choose Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*" onchange="previewProfile(event)">
            </div>
        </div><script>
function previewProfile(event) {
    const reader = new FileReader();
    reader.onload = function() {
        document.getElementById('profilePreview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
                        
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label>Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= $member['full_name'] ?>" required>
                        </div>

                        <!-- Contact Number -->
                        <div class="col-md-6">
                            <label>Contact Number</label>
                            <input type="text" name="contact_number" class="form-control" value="<?= $member['contact_number'] ?>" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $member['email'] ?>" required>
                        </div>
                        <!-- year of joining -->
                       <div class="col-md-6">
                            <label>Year of Joining</label>
                            <select name="year_of_joining" class="form-control" required>
                                <option value="">Select Year</option>
                                <?php for($y = 1990; $y <= date('Y'); $y++): ?>
                                    <option value="<?= $y; ?>" <?= ($member['year_of_joining']==$y)?'selected':''; ?>>
                                        <?= $y; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <!-- School -->
                        <div class="col-md-6">
                            <label>School</label>
                            <input type="text" name="school" class="form-control" value="<?= $member['school'] ?>">
                        </div>

                        <!-- Centre -->
                        <div class="col-md-6">
                            <label>Centre</label>
                            <input type="text" name="centre" class="form-control" value="<?= $member['centre'] ?>">
                        </div>

                        <!-- Year of Passing -->
                        <div class="col-md-6">
                            <label>Year of Passing</label>
                            <input type="number" name="year_of_passing" class="form-control" value="<?= $member['year_of_passing'] ?>">
                        </div>

                        <!-- Degree -->
                        <div class="col-md-6">
                            <label>Degree</label>
                            <select name="degree" class="form-control">
                                <option value="">Select Degree</option>
                                <option value="MA" <?= $member['degree']=='MA'?'selected':'' ?>>MA</option>
                                <option value="MPhil" <?= $member['degree']=='MPhil'?'selected':'' ?>>MPhil</option>
                                <option value="PhD" <?= $member['degree']=='PhD'?'selected':'' ?>>PhD</option>
                            </select>
                        </div>

                        <!-- Deregistered Details -->
                        <div class="col-md-6">
                            <label>Deregistered Details</label>
                            <input type="text" name="deregistered_details" class="form-control" value="<?= $member['deregistered_details'] ?>">
                        </div>

                        <!-- Guide/Supervisor Engagement -->
                        <div class="col-md-6">
                            <label>Guide/Supervisor Engagement</label>
                            <input type="text" name="guide_supervisor_engagement" class="form-control" value="<?= $member['guide_supervisor_engagement'] ?>">
                        </div>
                        <!-- Membership Type -->
                        <!--<div class="col-md-6">-->
                        <!--    <label>Membership Type</label>-->
                        <!--    <select name="type" class="form-control" required>-->
                        <!--        <option value="">Select Type</option>-->
                        <!--        <option value="life" <?= ($member['type']=='life')?'selected':''; ?>>Life</option>-->
                        <!--        <option value="annual" <?= ($member['type']=='annual')?'selected':''; ?>>Annual</option>-->
                        <!--    </select>-->
                        <!--</div>-->
                        <div class="col-md-6">
    <label>Membership Type</label>
    <select name="type" class="form-control" disabled>
        <option value="">Select Type</option>
        <option value="life" <?= ($member['type']=='life')?'selected':''; ?>>Life</option>
        <option value="annual" <?= ($member['type']=='annual')?'selected':''; ?>>Annual</option>
    </select>
</div>

                        <!-- Current Location -->
                        <div class="col-md-6">
                            <label>Current Location</label>
                            <input type="text" name="current_location" class="form-control" value="<?= $member['current_location'] ?>">
                        </div>

                        <!-- Username -->
                       <div class="col-md-6">
    <label>Username</label>
    <input type="text" name="username" class="form-control" value="<?= $member['username'] ?>" readonly>
</div>


                        <!-- Password -->
                      <div class="col-md-6">
    <label>Password</label>
    <input type="text" name="password" class="form-control" value="<?= $member['password'] ?>" required>
</div>

                     
                        <!-- <div class="col-md-6">
                            <label>Year of Joining</label>
                            <select name="year_of_joining" class="form-control" required>
                                <option value="">Select Year</option>
                                <?php for($y = 1990; $y <= date('Y'); $y++): ?>
                                    <option value="<?= $y; ?>" <?= ($member['year_of_joining']==$y)?'selected':''; ?>>
                                        <?= $y; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div> -->
                        <!-- Created At (readonly) -->
                        <div class="col-md-6">
                            <label>Created At</label>
                            <input type="text" class="form-control" value="<?= $member['created_at'] ?>" readonly>
                        </div>

                        <!-- Is Allowed -->
                        <div class="col-md-6">
                            <label>Is Allowed</label>
                            <select name="is_allowed" class="form-control">
                                <option value="0" <?= $member['is_allowed']==0?'selected':'' ?>>No</option>
                                <option value="1" <?= $member['is_allowed']==1?'selected':'' ?>>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update Member</button>
                        <a href="<?= base_url('admin/member/allmember') ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
