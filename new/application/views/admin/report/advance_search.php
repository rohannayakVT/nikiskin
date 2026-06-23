<?php ini_set("display_errors",0);?>

<link rel="stylesheet" href="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.css"> 
<!--formden.js communicates with FormDen server to validate fields and submit via AJAX -->
<script type="text/javascript" src="https://formden.com/static/cdn/formden.js"></script>

<!-- Special version of Bootstrap that is isolated to content wrapped in .bootstrap-iso -->
<link rel="stylesheet" href="https://formden.com/static/cdn/bootstrap-iso.css" />

<!--Font Awesome (added because you use icons in your prepend/append)-->
<link rel="stylesheet" href="https://formden.com/static/cdn/font-awesome/4.4.0/css/font-awesome.min.css" />
<script src="../../assets/ajax-handler.js" type="text/javascript"></script>
<script src="../../assets/ajax-handler-student.js" type="text/javascript"></script>

<link rel="stylesheet" href="https://www.stxaviersbbsr.org/Acc_school/assets/plugins/datatables/dataTables.bootstrap4.css"> 
<!--formden.js communicates with FormDen server to validate fields and submit via AJAX -->
<script type="text/javascript" src="https://formden.com/static/cdn/formden.js"></script>

<!-- Special version of Bootstrap that is isolated to content wrapped in .bootstrap-iso -->
<link rel="stylesheet" href="https://formden.com/static/cdn/bootstrap-iso.css" />

<!--Font Awesome (added because you use icons in your prepend/append)-->
<link rel="stylesheet" href="https://formden.com/static/cdn/font-awesome/4.4.0/css/font-awesome.min.css" />

<div class="content-wrapper bootstrap-iso">
  <section class="content">
    <!-- For Messages -->
    
    <!--print error messages-->
    
    <!--print custom error message-->
    
    <!--print custom success message-->
        <div class="card">
      <div class="card-header">
        <div class="d-inline-block">
          <h3 class="card-title"><i class="fa fa-list"></i>&nbsp; Report System</h3>
        </div>
        <div class="d-inline-block float-right">
                  </div>
      </div>
    </div>
    
     
            <div class="card-body">
                <?php echo form_open("/admin/report/advance_search",'class="form-horizontal"') ?>
				<div class="well">
			
			
				
				
				<div class="row">
				   
				 <div class="col-sm-6">
					  <div class="form-group">
						 <label class="control-label" for="input-date-start">From Date</label>
					  <input class="form-control" id="keywordfrom" name="keywordfrom" placeholder="Search by Roll No" type="date"/>
							</div>
				</div>
				<div class="col-sm-6">
					  <div class="form-group">
						 <label class="control-label" for="input-date-start">To Date</label>
						  <input class="form-control" id="keywordto" name="keywordto" placeholder="Search by Roll No" type="date"/>
						</div>
				</div>
					
				
				
				
					<div class="col-sm-4">
					  <button type="submit" id="button-filter" class="btn btn-primary pull-right"><i class="fa fa-filter"></i> Search</button>
					</div>
				 </div>
			
				</div>
				
				<?php echo form_close(); ?> 
					<?php if($keywordfrom and $keywordto)
{?>	
			<!--<div class="card">
      <div class="card-header">
        <div class="d-inline-block float-left">

        </div>
        <div class="d-inline-block float-right">
          <button class="pbtn btn-primary hidden-print" onclick="jQuery('#ele1').print()"> Print this </button> 
        </div>
      </div>
    </div>-->
				
				<div class="table-responsive" >
					 <table class="table table-bordered" id="ele1">
					  <p style="color:black;font-size:25px;" align='center'>Sarbati Devi Women's College <br> Report</p>
						<thead>
						  <tr>
							<th>Sl No</th>
							<th>Total Issued(Student)</th>
							<th>Total Issued(Staff)</th>
							<th>Total Books</th>
						   <th>Remaining Book</th>
						   
						    <!-- <th>Action</th>-->
						 </tr>
						</thead>
						<tbody>
						  							  							     <?php
						  					$keywordfrom=$_POST['keywordfrom'];
						  					$keywordto=$_POST['keywordto'];
                  
                  $data = $this->db
     ->query("SELECT *,COUNT(id) AS total FROM ci_issue where order_date BETWEEN '$keywordfrom' AND '$keywordto'")
     ->row();
      $dataa = $this->db
     ->query("SELECT *,COUNT(book_copies) AS total_book FROM ci_book ")
     ->row();
     $report_id=$dataa->id;
     
        $data_staff = $this->db
     ->query("SELECT *,COUNT(id) AS total_issue FROM ci_staffissue where order_date BETWEEN '$keywordfrom' AND '$keywordto'")
     ->row();
            
?><tr>
									<td class="text-left">1</td>
									<td class="text-left"><?php  echo $data->total;?></td>
									<td class="text-left"><?php  echo $data_staff->total_issue;?></td>
									<td class="text-left"><?php  echo $dataa->total_book;?></td>
									<td class="text-left"><?php echo (($dataa->total_book)-($data->total+$data_staff->total_issue))?></td>
									
								<!--	<td class="text-left"><a title="View" class="view btn btn-sm btn-info" href="<?php echo base_url('admin/report/bookall_det/' . ($keywordfrom) . '/' . $keywordto);?>"> <i class="fa fa-eye"></i></a></td>-->
								    </tr>
								     							
							  											
							 
						</tbody>
					 </table>
					</div>
					<?php }?>		
			</div>
			
    
  </section>  
</div>
				
	


<!-- DataTables -->
<script src="<?= base_url() ?>assets/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?= base_url() ?>assets/plugins/datatables/dataTables.bootstrap4.js"></script>


<script type='text/javascript'>
            //<![CDATA[
            $(function() {
                $("#ele2").find('.print-link').on('click', function() {
                    //Print ele2 with default options
                    $.print("#ele2");
                });

                $("#ele4").find('button').on('click', function() {
                    //Print ele4 with custom options
                    $("#ele4").print({
                        //Use Global styles
                        globalStyles : false,

                        //Add link with attrbute media=print
                        mediaPrint : false,

                        //Custom stylesheet
                        stylesheet : "http://fonts.googleapis.com/css?family=Inconsolata",

                        //Print in a hidden iframe
                        iframe : false,

                        //Don't print this
                        noPrintSelector : ".avoid-this",

                        //Add this on top
                        append : "Free jQuery Plugins!!!<br/>",

                        //Add this at bottom
                        prepend : "<br/>jQueryScript.net!"
                    });
                });

                // Fork https://github.com/sathvikp/jQuery.print for the full list of options
            });
            //]]>

        </script>