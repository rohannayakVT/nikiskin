  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="card card-default">
        <div class="card-header">
          <div class="d-inline-block">
              <h3 class="card-title"> <i class="fa fa-pencil"></i>
              &nbsp; <?= trans('edit_shelf') ?> </h3>
          </div>
          <div class="d-inline-block float-right">
            <a href="<?= base_url('admin/shelf'); ?>" class="btn btn-success"><i class="fa fa-list"></i> <?= trans('shelf_list') ?></a>
            <a href="<?= base_url('admin/shelf/add'); ?>" class="btn btn-success"><i class="fa fa-plus"></i> <?= trans('add_new_shelf') ?></a>
          </div>
        </div>
        <div class="card-body">
   
           <!-- For Messages -->
            <?php $this->load->view('admin/includes/_messages.php') ?>
           
            <?php echo form_open(base_url('admin/shelf/edit/'.$shelf['id']), 'class="form-horizontal"' )?> 
			 <div class="form-group">
                <label for="shelf_name" class="col-md-2 control-label"><?= trans('shelf_name') ?></label>

                <div class="col-md-12">
                 <select class="form-control" required name="rid">
                      <option value=""><?= trans('select_rack') ?></option>
                        <?php $query=$this->db->get('ci_rack');
						foreach($query->result() as $row):
						if($row->id == $shelf['id']):
						?>
						 <option value="<?= $row->id; ?>" selected> <?= $row->rack_name; ?> </option>
                    <?php else: ?>
                          <option value="<?= $row->id; ?>"><?= ucwords($row->rack_name); ?></option>
                        <?php endif; endforeach; ?>
                        </select>
                      </div>
              </div>
               <div class="form-group">
                <label for="shelf_name" class="col-md-2 control-label"><?= trans('shelf_name') ?></label>

                <div class="col-md-12">
                  <input type="text" name="shelf_name" value="<?= $shelf['shelf_name']; ?>" class="form-control" id="shelf_name" placeholder="">
                </div>
              </div>
			  
			    <div class="form-group">
                <label for="shelf_name" class="col-md-2 control-label"><?= trans('book_remarks') ?></label>

                <div class="col-md-12">
                  <input type="text" name="reamarks" class="form-control" id="reamarks" placeholder="" value="<?= $shelf['reamarks']; ?>">
                </div>
              </div>

            
              <div class="form-group">
                <div class="col-md-12">
                  <input type="submit" name="submit" value="<?= trans('update_shelf') ?>" class="btn btn-primary pull-right">
                </div>
              </div>
            <?php echo form_close(); ?>
        </div>
          <!-- /.box-body -->
      </div>  
    </section> 
  </div>