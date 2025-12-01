<?php include("include/dbconnect.php");

if(isset($_POST['submit']))
{
 $reg_no=$_POST['regno'];
 $name		=	$_POST['name'];
 $specialization		=	$_POST['specialization'];
 $address		=	$_POST['address'];
 $email		=	$_POST['email'];
 $mobile		=	$_POST['mobile'];
 $phone		=	$_POST['phone'];
 $duty_type		=	$_POST['duty_type'];
 $roomno		=	$_POST['roomno'];
 $consultfee		=	$_POST['consultfee'];
 		 
 $date		=	$_POST['date'];
 $duration		=	$_POST['duration'];
 
 
 $user		=	$_POST['user'];
 $pass		=	md5($_POST['pass']);
  
 $insertion=mysqli_query($conn,"insert into admin_login (`varName`,`varEmail`,`varUserName`,`varPassword`,`varType`,`varStatus`) values ('$reg_no','$email','$user','$pass','doctor','Active')");

  $insert="insert into doctor (`reg_no`,`doctor_name`,`specialization`,`address`,`email`,`mobile`,`phone`,`duty_type`,`roomno`,`consultfee`,`date`,`duration`) values ('$reg_no','$name','$specialization','$address','$email','$mobile','$phone','$duty_type','$roomno','$consultfee','$date','$duration')";
$insert1=mysqli_query($conn,$insert);
$insertid=mysql_insert_id();
if($_FILES["image"]["name"])
		{
			
			if(move_uploaded_file($_FILES["image"]["tmp_name"],"img/" . $_FILES["image"]["name"]))
			{
				$imgname= $_FILES["image"]["name"];
				 $updqry =mysqli_query($conn,"UPDATE doctor SET 
				`image`  = '$imgname'  where doctor_id = '".$insertid."'"); 
			}
		}
		header("Location:view_doctor.php");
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
						<h6>Doctor Registration</h6>
					</div>
					<div class="widget_content">
					<p>
						</p>
						<form action="#" method="post" id="regitstraion_form" class="form_container left_label" enctype="multipart/form-data">
							<ul>
							<br/>
							<li>
							<?php
							
		$query = "SELECT * FROM doctor ";  
        $result = mysqli_query($conn,$query);
        $count = mysqli_num_rows($result);
        $count = $count+1;
        $code_no = str_pad($count, 3, "0", STR_PAD_LEFT);
   ?>
								<div class="form_grid_12">
									<label class="field_title" for="password">Register No </label>
									<div class="form_input">
										<input name="regno" id="regno" type="text" tabindex="1" value="<?php echo "DR"; echo $code_no; ?>" class="required mid" readonly />
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="name">Name</label>
									<div class="form_input">
										<input name="name" id="name" type="text" tabindex="2" class=" required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
										<label class="field_title">Specialization</label>
									<div class="form_input">
										<select name="specialization" id="specialization"class="chzn-select" tabindex="13" style="width: 93% !important;"  required>
										    <option value="">Select Specialization</option>
										 <?php
								$query	= "SELECT * FROM specialization";
	                            $result = mysqli_query($conn,$query)or die(mysql_error());
								while($fetch1=mysqli_fetch_array($result)){ ?>
							
											<option value="<?php echo $fetch1['specialization_id']; ?>"> <?php echo $fetch1['name']; ?></option>
											
								<?php } ?>
											
										</select>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Address </label>
									<div class="form_input">
										<textarea cols="52" rows="5" name="address" id="adsss" class="input_grow" tabindex="14"></textarea>
									</div>
								</div>
								</li>
								<br/> <br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Email Id </label>
									<div class="form_input">
										<input name="email" id="email" type="email"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
											<div class="form_grid_12 multiline">
												<label class="field_title">Contact Number</label>
												<div class="form_input">
													<div class="form_grid_6 alpha">
														<input type="text" name="mobile" class="required mid" autocomplete="off">
														<span class=" label_intro">Mobile</span>
													</div>
													<div class="form_grid_6">
														<input type="text" name="phone" autocomplete="off" class="required mid phone-wid-css">
														<span class=" label_intro">Phone</span>
													</div>
													<span class="clear"></span>
												</div>
											</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Doctor Duty Type </label>
									<div class="form_input">
										<input name="duty_type" id="duty_type" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consult Room No</label>
									<div class="form_input">
										<input name="roomno" id="roomno" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consult Fee</label>
									<div class="form_input">
										<input name="consultfee" id="consultfee" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Consulting Fee Duration Period</label>
									<div class="form_input">
										<input name="duration" id="duration" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Date Of Joining</label>
									<div class="form_input">
										<input name="date" id="date" type="text"  class="datepicker required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Username</label>
									<div class="form_input">
										<input name="user" id="user" type="text" onChange="getusername(this.value);" class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Password</label>
									<div class="form_input">
										<input name="pass" id="pass" type="text"  class="required mid" autocomplete="off"/>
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

<script>

function getusername(number){
	
    $.ajax({
          url: "username.php",
		  dataType: "json",
          data: "contct="+number, 
          success: function( data ) { //alert(data);
		  
			  if(data!=null){
				  alert(data);
			  $("#user").val('');
			  
			  }  
             
			}	  
		});
}

</script>		 
			
			

			
							    <br/><br/><br/>
								<li>
								<div class="form_grid_12">
									<div class="form_input">
										<button type="submit" name="submit" class="btn_small btn_blue"><span>Submit</span></button>
										
									</div>
								</div>
								</li>
								<br/><br/><br/><br/><br/>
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