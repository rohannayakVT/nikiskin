<?php echo form_open(base_url('admin/photo/add_edit_photo'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
        <label for="sid" class="col-md-5 control-label">Category<span style="color:red"></span></label>

        <div class="col-md-12 ">
          <select name="category" class="form-control" >
                <option value="">Select Tab</option>
                  
                  <option value="campus" <?=$row['category']=="campus"?"selected":"";?>>College Campus</option>
                  <option value="activities" <?=$row['category']=="activities"?"selected":"";?>>Activities</option>
              </select>
        </div>
    </div>
    
    
    <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Type<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="type" class="form-control" required onchange="select_type(this.value)">
                <option value="">Select type</option>
                  <option value="Photo" >Photo</option>
                  <option value="Video" >Video</option>
              </select>
        </div>
    </div>
    
    
      <div class="col-md-12 videosec" style="display:none;">
    <label  for="exampleInputName1">Youtube embeded URL<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="video" class="form-control" id="video" placeholder=""  value="<?=$row['video'];?>">
        </div>
    </div>
    </div>

    
    <div class="col-md-12 photosec"  style="display:none;">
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
              
<script>
    function select_type(val){
        if(val=="Photo"){
            $('.photosec').show();
            $('.videosec').hide();
        } else{
            $('.photosec').hide();
            $('.videosec').show();
        }
    }
</script>