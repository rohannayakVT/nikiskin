<?php echo form_open(base_url('admin/team_projects/add_edit_team_projects'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="name" class="form-control" id="name" placeholder="" required value="<?=$row['name'];?>">
        </div>
    </div>
    </div>
    
    
    <!-- <div class="form-group">-->
    <!--    <label for="sid" class="col-md-5 control-label">Category<span style="color:red">*</span></label>-->

    <!--    <div class="col-md-12 ">-->
    <!--      <select name="category" class="form-control" required>-->
    <!--            <option value="">Select Category</option>-->

                  

    <!--              <option value="Domestic Project" <?=$row['category']=="Domestic Project"?"selected":"";?>>Domestic Project</option>-->

    <!--              <option value="International Project" <?=$row['category']=="International Project"?"selected":"";?>>International Project</option>-->

                 
    <!--          </select>-->
    <!--    </div>-->
    <!--</div>-->
    
    
   

    

    
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Description</label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <textarea name="description" class="form-control" id="description" placeholder=""><?=$row['description'];?></textarea>
        </div>
    </div>
    </div>
    
    
    
    

    
    <div class="col-md-12" >
        <label  for="exampleInputName1">Photo<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="photo" style="padding:0px;" onclick="Filevalidation()"  accept=".jpg,.jpeg,.png">
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
    
   