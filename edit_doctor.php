<?php include("include/dbconnect.php");
$id=$_REQUEST['id'];
if(isset($_POST['submit']))
{
 
 $name		=	$_POST['name'];
 $specialization		=	$_POST['specialization'];
 $address		=	$_POST['address'];
 $email		=	$_POST['email'];
 $mobile		=	$_POST['mobile'];
 $phone		=	$_POST['phone'];
 $duty_type		=	$_POST['duty_type'];
 $roomno		=	$_POST['roomno'];
 $consultfee		=	$_POST['consultfee'];
  $duration		=	$_POST['duration'];
 $date		=	$_POST['date'];
  $update="Update doctor SET `doctor_name`='$name',`specialization`='$specialization',`address`='$address',`email`='$email',`mobile`='$mobile',`phone`='$phone',`duty_type`='$duty_type',`roomno`='$roomno',`consultfee`='$consultfee',`date`='$date',`duration`='$duration' where doctor_id='$id'";
$update1=mysqli_query($conn,$update);
if($_FILES["image"]["name"])
		{
			
			if(move_uploaded_file($_FILES["image"]["tmp_name"],"img/" . $_FILES["image"]["name"]))
			{
				$imgname= $_FILES["image"]["name"];
				 $updqry =mysqli_query($conn,"UPDATE doctor SET 
				`image`  = '$imgname'  where doctor_id = '".$id."'"); 
			}
		}
		header("Location:view_doctor.php");
}

?>
<!DOCTYPE HTML>
<html>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 19 Jun 2018 08:59:59 GMT -->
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
<script src="js/chart-plugins/jqplot.dateAxisRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.cursor.min.js"></script>
<script src="js/chart-plugins/jqplot.logAxisRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.canvasTextRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.canvasAxisTickRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.highlighter.min.js"></script>
<script src="js/chart-plugins/jqplot.pieRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.barRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.categoryAxisRenderer.min.js"></script>
<script src="js/chart-plugins/jqplot.pointLabels.min.js"></script>
<script src="js/chart-plugins/jqplot.meterGaugeRenderer.min.js"></script>
<script src="js/custom-scripts.js"></script>
</head>
<body id="theme-default" class="full_block">
<?php include("sidebar.php");?>
<div id="container">
	<?php include("header.php");?>
	<div class="page_title">
		<span class="title_icon"><span class="coverflow"></span></span>
		<h3>Doctor</h3>
		 
	</div>
	<div id="content">
		<div class="grid_container">
			<div class="grid_9">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Edit Doctor Details</h6>
					</div>
					<div class="widget_content">
					 <?php $select="select * from doctor where doctor_id='$id'";
						      $select1=mysqli_query($conn,$select);
							  $fetch=mysqli_fetch_array($select1);
						 ?>
						<form action="#" method="post" id="regitstraion_form" class="form_container left_label" enctype="multipart/form-data">
							<ul>
							<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="name">Name<span class="req">*</span></label>
									<div class="form_input">
										<input name="name" id="name" type="text" tabindex="2" value="<?php echo $fetch['doctor_name'];?>" class=" required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
										<label class="field_title">Specialization</label>
									<div class="form_input">
										<select style="width:160px;" name="specialization" id="specialization"class="chzn-select" tabindex="13" required>
										    <option value="">Select Specialization</option>
										 <?php
								$query	= "SELECT * FROM specialization";
	                            $result = mysqli_query($conn,$query)or die(mysql_error());
								while($fetch1=mysqli_fetch_array($result)){ ?>
							
											<option value="<?php echo $fetch1['specialization_id']; ?>" <?php if($fetch1['specialization_id']==$fetch['specialization']){ ?> selected="selected" <?php } ?>> <?php echo $fetch1['name']; ?></option>
											
								<?php } ?>
											
										</select>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Address <span class="req">*</span></label>
									<div class="form_input">
										<textarea cols="52" rows="5" name="address"  id="address" class="input_grow"><?php echo $fetch['address'];?></textarea>
									</div>
								</div>
								</li>
								<br/><br/> 
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Email Id <span class="req">*</span></label>
									<div class="form_input">
										<input name="email" id="email" value="<?php echo $fetch['email'];?>" type="email"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
											<div class="form_grid_12 multiline">
												<label class="field_title">Contact Number</label>
												<div class="form_input">
													<div class="form_grid_6 alpha">
														<input type="text" name="mobile" value="<?php echo $fetch['mobile'];?>" class=" required mid">
														<span class=" label_intro">Mobile</span>
													</div>
													<div class="form_grid_6">
														<input type="text" name="phone" value="<?php echo $fetch['phone'];?>" class=" required mid">
														<span class="label_intro">Phone</span>
													</div>
													<span class="clear"></span>
												</div>
											</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Doctor Duty Type <span class="req">*</span></label>
									<div class="form_input">
										<input name="duty_type" value="<?php echo $fetch['duty_type'];?>" id="duty_type" type="text"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consult Room No<span class="req">*</span></label>
									<div class="form_input">
										<input name="roomno" value="<?php echo $fetch['roomno'];?>" id="roomno" type="text"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consult Fee<span class="req">*</span></label>
									<div class="form_input">
										<input name="consultfee" value="<?php echo $fetch['consultfee'];?>" id="consultfee" type="text"  class="required mid"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consulting Fee Duration Period<span class="req">*</span></label>
									<div class="form_input">
										<input name="duration" id="duration" type="text" value="<?php echo $fetch['duration'];?>" class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Date Of Joining<span class="req">*</span></label>
									<div class="form_input">
										<input name="date" id="date" value="<?php echo $fetch['date'];?>" type="text"  class="datepicker required mid"/>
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
					
							    <br/><br/>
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