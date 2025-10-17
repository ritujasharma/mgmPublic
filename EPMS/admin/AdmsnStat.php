<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$Session_SrNo=GetSnSrNo($sel_session);

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$disabled1="disabled";
if($sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";
	$A=base64_encode($m_sel_course);
	$B=base64_encode($sel_faculty);
	$C=base64_encode($m_sel_session);
	$href="AdmsnStatPdf.php?A=$A&B=$B&C=$C";
	$target="_blank";
	$xml="AdmsnStatXml.php?A=$A&B=$B&C=$C";
}
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
 .wrap table {
	width: 900px;
} 
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
</style>
</head>
<body>
<form name="admsn_stat" id="admsn_stat" method="POST" autocomplete="off" action="">
<div class="container-fluid">
		<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Admission Status</b>
		<a href="<?echo $xml;?>" style="float: right;font-size: 20px;"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>
		</div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<? $width=99/5; $style="style='padding:0px 3px 0px 3px; border:0px;'"?>
			<div class="table-responsive">
				<table class="table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
					<tr>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<?select_session('1','1',"",'form-control input-sm','0','','');?>
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>> 
					<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl); ?>
					</td>
					<td width="<? echo $width; ?>%" <?echo $style;?>>
					<? select_course("","1","0","","form-control input-sm",$disabled,"","","","","","","","","1");?>
					</td>
					
					<td width="<? echo $width; ?>%" <?echo $style;?>>
						<div style="margin-top:22px;"> &nbsp;&nbsp;&nbsp;&nbsp;
					<!--		<a href="<?//echo $href;?>" target="<?//echo $target;?>" class="btn btn-primary btn-sm" <?// echo $disabled1;?>>Genrate Report</a> -->
							<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:1%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
						</div>
					</td>
				</tr>
			</table>
		</div>
		</div>
	</div>
</div>
<div class="col-md-12">
<? if($sel_faculty!="" and $m_sel_course!="")
{?>		
	
				
			
				<? include 'Course_stat_Report.php'; ?>
				<br><br>
				<? include 'Collage_type_Report.php'; ?>
				<br><br>
				<? include 'Domi_Nation_Report.php'; ?>
				<br><br>
				<? include 'Category_Stat_Report.php'; ?>
			
		
<?}
?>
</div>
</form>
</body>
</html>