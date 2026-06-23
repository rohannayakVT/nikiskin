<?php echo form_open(base_url('admin/job_work/add_edit_job_work'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
                  <option value="Job Work" <?=$row['category']=="Job Work"?"selected":"";?>>Job Work</option>
                  <option value="Party Name" <?=$row['category']=="Party Name"?"selected":"";?>>Party Name</option>
                  
                  
              </select>
        </div>
    </div>
    <div class="form-group subcategory">
        <label for="sid" class="col-md-5 control-label">Sub category</label>

        <div class="col-md-12 ">
          <select name="sub_category" class="form-control" id="sub_category">
                  <?php
                  if($id){
                  ?>
                <option value="">Select Sub category</option>
               <?php } if($row['category']=="Party Name") { ?>   
               <option value="SALE -SUPPLY & TRANSPORTATION"<?=$row['sub_category']=="SALE -SUPPLY & TRANSPORTATION"?"selected":"";?> >SALE -SUPPLY & TRANSPORTATION</option>
               
               <option value="OUR IRON ORE FINES
INTERNATIONAL BUYER" <?=$row['sub_category']=="OUR IRON ORE FINES
INTERNATIONAL BUYER"?"selected":"";?>>OUR IRON ORE FINES
INTERNATIONAL BUYER</option>
               
              
    	        
    	        
               <?php } ?>
              </select>
        </div>
    </div>
    
    
    
    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
