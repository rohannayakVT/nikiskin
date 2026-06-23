<style>
.greeting-box {
  background: linear-gradient(135deg, #11998e, #38ef7d);
  padding: 20px 30px;
  border-radius: 15px;
  color: white;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.greeting-box h1 { margin: 0; font-weight: 700; }
.greeting-box p { margin: 0; opacity: 0.9; }

.dashboard-top {
  background: #ffffff;
  padding: 20px;
  border-radius: 15px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  margin-top: -30px;
}

.custom-card {
  background: #ffffff;
  border-radius: 16px;
  padding: 20px 15px;
  text-align: center;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  height: 100%;
}
.custom-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 35px rgba(0,0,0,0.15);
}

.icon-circle {
  width: 60px;
  height: 60px;
  line-height: 60px;
  border-radius: 50%;
  margin: 0 auto 10px;
  color: #fff;
  font-size: 24px;
}

.card-value {
  font-size: 30px;
  font-weight: 700;
  margin: 8px 0 4px;
  color: #222;
}

.card-title {
  font-size: 16px;
  color: #666;
  margin: 0;
}

.card-link {
  text-decoration: none;
  color: inherit;
  display: block;
}
.card-link:hover {
  text-decoration: none;
  color: inherit;
}

@media (max-width: 768px) {
  .icon-circle {
    width: 50px;
    height: 50px;
    line-height: 50px;
    font-size: 20px;
  }
  .card-value { font-size: 24px; }
}
</style>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <?php
      date_default_timezone_set("Asia/Kolkata");
      $hour = date("H");

      if ($hour >= 5 && $hour < 12)      $greeting = "Good Morning Admin";
      elseif ($hour >= 12 && $hour < 15) $greeting = "Good Afternoon Admin";
      elseif ($hour >= 15 && $hour < 18) $greeting = "Good Evening Admin";
      else                               $greeting = "Good Night Admin";
      ?>

      <div class="greeting-box d-flex justify-content-between align-items-center mb-3">
        <div>
          <h1><?= $greeting; ?></h1>
          <p>Welcome back to your dashboard</p>
        </div>
        <img src="<?= base_url('uploads/images/logo.png'); ?>" style="height:80px;">
      </div>
    </div>
  </div>

  <section class="content py-3">
    <div class="container-fluid">

        <!-- <div class="dashboard-top d-flex justify-content-between align-items-center mb-4">
          <div>
            <h3 class="mb-0 fw-bold">Alumni Association of JNU, Odisha</h3>
            <small class="text-muted">Admin Control Panel</small>
          </div>
          <div>
            <button class="btn btn-danger me-2"
              onclick="location.href='<?= base_url('admin/about_jnu/about_us') ?>'">
              About Us
            </button>
            <button class="btn btn-success"
              onclick="location.href='<?= base_url('admin/member/allmember') ?>'">
              View Member
            </button>
          </div>
        </div> -->

      <?php
      $cards = [
        [
          "icon"  => "<i class='fa fa-users'></i>",
          "color" => "#28a745",
          "value" => $member_count,
          "title" => "Member List",
          "url"   => base_url('admin/member/allmember')
        ],
        [
          "icon"  => "<i class='fa fa-star'></i>",
          "color" => "#ffc107",
          "value" => $life_member_count,
          "title" => "Life Member List",
          "url"   => base_url('admin/member/lifemember')
        ],
        [
          "icon"  => "<i class='fa fa-calendar'></i>",
          "color" => "#28a745",
          "value" => $annual_member_count,
          "title" => "Annual Member List",
          "url"   => base_url('admin/member/annualmember')
        ],
        [
          "icon"  => "<i class='fa fa-user-times'></i>",
          "color" => "#ffc107",
          "value" => $non_member_count,
          "title" => "Non Member List",
          "url"   => base_url('admin/member/nonmember')
        ],

         [
          "icon"  => "<i class='fa fa-comment'></i>",
          "color" => "#1fb788",
          "value" => $testimonial_count,
          "title" => "Testimonial",
          "url"   => base_url('admin/home/testimonial')
        ],

          [
            "icon"  => "<i class='fa fa-picture-o'></i>",
            "color" => "#007bff",
            "value" => $gallery_count,
            "title" => "Gallery",
            "url"   => base_url('admin/gallery')
          ],
          [
           "icon"  => "<i class='fa fa-file-pdf-o'></i>",
            "color" => "#03172b",
            "value" => $souvenir_count,
            "title" => "Souvenir",
            "url"   => base_url('admin/souvenir')
          ],
          [
            "icon" => "<i class='fa fa-envelope'></i>",
            "color" => "#2b0303",
            "value" => $contact_count,
            "title" => "Contact",
            "url"   => base_url('admin/contact')
          ],
      ];
      ?>

      <div class="row">
        <?php foreach($cards as $c): ?>
          <div class="col-md-3 col-sm-6 mb-4">

            <a href="<?= $c['url']; ?>" class="card-link">
              <div class="custom-card">
                <div class="icon-circle" style="background: <?= $c['color']; ?>;">
                  <?= $c['icon']; ?>
                </div>
                <h2 class="card-value"><?= $c['value']; ?></h2>
                <p class="card-title"><?= $c['title']; ?></p>
              </div>
            </a>

          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>
</div>
