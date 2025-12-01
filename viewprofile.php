<?php 
include("include/dbconnect.php");

$name_id = $_SESSION["varName"];
$type = $_SESSION["type"];
$user = $_SESSION['varUserName'];
$pass = $_SESSION['varPassword'];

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
<script src="js/bootstrap-colorpicker.js"></script>
<script src="js/jquery.idTabs.min.js"></script>
<script src="js/jquery.multiFieldExtender.min.js"></script>
<script src="js/jquery.confirm.js"></script>
<script src="js/accordion.jquery.js"></script>
<script src="js/autogrow.jquery.js"></script>
<script src="js/check-all.jquery.js"></script>
<script src="js/data-table.jquery.js"></script>
<script src="js/ZeroClipboard.js"></script>
<script src="js/TableTools.min.js"></script>
<script src="js/jeditable.jquery.js"></script>
<script src="js/accordion.jquery.js"></script>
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
<script>
$(function(){
			//demo 1
			$('select#speed').selectToUISlider({labels: 5}).next();
			//demo 2
			$('select#valueA, select#valueB').selectToUISlider();
			//demo 3
			$('select#valueAA, select#valueBB').selectToUISlider({
				labels: 12
			});
			//Chart
	});
	$(function() {
		var select = $( "#minbeds" );
		var slider = $( "<div id='slider' class='black_w slider_max box_inset_s'></div>" ).insertAfter( select ).slider({
			min: 1,
			max: 6,
			range: "min",
			value: select[ 0 ].selectedIndex + 1,
			slide: function( event, ui ) {
				select[ 0 ].selectedIndex = ui.value - 1;
			}
		});
		$( "#minbeds" ).change(function() {
			slider.slider( "value", this.selectedIndex + 1 );
		});
	});
</script>
</head>
<body id="theme-default" class="full_block">
<?php include("sidebar.php");?>
<div id="container">
	<?php include("header.php");?>
	<div class="page_title">
		<span class="title_icon"><span class="list_images"></span></span>
		<h3>PROFILE <?php  echo $user; ?></h3>
		<div class="top_search">
			 
		</div>
	</div>
	<div id="content">




	      <?php  			
		if($type=='admin'){
					
			$queadm = "SELECT * from admin_login WHERE `varUserName` = '$user' and varPassword='$pass' ";						  
 			$queadm1 = mysqli_query($conn,$queadm );				  
			$quefetch=mysqli_fetch_array($queadm1);					  
	      ?>
		<div class="grid_container">
		    <div class="grid_6">
		         <div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Personal Details</h6>
					</div>
					<div class="widget_content">
						<div class="elem_grid">
						
				<table   class="display">
				
				<tr><th style="height:40px;"></th></tr>
				
				<tr><th> Name </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $quefetch['varName'];?></td></tr>
				<tr><th>Email </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $quefetch['varEmail'];?></td></tr>
				<tr><th>Username </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $quefetch['varUserName'];?></td></tr>
				<tr><th>Role </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $quefetch['varType'];?></td></tr>	
				<tr><th>Status </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $quefetch['varStatus'];?></td></tr>	
								
				 </table>
							 
						</div>
					</div>
				</div>
			</div>
		
			
			 
		</div>
		
		
					<?php } ?>

	
	      <?php  
					
		if($type=='doctor'){
					
			$select = "select * from doctor join specialization on doctor.specialization=specialization.specialization_id  where reg_no='".$name_id."' ";						  
 			$select1=mysqli_query($conn,$select);
							  
			$fetch=mysqli_fetch_array($select1);					  
	      ?>
						
						
		<div class="grid_container">
			
			<div class="grid_6">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Personal Details</h6>
					</div>
					<div class="widget_content">
						<div class="elem_grid">
						
				<table   class="display">
				
				<tr><th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img src="img/<?php echo $fetch['image'];?>" style="width:150px;"> </th> </tr>
				
				<tr><th style="height:40px;"></th></tr>
				
				<tr><th> Name </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['doctor_name'];?></td></tr>
				<tr><th>Register No </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['reg_no'];?></td></tr>
				<tr><th>Registered Date  </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo date("d-M-Y", strtotime($fetch['date']));?></td></tr>
				<tr><th>Specialization </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['name'];?></td></tr>	
				<tr><th>Address </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['address'];?></td></tr>	
				<tr><th>Email</th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['email'];?></td></tr>	
				<tr><th>Mobile </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['mobile'];?></td></tr>	
				<tr><th>Phone </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['phone'];?></td></tr>	
				<tr><th>Duty Type </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['duty_type'];?></td></tr>	
				<tr><th>Room no </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['roomno'];?></td></tr>	
				<tr><th>Consult Fee </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['consultfee'];?></td></tr>	
				
				
							 </table>
							 
						</div>
					</div>
				</div>
			</div>
		
			
			 
		</div>
		
		
					<?php } ?>
					
					
					
					
						                <?php  
					
					if($type=='pharmacist'){
					
					       $select="select * from staff where staff_no='$name_id'";
						   $select1=mysqli_query($conn,$select);
							  
						   $fetch=mysqli_fetch_array($select1);
							  
						?>
						
						
		<div class="grid_container">
			
			<div class="grid_6">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon list"></span>
						<h6>Personal Details</h6>
					</div>
					<div class="widget_content">
						<div class="elem_grid">
						
				<table   class="display">
				
				<tr><th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img src="img/<?php echo $fetch['image'];?>" style="width:150px;"> </th> </tr>
				
				<tr><th style="height:40px;"></th></tr>
				
				<tr><th> Name </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['staff_name'];?></td></tr>
				<tr><th>Register No </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['staff_no'];?></td></tr>
				<tr><th>Registered Date  </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo date("d-M-Y", strtotime($fetch['date']));?></td></tr>
				
				<tr><th>Address </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['address'];?></td></tr>	
				<tr><th>Email</th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['email'];?></td></tr>	
				<tr><th>Mobile </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['mobile'];?></td></tr>	
				<tr><th>Phone </th> <td>:&nbsp;&nbsp;&nbsp;<?php echo $fetch['phone'];?></td></tr>	
				
				
							 </table>
							 
						</div>
					</div>
				</div>
			</div>
		
			
			 
		</div>
		
		
					<?php } ?>
					
					
					
					
		<span class="clear"></span>
	</div>
</div>
</body>


</html>