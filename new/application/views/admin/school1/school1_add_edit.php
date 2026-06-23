<?php echo form_open(base_url('admin/examination/add_edit_school1'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Information<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="information" class="form-control" id="information" placeholder="" required value="<?=$row['information'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Details<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="details" class="form-control" id="details" placeholder="" required value="<?=$row['details'];?>">
        </div>
    </div>
    </div>

    

    

    

    
   
    
   
    </div>
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
