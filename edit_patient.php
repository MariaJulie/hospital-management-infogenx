<?php include("include/dbconnect.php");
$id=$_REQUEST['id'];
if(isset($_POST['submit']))
{
 
 $patient_name = $_POST['name'];
 $date = date("Y-m-d",strtotime(str_replace('/', '-',$_POST['regdate'])));   
 $address	=	$_POST['address'];
 $email		=	$_POST['email'];
 $mobile	=	$_POST['mobile'];
 $guardian	=	$_POST['guardian'];
 $relation	=	$_POST['relation'];
 $gender	=	$_POST['gender'];
 $patient_type	=	$_POST['patient_type'];
 $discharge	=	$_POST['discharge'];
 $room	=	$_POST['room'];
 
 
 
  $update="Update patient SET `patient_name`='$patient_name',`guardian`='$guardian',`address`='$address',`email`='$email',`mobile`='$mobile',`relation`='$relation',`gender`='$gender',`patient_type`='$patient_type',`date`='$date',`discharge_date`='$discharge',`room_no`='$room' where patient_id='$id'";
$update1=mysqli_query($conn,$update);
if($_FILES["image"]["name"])
		{
			
			if(move_uploaded_file($_FILES["image"]["tmp_name"],"img/" . $_FILES["image"]["name"]))
			{
				$imgname= $_FILES["image"]["name"];
				 $updqry =mysqli_query($conn,"UPDATE patient SET 
				`image`  = '$imgname'  where patient_id = '".$id."'"); 
			}
		}
		header("Location:view_patient.php");
}
?>
<!DOCTYPE HTML>
<html>


<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width"/>
<title>HMS</title>
<link href="css/reset.css" rel="stylesheet" type="text/css">
<link href="css/layout.css" rel="stylesheet" type="text/css">
<link href="css/themes.css" rel="stylesheet" type="text/css">
<link href="css/typography.css" rel="stylesheet" type="text/css">
<link href="css/styles.css" rel="stylesheet" type="text/css">
<link href="css/shCore.css" rel="stylesheet" type="text/css">
<link href="css/bootstrap.css" rel="stylesheet" type="text/css">
<link href="css/jquery.jqplot.css" rel="stylesheet" type="text/css">
<link href="css/jquery-ui-1.8.18.custom.css" rel="stylesheet" type="text/css">
<link href="css/data-table.css" rel="stylesheet" type="text/css">
<link href="css/form.css" rel="stylesheet" type="text/css">
<link href="css/ui-elements.css" rel="stylesheet" type="text/css">
<link href="css/wizard.css" rel="stylesheet" type="text/css">
<link href="css/sprite.css" rel="stylesheet" type="text/css">
<link href="css/gradient.css" rel="stylesheet" type="text/css">
<!--[if IE 7]>
<link rel="stylesheet" type="text/css" href="css/ie/ie7.css" />
<![endif]-->
<!--[if IE 8]>
<link rel="stylesheet" type="text/css" href="css/ie/ie8.css" />
<![endif]-->
<!--[if IE 9]>
<link rel="stylesheet" type="text/css" href="css/ie/ie9.css" />
<![endif]-->
<!-- Jquery -->
<script src="js/jquery-1.7.1.min.js"></script>
<script src="js/jquery-ui-1.8.18.custom.min.js"></script>
<script src="js/jquery.ui.touch-punch.js"></script>
<script src="js/chosen.jquery.js"></script>
<script src="js/uniform.jquery.js"></script>
<script src="js/bootstrap-dropdown.js"></script>
<script src="js/bootstrap-colorpicker.js"></script>
<script src="js/sticky.full.js"></script>
<script src="js/jquery.noty.js"></script>
<script src="js/selectToUISlider.jQuery.js"></script>
<script src="js/fg.menu.js"></script>
<script src="js/jquery.tagsinput.js"></script>
<script src="js/jquery.cleditor.js"></script>
<script src="js/jquery.tipsy.js"></script>
<script src="js/jquery.peity.js"></script>
<script src="js/jquery.simplemodal.js"></script>
<script src="js/jquery.jBreadCrumb.1.1.js"></script>
<script src="js/jquery.colorbox-min.js"></script>
<script src="js/jquery.idTabs.min.js"></script>
<script src="js/jquery.multiFieldExtender.min.js"></script>
<script src="js/jquery.confirm.js"></script>
<script src="js/elfinder.min.js"></script>
<script src="js/accordion.jquery.js"></script>
<script src="js/autogrow.jquery.js"></script>
<script src="js/check-all.jquery.js"></script>
<script src="js/data-table.jquery.js"></script>
<script src="js/ZeroClipboard.js"></script>
<script src="js/TableTools.min.js"></script>
<script src="js/jeditable.jquery.js"></script>
<script src="js/duallist.jquery.js"></script>
<script src="js/easing.jquery.js"></script>
<script src="js/full-calendar.jquery.js"></script>
<script src="js/input-limiter.jquery.js"></script>
<script src="js/inputmask.jquery.js"></script>
<script src="js/iphone-style-checkbox.jquery.js"></script>
<script src="js/meta-data.jquery.js"></script>
<script src="js/quicksand.jquery.js"></script>
<script src="js/raty.jquery.js"></script>
<script src="js/smart-wizard.jquery.js"></script>
<script src="js/stepy.jquery.js"></script>
<script src="js/treeview.jquery.js"></script>
<script src="js/ui-accordion.jquery.js"></script>
<script src="js/vaidation.jquery.js"></script>
<script src="js/mosaic.1.0.1.min.js"></script>
<script src="js/jquery.collapse.js"></script>
<script src="js/jquery.cookie.js"></script>
<script src="js/jquery.autocomplete.min.js"></script>
<script src="js/localdata.js"></script>
<script src="js/excanvas.min.js"></script>
<script src="js/jquery.jqplot.min.js"></script>
 
<script src="js/custom-scripts.js"></script>
</head>
<body id="theme-default" class="full_block">
<?php include("sidebar.php");?>
<div id="container">
	<?php include("header.php");?>
	<div class="page_title">
		<span class="title_icon"><span class="coverflow"></span></span>
		<h3>Patient</h3>
		 
	</div>
	<div id="content">
		<div class="grid_container">
			<div class="grid_9">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Edit Patient Details</h6>
					</div>
					<div class="widget_content">
					 <?php $select="select * from patient where patient_id='$id'";
						      $select1=mysqli_query($conn,$select);
							  $fetch=mysqli_fetch_array($select1);
						 ?>
						<form action="#" method="post" id="regitstraion_form" class="form_container left_label" enctype="multipart/form-data">
							<ul>
							<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="name">Patient Name<span class="req">*</span></label>
									<div class="form_input">
										<input name="name" id="name" value="<?php echo $fetch['patient_name'];?>" type="text" tabindex="2" class="limiter required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Registration Date <span class="req">*</span></label>
									<div class="form_input">
										<input name="regdate" value="<?php echo date("d/m/Y",strtotime(str_replace('-', '/',$fetch['date'])));  ?>" id="regdate" type="text" tabindex="3" class="datepicker required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Address <span class="req">*</span></label>
									<div class="form_input">
										<textarea name="address" id="address" cols="35" rows="5" class="input_grow"><?php echo $fetch['address'];?></textarea>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Email Id <span class="req">*</span></label>
									<div class="form_input">
										<input name="email" value="<?php echo $fetch['email'];?>" id="email" type="email"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
											<div class="form_grid_12 multiline">
												<label class="field_title">Contact Number</label>
												<div class="form_input">
													
														<input type="text" class="required mid" id="" name="mobile" value="<?php echo $fetch['mobile'];?>">
														<span class=" label_intro">Mobile</span>
													
													 
													<span class="clear"></span>
												</div>
											</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Guardian <span class="req">*</span></label>
									<div class="form_input">
										<input name="guardian" value="<?php echo $fetch['guardian'];?>" id="guardian" type="text"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Relation<span class="req">*</span></label>
									<div class="form_input">
										<input name="relation" value="<?php echo $fetch['relation'];?>" id="relation" type="text"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Gender<span class="req">*</span></label>
									<div class="form_input">
										<select name="gender" id="gender"  class="chzn-select">
										<option value="">Select</option>
										<option value="male"<?php if($fetch['gender']=='male'){ ?>selected="selected" <?php } ?>>Male</option>
										<option value="Female"<?php if($fetch['gender']=='Female'){ ?>selected="selected" <?php } ?>>Female</option>
										</select>
										
									</div>
								</div>
								</li>
								<br/><br/>
								
								 
								<li>
								  <div class="form_grid_12">
									 <label class="field_title">Upload Photo</label>
									<div class="form_input">
										<input name="image" id="image" type="file" onChange="validateImage()">
									 
									</div>
								  </div>
								</li>
								<br/><br/>
								
							
					<script type="text/javascript">
   function validateImage() {
   
    var formData = new FormData();
 
    var file = document.getElementById("image").files[0];
 
    formData.append("Filedata", file);
    var t = file.type.split('/').pop().toLowerCase();
    if (t != "jpeg" && t != "jpg" && t != "png" && t != "bmp" && t != "gif") {
        alert('Please select a valid image file');
        document.getElementById("image").value = '';
        return false;
    }
    if (file.size > 1024000) {
        alert('Max Upload size is 1MB only');
        document.getElementById("image").value = '';
        return false;
    } 
    return true;
}
</script>			 
					
							 
								<li>
								<div class="form_grid_12">
									<div class="form_input">
										<button type="submit" name="submit" class="btn_small btn_blue"><span>Submit</span></button>
										
									</div>
								</div>
								</li>
								<br/><br/><br/><br/>
							</ul>
						</form>
					</div>
				</div>
			</div>
			 
		</div>
		<span class="clear"></span>
	</div>
</div>
</body>

 </html>