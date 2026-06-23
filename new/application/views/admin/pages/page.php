
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="card card-default color-palette-bo">
        <div class="card-header">
          <div class="d-inline-block">
              <h3 class="card-title"> <i class="fa fa-pencil"></i>
              &nbsp; <?= $title; ?> </h3>
          </div>
          
        </div>
        <div class="card-body">   
           <!-- For Messages -->
            <?php $this->load->view('admin/includes/_messages.php') ?>

            <?php echo form_open(base_url('admin/academics/page'), 'class="form-horizontal" enctype="multipart/form-data"');  ?>
<input type="hidden" name="slug" value="<?=$row['slug'];?>" >
<div class="col-md-12">
    <label  for="exampleInputName1">Title<span style="color:red">*</span></label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <input type="text" name="title" class="form-control" id="title" placeholder="" required value="<?=$row['title'];?>">
        </div>
    </div>
    </div>
    
        <div class="col-md-12">
        <label  for="exampleInputName1">Image<span style="color:red">*</span></label>						
        <div class="form-group row">								
            <div class="col-sm-3">
                <input type="file" class="formtextbox ext" id="Photo" name="photo"   >
                <p id="error1" style="display:none; color:#FF0000;">
                    Invalid Image Format!.
                </p>
            </div>
            
            <div class="col-sm-6">
                <img src="<?php echo base_url('uploads/images/pages/'.$row['photo']); ?>" style="width:100px;" >
            </div>
        </div>
    </div>
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Description</label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <textarea name="description" class="form-control" id="contentEdit" placeholder=""><?=$row['description'];?></textarea>
        </div>
    </div>
    </div>
    
    
    <div class="col-md-12">
    <label  for="exampleInputName1">Description </label>						
    <div class="form-group row">								
        <div class="col-sm-12">
             <textarea name="description1" class="form-control" id="contentEdit1" placeholder=""><?=$row['description1'];?></textarea>
        </div>
    </div>
    </div>
    
    
    


    
    <input type="submit" name="submit" value="<?=$row['slug']?'Update':'Save';?>" class="btn btn-primary pull-right">
    
    <?php echo form_close( ); ?>
              
        </div>
        <!-- /.box-body -->
      </div>
    </section>
  </div> 
  
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#contentEdit,#contentEdit1").summernote({
                height: 250
            });

            setTimeout(function () {
                var alertDiv = document.getElementById('statusAlert');
                if (alertDiv) {
                    alertDiv.remove();
                    window.location.href = window.location.pathname; // Redirect after alert dismissal
                }
            }, 3000); // 3 seconds timeout
        });
    </script>