<?php include("include/dbconnect.php");
include("include/adminsession.php");
 $id=$_REQUEST['id'];
 
 
if($_REQUEST['task'] =='del')
	{	 
	 $update	= "update employee set
		`status` ='Inactive'   
		
		 WHERE id = '$id'"; 
		$update1=mysqli_query($conn,$update);
		
		
		   
		header("Location:viewemployees.php");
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
		<h3>EMPLOYEES</h3>
		<div class="top_search">
			
		</div>
	</div>
	<div id="content">
		<div class="grid_container">
			
			
			
			<div class="grid_12">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon blocks_images"></span>
						<h6>Employees List</h6>
					</div>
					<div class="widget_content">
						<table class="display data_tbl_search">
						<thead>
						<tr>
                        <th>
								SL NO
							</th>
                            <th>
								Reg_no
							</th>
							<th>
								Name
							</th>
							<th>
								 Contact
							</th>
							<th>
								 Address
							</th>
							<th>
								 Email
							</th>
							<th>
								 Department
							</th>
                            <th>
								 Designation
							</th>
                             <th>
								 Joining Date
							</th>
                             <th>
								 Salary
							</th>
                            <th>
								 Photo
							</th>
                            <th></th>
						</tr>
						</thead>
						<tbody>
						<?php  $select="select * from employee where status='Active'";
   $select1=mysqli_query($conn,$select);
   $i=1;
   while($fetch=mysqli_fetch_array($select1)) {
   ?>
													

													<tr class="gradeA">
														<td class="center"><?php echo $i;?></td>
                                                       <td class="center">
															<?php echo $fetch['emp_code'];?>
														</td>
														<td class="center">
															<?php echo $fetch['em_name'];?>
														</td>
														<td class="center">
															<?php echo $fetch['emp_ph'];?>
														</td><td class="center">
															<?php echo $fetch['emp_address'];?>
														</td><td class="center">
															<?php echo $fetch['emp_email'];?>
														</td>
														<?php  $dep="select * from department where status='Active' AND Dept_id='".$fetch['emp_dept']."'";
                                                         $dep1=mysqli_query($conn,$dep);
  
                                                       $fetchdep=mysqli_fetch_array($dep1);?>   

														<td class="center">
															<?php echo $fetchdep['Dept_name'];?>
														</td>
														<?php  $des="select * from designation where status='Active' AND Id='".$fetch['emp_desi']."'";
                                                         $des1=mysqli_query($conn,$des);
  
                                                       $fetchdes=mysqli_fetch_array($des1);?>   

														<td class="center">
															<?php echo $fetchdes['Designation'];?>
														</td>
														</td>
                                                        <td class="center">
															<?php echo date("d/m/Y",strtotime( $fetch['emp_doj']));?>
														</td>
                                                        <td class="center">
															<?php echo $fetch['emp_salary'];?>
														</td><td class="center">
															<img src="img/<?php echo $fetch['emp_photo'];?>" width="100" height="100">
														</td>
														
														
							<td class="center">
								<span><a class="basic-modal1 action-icons c-edit" href="editemployee.php?id=<?php echo $fetch['id'];?>" title="Edit" >Edit</a></span><span><a class="action-icons c-delete" href="viewemployees.php?task=del&id=<?php echo $fetch['id'];?>" onClick="return confirm('Are you sure want Deactive the Record???');" title="delete">Delete</a></span>
							</td>
						</tr><?php $i++;}?>
						</tbody>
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