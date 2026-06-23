<?php echo form_open(base_url('admin/academics/add_edit_activity'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
        <label for="sid" class="col-md-5 control-label">Subject</label>

        <div class="col-md-12 ">
          <select name="subject" class="form-control">
                <option value="">Select Subject</option>
                  <option value="English" <?=$row['subject']=="English"?"selected":"";?>>English</option>
                  <option value="Education" <?=$row['subject']=="Education"?"selected":"";?>>Education</option>
                  <option value="ECONOMICS" <?=$row['subject']=="ECONOMICS"?"selected":"";?>>ECONOMICS</option>
                  <option value="History" <?=$row['subject']=="History"?"selected":"";?>>History</option>
                  <option value="MATHEMATICS" <?=$row['subject']=="MATHEMATICS"?"selected":"";?>>MATHEMATICS</option>
                  <option value="Political Science" <?=$row['subject']=="Political Science"?"selected":"";?>>Political Science</option>
                  <option value="Sanskrit" <?=$row['subject']=="Sanskrit"?"selected":"";?>>Sanskrit</option>
                  <option value="Odia" <?=$row['subject']=="Odia"?"selected":"";?>>Odia</option>
                  <option value="Sociology" <?=$row['subject']=="Sociology"?"selected":"";?>>Sociology</option>
                  <option value="Commerce" <?=$row['subject']=="Commerce"?"selected":"";?>>Commerce</option>
                  <option value="Anthropology" <?=$row['subject']=="Anthropology"?"selected":"";?>>Anthropology</option>
                  <option value="Computer Science" <?=$row['subject']=="Computer Science"?"selected":"";?>>Computer Science</option>
                  <option value="Physics" <?=$row['subject']=="Physics"?"selected":"";?>>Physics</option>
                  <option value="CHEMISTRY" <?=$row['subject']=="CHEMISTRY"?"selected":"";?>>CHEMISTRY</option>
                  <option value="Zoology" <?=$row['subject']=="Zoology"?"selected":"";?>>Zoology</option>
                   <option value="Botany" <?=$row['subject']=="Botany"?"selected":"";?>>Botany</option>
                  <option value="Geology" <?=$row['subject']=="Geology"?"selected":"";?>>Geology</option>
                  <option value="TEACHER EDUCATION" <?=$row['subject']=="TEACHER EDUCATION"?"selected":"";?>>TEACHER EDUCATION</option>
                  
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
              
