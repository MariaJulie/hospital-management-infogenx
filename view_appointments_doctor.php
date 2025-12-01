<?php

 include("include/dbconnect.php");
 
 $cur_id = $_SESSION["varName"];
 
 $cur_date = date('Y-m-d');
 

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
<script src="js/ColVis.min.js"></script>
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
<div id="actionsBox" class="actionsBox">
	<div id="actionsBoxMenu" class="menu">
		<span id="cntBoxMenu">0</span>
		<a class="button box_action">Archive</a>
		<a class="button box_action">Delete</a>
		<a id="toggleBoxMenu" class="open"></a>
		<a id="closeBoxMenu" class="button t_close">X</a>
	</div>
	<div class="submenu">
		<a class="first box_action">Move...</a>
		<a class="box_action">Mark as read</a>
		<a class="box_action">Mark as unread</a>
		<a class="last box_action">Spam</a>
	</div>
</div>
<?php include("sidebar.php");?>
<div id="container">
	<?php include("header.php");?>
	<div class="page_title">
		<span class="title_icon"><span class="blocks_images"></span></span>
		<h3>Appointments</h3>
		<div class="top_search">
			 
		</div>
	</div>
	<div id="content">
		<div class="grid_container">
			 
			 
			 
			 
			<div class="grid_12">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon blocks_images"></span>
						<h6>View Appointments</h6>
					</div>
					<div class="widget_content">
					
		
		<form class="form_container left_label" method="POST" style="padding:30px 0px 0px 0px;">
							<ul>
							
								 <li>
							    <div class="form_grid_12">
									<label class="field_title">Select Range</label>
									<div class="form_input">
										<div class=" form_grid_6 alpha">
										   <span class=" ">&nbsp;&nbsp;&nbsp;From&nbsp;&nbsp;</span> <input type="text" name="from" id="from" style="width:100px; height:20px;" class="datepicker required mid" autocomplete="off">											
											
										</div>
										<div class=" form_grid_6">
										    <span class=" ">&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;</span><input type="text" name="to" id="to" style="width:100px; height:20px;" class="datepicker required mid" autocomplete="off">								
											
										</div>
										<span class="clear"></span>
									</div>
								</div>
								</li>
								
								</br>
								
								<li>
								 <div class="form_grid_12">
							    <div class="form_input">
								<button type="submit" name="submit" class="btn_small btn_blue"><span>Search</span></button></div>
						        </div>
							</li></br></ul>
		</form>
					    
					
	
						<h3>Patient</h3>
						 
						<table class="display">
						<thead>
						<tr>
								
							<th>Sl No</th>
							<th>
								 Register Number
							</th>
							<th>
								 Patient Name
							</th>
							<th>
								 Date
							</th>
							
							<th>
								 Action
							</th>
							
						
						</tr>
						
						</thead>
						  
						<?php  
						
						if(isset($_POST['submit']))
	           {
                	$from=date("Y-m-d",strtotime(str_replace('/', '-',$_POST['from']))); 	
		            $to=date("Y-m-d",strtotime(str_replace('/', '-',$_POST['to']))); 
			     	$select="select * from  appointment join doctor on doctor=doctor_id join patient on pat_no=patient.reg_no where doctor.reg_no='$cur_id' and app_date BETWEEN '".$from."' and '".$to."' and app_status='1'"; 
	                $select1=mysqli_query($conn,$select);
				
	            }  
                   else
				   
				   {   	 
						     $select="select * from  appointment join doctor on doctor=doctor_id join patient on pat_no=patient.reg_no where doctor.reg_no='$cur_id' and app_date='$cur_date' and app_status='1'";
						     $select1=mysqli_query($conn,$select);
					}
					
							  $i=1;
							  while($fetch=mysqli_fetch_array($select1))
								  
							 {
						?>
						<tbody>
						<tr>
							<td>
								<?php echo $i;?>
							</td>
							<td>
								<?php echo $fetch['pat_no'];?>
							</td>
							<td>
								<?php echo $fetch['patient_name'];?>
							</td>
							<td>
								<?php echo date("d/m/Y",strtotime(str_replace('-', '/',$fetch['app_date']))); 	?>
							</td>
							
							<td>
							
							
						  <?php   if($fetch['consult']=='1'){   ?> <a href="view_patient1.php?id=<?php echo $fetch['patient_id'];?>&date=<?php echo $fetch['app_date'];?>&paid=<?php echo $fetch['pat_no'];?>&task=con"><span class="badge_style b_success">Consult</span></a><?php } ?>
						  <?php   if($fetch['consult']=='0'){   ?><a href="view_patient1.php?id=<?php echo $fetch['patient_id'];?>"><span class="badge_style b_suspend">Re Consult</span></a><?php } ?>
						  

							</td>
							
						
						</tr>
						 
						</tbody>
						 <?php  $i++;} ?>
						</table>
					</div>
				</div>
			</div>
			
		</div>
		<span class="clear"></span>
	</div>
</div>
</body>


</html>



