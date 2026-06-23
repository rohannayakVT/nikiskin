<?php echo form_open(base_url('admin/allpdf/add_edit_allpdf'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="id" value="<?=$id;?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>
    
 <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Category<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="category" class="form-control" required onchange="change_category(this.value)">
                <option value="">Select Category</option>
                  <option value="ANNUAL REPORT" <?=$row['category']=="ANNUAL REPORT"?"selected":"";?>>ANNUAL REPORT</option>
                  <option value="ACTIVITIES REPORT" <?=$row['category']=="ACTIVITIES REPORT"?"selected":"";?>>ACTIVITIES REPORT</option>
                  <option value="AUDIT REPORT" <?=$row['category']=="AUDIT REPORT"?"selected":"";?>>AUDIT REPORT</option>
                  <option value="IT RETURN" <?=$row['category']=="IT RETURN"?"selected":"";?>>IT RETURN</option>
                  <option value="OTHER CERTIFICATE" <?=$row['category']=="OTHER CERTIFICATE"?"selected":"";?>>OTHER CERTIFICATE</option>
                  <option value="TENDER / ADV" <?=$row['category']=="TENDER / ADV"?"selected":"";?>>TENDER / ADV</option>
                  
                  
              </select>
        </div>
    </div>
   
    
    <div class="col-md-12">
        <label  for="exampleInputName1">Document<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-12">
                <input type="file" class="formtextbox ext" id="Photo" name="document" style="padding:0px;"  <?=$id?'':'required';?>>
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
               

            </div>
        </div>
    </div>
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
