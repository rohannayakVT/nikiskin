<?php echo form_open(base_url('admin/academics/add_edit_governing_body'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Name<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name" class="form-control" id="name" placeholder="" required value="<?=$row['name'];?>">
        </div>
    </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Designation<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="designation" class="form-control" id="designation" placeholder="" required value="<?=$row['designation'];?>">
        </div>
    </div>
    </div>
    
    
    
    
    
    
    

    
    <div class="col-md-12">
        <label  for="exampleInputName1">Photo<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="photo" style="padding:0px;" onclick="Filevalidation()" <?=$id?'':'required';?> accept=".jpg,.jpeg,.png">
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
