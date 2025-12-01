<?php include("include/dbconnect.php");
$id=$_REQUEST['id'];
if(isset($_POST['submit']) && $id=="")
{
 $reg_no	=	$_POST['regno'];
 $name		=	$_POST['name'];
 $address	=	$_POST['address'];
 $email		=	$_POST['email'];
 $mobile	=	$_POST['mobile'];
 $phone		=	$_POST['phone'];
 
   $insert="insert into customer (`custid`,`name`,`address`,`email`,`mobile`,`phone`) values ('$reg_no','$name','$address','$email','$mobile','$phone')";
$insert1=mysqli_query($conn,$insert);
$insertid=mysql_insert_id();
 
		header("Location:view_customer.php");
}
if(isset($_POST['submit']) && $id!="")
{
 $reg_no	=	$_POST['regno'];
 $name		=	$_POST['name'];
 $address	=	$_POST['address'];
 $email		=	$_POST['email'];
 $mobile	=	$_POST['mobile'];
 $phone		=	$_POST['phone'];
 
   $update="update customer set `name`			=	'$name',
   								`address`		=	'$address',
								`email`			=	'$email',
								`mobile`		=	'$mobile',
								`phone`			=	'$phone' where id='$id'";
$update1=mysqli_query($conn,$update);

 
		header("Location:view_customer.php");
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
		<h3>Customer</h3>
		 
	</div>
	<div id="content">
		<div class="grid_container">
			<div class="grid_12">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Customer Registration</h6>
					</div>
					<div class="widget_content">
						<form action="#" method="post" id="regitstraion_form" class="form_container left_label" enctype="multipart/form-data">
							<ul>
							<li>
							<?php
							$select="select * from customer where id='$id'";
							$select1=mysqli_query($conn,$select);
							$fetch=mysqli_fetch_array($select1);
							
							$query = "SELECT * FROM customer ";  
    $result = mysqli_query($conn,$query);
        

        $count = mysqli_num_rows($result);
        $count = $count+1;

        $code_no = str_pad($count, 3, "0", STR_PAD_LEFT);
   ?>
								<div class="form_grid_12">
									<label class="field_title" for="password">Register No <span class="req">*</span></label>
									<div class="form_input">
										<input name="regno" id="regno" type="text" tabindex="1" <?php if($id=="") { ?>value="<?php echo "CT"; echo $code_no; ?>" <?php } ?> <?php if($id!="") { ?>value="<?php echo $fetch['custid']; ?>" <?php } ?> class="required mid" readonly/>
									</div>
								</div>
								</li>
								
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="name">Name<span class="req">*</span></label>
									<div class="form_input">
										<input name="name" id="name" type="text" tabindex="2" value="<?php echo $fetch['name'];?>" class=" required mid"/>
									</div>
								</div>
								</li>
								 
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="username">Address <span class="req">*</span></label>
									<div class="form_input">
										<textarea name="address" id="address" class="required mid"><?php echo $fetch['address'];?></textarea>
									</div>
								</div>
								</li>
								 
								<li>
								<div class="form_grid_12">
									<label class="field_title" for="email">Email Id <span class="req">*</span></label>
									<div class="form_input">
										<input name="email" id="email" type="email"  class="required mid" value="<?php echo $fetch['email'];?>"/>
									</div>
								</div>
								</li>
								<li>
											<div class="form_grid_12 multiline">
												<label class="field_title">Contact Number</label>
												<div class="form_input">
													<div class="form_grid_6 alpha">
														<input type="text" id="mobile" name="mobile" value="<?php echo $fetch['mobile'];?>">
														<span class=" label_intro">Mobile</span>
													</div>
													<div class="form_grid_6">
														<input type="text" id="" name="phone" value="<?php echo $fetch['phone'];?>">
														<span class=" label_intro">Phone</span>
													</div>
													<span class="clear"></span>
												</div>
											</div>
											</li>
								 
								<li>
								<div class="form_grid_12">
									<div class="form_input">
										<button type="submit" name="submit" class="btn_small btn_blue"><span>Submit</span></button>
										
									</div>
								</div>
								</li>
							</ul>
						</form>
					</div>
				</div>
			</div>
			 
		</div>
		
	</div>
</div>
</body>

 </html>