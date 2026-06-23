<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php
// Function to display and immediately remove flashdata
function show_flash($type) {
    $ci =& get_instance();
    if ($ci->session->flashdata($type)) {
        $msg = $ci->session->flashdata($type);
        // Remove it so it won't appear again
        $ci->session->unset_userdata($type);
        return $msg;
    }
    return false;
}
?>

<!-- Error messages -->
<?php if($msg = show_flash('errors')): ?>
  <div class="alert alert-danger flash-message">
    <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>
    <?= $msg ?>
  </div>
<?php endif; ?>

<?php if($msg = show_flash('error')): ?>
  <div class="m-b-15 flash-message">
      <div class="alert alert-danger alert-dismissable">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
          <p><i class="icon fa fa-times"></i> <?= $msg ?></p>
      </div>
  </div>
<?php endif; ?>

<?php if($msg = show_flash('success')): ?>
  <div class="m-b-15 flash-message">
      <div class="alert alert-success alert-dismissable">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
          <p><i class="icon fa fa-check"></i> <?= $msg ?></p>
      </div>
  </div>
<?php endif; ?>

<script>
  // Hide flash messages after 10 seconds
  setTimeout(function() {
      const messages = document.querySelectorAll('.flash-message');
      messages.forEach(function(msg){
          msg.style.transition = "opacity 0.5s";
          msg.style.opacity = 0;
          setTimeout(function(){ msg.remove(); }, 500);
      });
  }, 10000);
</script>

