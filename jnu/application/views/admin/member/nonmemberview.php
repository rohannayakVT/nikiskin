<div class="content-wrapper">

    <section class="content-header">
        <h3 class="card-title non-member-title">
            <i class="fa fa-eye"></i> View Member
        </h3>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">

                <div class="row g-3">
                    <div class="text-left mb-4">
    <h5 class="mb-2">Profile Photo</h5> <!-- ✅ Title added -->
    <?php if(!empty($member['profile_photo'])): ?>
        <img src="<?= base_url('uploads/images/profile_photo/'.$member['profile_photo']); ?>" 
             alt="Profile Photo" 
             style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #ccc;">
    <?php else: ?>
        <img src="<?= base_url('assets/images/default.png'); ?>" 
             alt="No Photo" 
             style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #ccc;">
    <?php endif; ?>
</div>


                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label>Full Name</label>
                        <p class="form-control-plaintext"><?= $member['full_name']; ?></p>
                    </div>

                    <!-- Contact Number -->
                    <div class="col-md-6">
                        <label>Contact Number</label>
                        <p class="form-control-plaintext"><?= $member['contact_number']; ?></p>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <label>Email</label>
                        <p class="form-control-plaintext"><?= $member['email']; ?></p>
                    </div>

                    <!-- Membership Type -->
                    <div class="col-md-6">
                        <label>Membership Type</label>
                        <p class="form-control-plaintext">
                            <?= ucfirst($member['type']); ?>
                        </p>
                    </div>

                    <!-- Year of Joining -->
                    <div class="col-md-6">
                        <label>Year of Joining</label>
                        <p class="form-control-plaintext">
                            <?= $member['year_of_joining'] ?: '-'; ?>
                        </p>
                    </div>

                    <!-- School -->
                    <div class="col-md-6">
                        <label>School</label>
                        <p class="form-control-plaintext"><?= $member['school'] ?: '-'; ?></p>
                    </div>

                    <!-- Centre -->
                    <div class="col-md-6">
                        <label>Centre</label>
                        <p class="form-control-plaintext"><?= $member['centre'] ?: '-'; ?></p>
                    </div>

                    <!-- Year of Passing -->
                    <div class="col-md-6">
                        <label>Year of Passing</label>
                        <p class="form-control-plaintext"><?= $member['year_of_passing'] ?: '-'; ?></p>
                    </div>

                    <!-- Degree -->
                    <div class="col-md-6">
                        <label>Degree</label>
                        <p class="form-control-plaintext"><?= $member['degree'] ?: '-'; ?></p>
                    </div>

                    <!-- Deregistered Details -->
                    <div class="col-md-6">
                        <label>Deregistered Details</label>
                        <p class="form-control-plaintext"><?= $member['deregistered_details'] ?: '-'; ?></p>
                    </div>

                    <!-- Guide / Supervisor Engagement -->
                    <div class="col-md-6">
                        <label>Guide / Supervisor Engagement</label>
                        <p class="form-control-plaintext"><?= $member['guide_supervisor_engagement'] ?: '-'; ?></p>
                    </div>

                    <!-- Current Location -->
                    <div class="col-md-6">
                        <label>Current Location</label>
                        <p class="form-control-plaintext"><?= $member['current_location'] ?: '-'; ?></p>
                    </div>

                    <!-- Username -->
                    <div class="col-md-6">
                        <label>Username</label>
                        <p class="form-control-plaintext"><?= $member['username']; ?></p>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label>Password</label>
                        <p class="form-control-plaintext"><?= $member['password']; ?></p>
                    </div>

                    <!-- Created At -->
                    <div class="col-md-6">
                        <label>Created At</label>
                        <p class="form-control-plaintext"><?= $member['created_at']; ?></p>
                    </div>

                    <!-- Is Allowed -->
                    <div class="col-md-6">
                        <label>Is Allowed</label>
                        <p class="form-control-plaintext">
                            <?= ($member['is_allowed'] == 1) ? 'Yes' : 'No'; ?>
                        </p>
                    </div>

                </div>

                <div class="mt-4">
                    <a href="<?= base_url('admin/member/nonmember'); ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Non Members
                    </a>
                </div>

            </div>
        </div>
    </section>
</div>
