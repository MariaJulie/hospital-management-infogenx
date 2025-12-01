<?php include("include/dbconnect.php");

if(isset($_POST['submit']))
{
 $reg_no=$_POST['regno'];
 $patient_name		=	$_POST['name'];
 $date		=	date("Y-m-d",strtotime(str_replace('/', '-',$_POST['regdate']))); 
 $address		=	$_POST['address'];
 $dob		=	date("Y-m-d",strtotime(str_replace('/', '-',$_POST['dob'])));
 $email		=	$_POST['email'];
 $mobile		=	$_POST['mobile'];
 $guardian		=	$_POST['guardian'];
 $relation		=	$_POST['relation'];
 $gender		=	$_POST['gender'];

  $age = (date('Y') - date('Y',strtotime($dob)));
 
  $insert="insert into patient (`reg_no`,`patient_name`,`date`,`address`,`email`,`mobile`,`age`,`guardian`,`relation`,`gender`) values ('$reg_no','$patient_name','$date','$address','$email','$mobile','$age','$guardian','$relation','$gender')";
$insert1=mysqli_query($conn,$insert);  

$insertion=mysqli_query($conn,"insert into patient_status (`patient_no`,`patient_type`,`patient_date`) values ('$reg_no','outpatient','$date')");


$insertid=mysql_insert_id();
if($_FILES["image"]["name"])
		{
			
			if(move_uploaded_file($_FILES["image"]["tmp_name"],"img/" . $_FILES["image"]["name"]))
			{
				$imgname= $_FILES["image"]["name"];
				 $updqry =mysqli_query($conn,"UPDATE patient SET 
				`image`  = '$imgname'  where patient_id = '".$insertid."'"); 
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
						<h6>Add Patient</h6>
					</div>
					<div class="widget_content">
						<form action="#" method="post" id="regitstraion_form" class="form_container left_label" enctype="multipart/form-data">
							<ul>
							
							<br/><br/>
							<li>
							<?php
							$query = "SELECT * FROM patient";  
    $result = mysqli_query($conn,$query);
       
        $count = mysqli_num_rows($result);	
		
        $count = $count+1;

        $code_no = str_pad($count, 3, "0", STR_PAD_LEFT);
    ?>
								<div class="form_grid_12">
									<label class="field_title" for="password">Register No <span class="req">*</span></label>
									<div class="form_input">
										<input name="regno" id="regno" type="text" tabindex="1" value="<?php echo "PT"; echo $code_no; ?>" class="required mid" readonly/>
									</div>
								</div>
							</li>
							<br/><br/>	
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="name">Patient Name<span class="req">*</span></label>
									<div class="form_input">
										<input name="name" id="name" type="text" tabindex="2" class="limiter required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Registration Date <span class="req">*</span></label>
									<div class="form_input">
										<input name="regdate" id="regdate" type="text" tabindex="3" value="<?php echo $currenttoday=date("d/m/Y");?>" class="datepicker required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Address <span class="req">*</span></label>
									<div class="form_input">
										<textarea name="address" cols="35" rows="5" id="address" class="input_grow"></textarea>
									</div>
								</div>
								</li>
								<br/><br/>
								 <li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Date of Birth <span class="req">*</span></label>
									<div class="form_input">
										<input name="dob" id="dob" type="text" class="datepicker required mid"  autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								
								<li>
											<div class="form_grid_12 multiline">
												<label class="field_title">Contact Number</label>
												<div class="form_input">
													
														<input type="text" id="" name="mobile" class="mid" autocomplete="off">
														<span class="label_intro">Mobile</span>
													
													 
													<span class="clear"></span>
												</div>
											</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Guardian <span class="req">*</span></label>
									<div class="form_input">
										<input name="guardian" id="guardian" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Relation<span class="req">*</span></label>
									<div class="form_input">
										<input name="relation" id="relation" type="text"  class="required mid" autocomplete="off"/>
									</div>
								</div>
								</li>
								<br/><br/>
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Gender<span class="req">*</span></label>
									<div class="form_input">
										<select name="gender" id="gender" class="chzn-select">
										<option value="M">Male</option>
										<option value="F">Female</option>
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