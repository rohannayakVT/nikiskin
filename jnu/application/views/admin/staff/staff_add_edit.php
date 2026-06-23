<?php echo form_open(base_url('admin/academics/add_edit_staff'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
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
    
 <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Department<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="department" class="form-control" required>
                <option value="">Select Department</option>
                  <option value="Science" <?=$row['department']=="Science"?"selected":"";?>>Science</option>
              </select>
        </div>
    </div>
    
    
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Subject</label>

        <div class="col-md-12 ">
          <select name="subject" class="form-control">
                <option value="">Select Subject</option>
                  <option value="Botany" <?=$row['subject']=="Botany"?"selected":"";?>>Botany</option>
                  <option value="Chemistry" <?=$row['subject']=="Chemistry"?"selected":"";?>>Chemistry</option>
                  <option value="Mathematics" <?=$row['subject']=="Mathematics"?"selected":"";?>>Mathematics</option>
                  <option value="Physics" <?=$row['subject']=="Physics"?"selected":"";?>>Physics</option>
                  <option value="Zoology" <?=$row['subject']=="Zoology"?"selected":"";?>>Zoology</option>
              </select>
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
    
    <div class="col-md-12">
        <label  for="exampleInputName1">Document<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;"  <?=$id?'':'required';?> accept=".pdf">
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
