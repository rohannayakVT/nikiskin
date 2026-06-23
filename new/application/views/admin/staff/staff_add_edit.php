<?php echo form_open(base_url('admin/staff/add_edit_staff'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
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
    <label  for="exampleInputName1">Qualification<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="qualification" class="form-control" id="qualification" placeholder="" required value="<?=$row['qualification'];?>">
        </div>
    </div>
    </div>

    <div class="col-md-12">
    <label  for="exampleInputName1">Professional<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="professional" class="form-control" id="professional" placeholder="" required value="<?=$row['professional'];?>">
        </div>
    </div>
    </div>

     <div class="col-md-12">
    <label  for="exampleInputName1">Subject<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="subject" class="form-control" id="subject" placeholder="" required value="<?=$row['subject'];?>">
        </div>
    </div>
    </div>
    
 <!-- <div class="form-group">
        <label for="sid" class="col-md-5 control-label">Page<span style="color:red">*</span></label>

        <div class="col-md-12 ">
          <select name="page" class="form-control" required>
                <option value="">Select Page</option>
                  <option value="Admission" <?=$row['page']=="Admission"?"selected":"";?>>Admission</option>
                  <option value="College Development Commitee" <?=$row['page']=="College Development Commitee"?"selected":"";?>>College Development Commitee</option>
                  <option value="Examination Committee" <?=$row['page']=="Examination Committee"?"selected":"";?>>Examination Committee</option>
                  <option value="Empowerment of Minority Cell" <?=$row['page']=="Empowerment of Minority Cell"?"selected":"";?>>Empowerment of Minority Cell</option>
                  <option value="Finance Committee (Accounts)" <?=$row['page']=="Finance Committee (Accounts)"?"selected":"";?>>Finance Committee (Accounts)</option>
                  <option value="Legal Committee" <?=$row['page']=="Legal Committee"?"selected":"";?>>Legal Committee</option>
                  <option value="Library Committee" <?=$row['page']=="Library Committee"?"selected":"";?>>Library Committee</option>
                  <option value="Purchase Committee" <?=$row['page']=="Purchase Committee"?"selected":"";?>>Purchase Committee</option>
                  <option value="Institutional Development Committee" <?=$row['page']=="Institutional Development Committee"?"selected":"";?>>Institutional Development Committee</option>
                  <option value="Students grievance redreS5dI CE'II" <?=$row['page']=="Students grievance redreS5dI CE`II"?"selected":"";?>>Students grievance redreS5dI CE'II</option>
                  <option value="Scholarship" <?=$row['page']=="Scholarship"?"selected":"";?>>Scholarship</option>
              </select>
        </div>
    </div> -->
    
    
    

    

    
    <input type="submit" name="submit" value="<?=$id?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
