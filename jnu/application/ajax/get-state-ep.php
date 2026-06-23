<?php
if (! empty($_POST["country_id"])) {
    
    $countryId = $_POST["country_id"];
    
    
 
    ?>
<option value="">Select Class</option>
<?php
$this->db->from('ci_classsection',);
$this->db->where('sid',$countryId);
$query=$this->db->get();
foreach($query->result() as $row): 
        ?>
<option value="<?php echo $row["id"]; ?>"><?php echo $row["name"]; ?></option>
<?php
    }
}
?>
