<?php echo form_open(base_url('admin/notice/add_edit_notice'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
        <label for="sid" class="col-md-5 control-label">Type<span style="color:red"></span></label>

        <div class="col-md-12 ">
          <select name="category" class="form-control" >
                <option value="">Select Section</option>
                  
                  <option value="header" <?=$row['category']=="header"?"selected":"";?>>Header Section</option>
                  <option value="body" <?=$row['category']=="body"?"selected":"";?>>Body Section</option>
              </select>
        </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Date<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="date" name="date" class="form-control" id="date" placeholder="" required value="<?=$row['date'];?>">
        </div>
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
              
