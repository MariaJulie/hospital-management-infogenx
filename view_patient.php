<?php include("include/dbconnect.php");

$id=$_REQUEST['id'];
$task=$_REQUEST['task'];
if($task=="del")
{
$update="update patient set patient_status='0' where patient_id='$id'";
$update1=mysqli_query($conn,$update);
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
		<h3>Patient</h3>
		<div class="top_search">
			 
		</div>
	</div>
	<div id="content">
		<div class="grid_container">
			 
			 
			 
			 
			<div class="grid_12">
				<div class="widget_wrap">
					<div class="widget_top">
						<span class="h_icon blocks_images"></span>
						<h6>View Patients</h6>
					</div>
					<div class="widget_content">
					
				
<br/><br/><br/>

 <ul>  <li><div class="form_grid_2" style="margin-top:10px;" ><label class="field_title" style="padding-top:10px;" ><b>SEARCH BY </b></label></div></li><li>
								<div class="form_grid_3" >
									
									<div class="form_input">
								 <select name="search" id="search" onChange="gettype(this.value);" class="chzn-select" tabindex="13">
								         <option value="">Choose Option</option>
								          <option value="all">All</option>
										  <option value="invoice">Patient Details</option>
                                         
                                          
								</select>
								</div></div></li>
							 
						
                            
                            <li><div id="invoice" style="display:none;" >
						<form name="cat" action="" method="post" enctype="multipart/form-data">		
							
                                      <div class="form_grid_2" >
                                   <input type="text" name="opid" id="opid" class="required mid" autocomplete="off" style="height: 38px!important;border-radius: 0px;">				
                           <span class="label_intro">Register Number , Name , Email , Mobile</span>
								   </div>
								
							<div class="form_grid_3" >
									
									<div class="form_input">  <input type="submit" class="btn_small btn_orange" name="opsubmit" value="Submit" ></div></div>
							</form></div></li>
                            
                            
                            <li><div id="all" style="display:none;" >
						<form name="cat" action="" method="post" enctype="multipart/form-data">		
							  <div class="form_grid_2" >
									
										
									<div class="form_input">
										<div class=" form_grid_2 alpha">
											<input name="from" type="text" class="datepicker" style="height:23px;"/>
											<span class=" label_intro">From</span>
										</div>
										
										<span class="clear"></span>
									</div></div>
                                    <div class="form_grid_2" >
                                    <div class="form_input">
										<div class=" form_grid_2 alpha">
											<input name="to" type="text" class="datepicker" style="height:23px;"/>
											<span class=" label_intro">To</span>
										</div>
										
										<span class="clear"></span>
									</div> </div>
					


					
							<div class="form_grid_3" >
									
									<div class="form_input">  <input type="submit" class="btn_small btn_orange" name="submit" value="Submit" ></div></div>
							</form></div></li>
                            
                            <br/><br/><br/><br/><br/><br/>
                            
                            
                            </ul>				
					
					
							
	
           
				<br/><br/><br/>
						 
						<table class="display">
						<thead>
						<tr>
							 <th>Sl No</th>
							  <th>Register No</th>
							<th>
								 Patient Name
							</th>
							 
							<th>
								 Age
							</th>
								<th>
								 Gender
							</th>
							<th>
								 Phone Number
							</th>
							<th>
								 Address
							</th>
							
								<th>
								 Registered Date
							</th>
							
							<th>
								 Photo
							</th>
							<th>
								 Action
							</th>
						</tr>
						</thead>
						<?php


 					
								
								
				 if(isset($_POST['submit']))
	{
		$from=  date("Y-m-d",strtotime(str_replace('/', '-',$_POST['from']))); 
		$to= date("Y-m-d",strtotime(str_replace('/', '-',$_POST['to']))); 
		$select	= "select * from patient where patient_status='1' and date BETWEEN '".$from."' and '".$to."'";
	
		
	}  
	
	
	else if(isset($_POST['opsubmit']))
	{
		$opid=$_POST['opid'];
		
		$select	= "select * from patient where patient_status='1' and reg_no='$opid' or patient_name='$opid' or email='$opid' or mobile='$opid'";
	
		
	}  
	
    else

	{					$select="select * from patient where patient_status='1'";
	
	
	}
	
	
						      $select1=mysqli_query($conn,$select);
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
								<?php echo $fetch['reg_no'];?>
							</td>
							<td>
								<?php echo $fetch['patient_name'];?>
							</td>
							<td>
								<?php echo $fetch['age'];?>
							</td>
							<td>
								<?php echo $fetch['gender'];?>
							</td>
							<td>
								<?php echo $fetch['mobile'];?>
							</td>
							
							<td>
								<?php echo $fetch['address'];?>
							</td>
							
							<td>
							
								<?php echo date("d-m-Y",strtotime(str_replace('/', '-',$fetch['date'])));  ?>
							</td>
							 <td>
								<img src="img/<?php echo $fetch['image'];?>" height="50px" width="50px">
							</td>
							 
							<td class="center">
								<span><a href="view_patient1.php?id=<?php echo $fetch['patient_id'];?>" class="action-icons c-pending" original-title="View">View</a></span><span><a class="action-icons c-edit" href="edit_patient.php?id=<?php echo $fetch['patient_id'];?>" title="Edit">Edit</a></span><span><a class="action-icons c-delete" href="view_patient.php?id=<?php echo $fetch['patient_id'];?>&task=del" title="delete" onClick="return confirmMsg()">Delete</a></span> 
							</td>
						</tr>
						 
						</tbody>
						 <?php  $i++;} ?>
						</table>
					</div>
				</div>
			</div>
			
			  <script>
  
  function gettype(val) { 
   
   
	var matchs=document.getElementById('search').value;
	  
     if ( matchs == 'all')
      //.....................^.......
      {
		 
    
		$("#customer").hide();
		$("#all").show();
		$("#invoice").hide();
       
	 
		}
     if ( matchs == 'customer')
      //.....................^.......
      {
       
		$("#customer").show();
		$("#all").hide();
		$("#invoice").hide();
		}
		 
		 if ( matchs == 'invoice')
      //.....................^.......
      {
       
		$("#customer").hide();
		$("#all").hide();
		$("#invoice").show();
		}
 
	  }
	  </script>	
			
			
			
			
			<script type="text/javascript">
			     
			function confirmMsg(){
               var retVal = confirm("Do you want to Delete the details from the list ?");
               if( retVal == true ){
                  return true;
               }
               else {
                   
                  return false;
               }
            }
			</script>
			  
		</div>
		<span class="clear"></span>
	</div>
</div>
</body>


</html>