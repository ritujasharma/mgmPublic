<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$Session_SrNo=GetSnSrNo($sel_session);
if($sel_faculty!="" and $sel_college!="") 
{
	$disabled1="";
	$A=base64_encode($sel_course);
	$B=base64_encode($sel_faculty);
	$C=base64_encode($sel_session);
	$D=base64_encode($sel_college);
	$E=base64_encode($sel_level);
	$href="ProposalDicrepancyPdf.php?B=$B&C=$C&D=$D&E=$E";
	$target="_blank";
}
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<title></title>
 	<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
</style>
 </head>
 <body>
 <div class="container-fluid">
 	<form method="Post" name="app_list">
		<div class="panel-heading col-md-12">
			<div class="col-md-2"><? select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
			<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm","");?></div>
			<div class="col-md-2 form-group sel_lvl">
      			  <? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level");?>
    		</div>
			<div class="col-md-2">
			<? 
				select_college("1","1","","form-control input-sm","",$condition);?>
			</div> 
			<div class="col-md-2" style="margin-top: 21px;">
				<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:1%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
				<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
			</div>
			<?if($sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_college!=''){?>
			<div class="col-md-12 table-responsive" style="padding:0px;">
				<div class="wrap">
				<? 
					$CgName=get_val("select CgName from Colleges where CfFcId='$sel_faculty' and CgId='$sel_college'","CgName");
				?>
				
				<div style="margin-top:10px;margin-bottom:10px;"><b>College Name: </b><? echo $CgName; ?></div>
				<table id="myTable" class="table table-hover">
				<thead>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="02%" style="text-align:center">Sr. No.</th>
						<th width="04%" style="padding-left:4px;">Name of the Students as per the Last Qualifying Degree</th>
						<th width="04%" style="padding-left:4px;">Course</th>
						<th width="04%" style="padding-left:4px;">Required Original Documents</th>
					</tr>
				</thead>
				<?  
					  $sql="select Name,Father,CfLastName, CfCoId from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CfCoId in(select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level') and CgId='$sel_college'";

					$result=fexecute($sql);
					$i=1;
					while($fetch=farray_fetch($result))
					{
						$Name=$fetch['Name'];
						$Father=$fetch['Father'];
						$CfLastName=$fetch['CfLastName'];
						$CfCoId=$fetch['CfCoId'];
						$Courses=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
		
						$sqldoc="select FormNo from icrregnforms where  BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CgId='$sel_college' and CfCoId='$CfCoId'";
						
						$Docid=get_val("select DocId from doc_upload  where FormNo in(select FormNo from icrregnforms where  BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CgId='$sel_college' and CfCoId='$CfCoId') limit 1 " ,"DocId");
						
						$DocName=get_val("select DocName from  CtListDoc where DocId='$Docid' limit 1","DocName");
						$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$CfCoId' And CfCgId='$sel_college'","Intake");
						$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfFcId='$sel_faculty' AND CfCoId='$CfCoId' AND CgId='$sel_college' AND CfApprovStat='H'","num");
					?>	
				<tr>
					<td width="02%" style="text-align:center"><?php echo $i++;?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father. ' '.$CfCoId; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $Courses; ?></td>	
					<td width="04%" style="padding-left:4px;"><?php echo $DocName; ?></td>	
				</tr>
					<? } ?>	
			</table>
			<table id="myTable" class="table">
				<tr>
					<td><?echo"<b>Total College Intake:</b> " .$intake;?></td>
					<td><? echo"<b>Total College Admitted Student: </b>" .$Admitd_stud; ?></td>
					<td><? echo"<b>Total Vacant Seat:</b>" .$vacant=($intake - $Admitd_stud);?></td>
				</tr>
			</table>
				</div>
			</div> 
	</form>
 </div>
 <? } ?>
 </body>
 </html>