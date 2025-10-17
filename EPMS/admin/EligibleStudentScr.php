<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if($sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";
	$A=base64_encode($m_sel_course);
	$B=base64_encode($sel_faculty);
	$C=base64_encode($m_sel_session);
	$D=base64_encode($sel_college);
	$href="EligibleStudSrcPdf.php?A=$A&B=$B&C=$C&D=$D";
	$target="_blank";
	//$xml="AdmsnStatXml.php?A=$A&B=$B&C=$C";
}


?>
<head>
<style type="text/css">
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
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<div class="container-fluid">
	<form method="Post" name="app_list">
	<div class="panel-heading col-md-12">
	<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
	<? if(!$_SESSION['CgCode']){?>
	<div class="col-md-2"><?php select_faculty("","1","1","","form-control input-sm","");?></div>
	<? } else
	{ 
		$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
		$SqlCourse="select CfCoId from cocolleges where CCgCode='$CgCode'";
		$ResCourse=fexecute($SqlCourse);
		while($DataCourse=farray_fetch($ResCourse))
		{
			$CfCoIdArr[]=$DataCourse['CfCoId'];
		}
		$cond="and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' )";
	}?>
	<div class="col-md-2"><?php select_course("$cond","1","1","","form-control input-sm","");?></div>
<?
	if($_SESSION['CgCode']=="")
	{
		//To Get List Of College Code For Selected Course...
		$sql_cocolleges="select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$m_sel_course'";
		$res_cocolleges=fexecute($sql_cocolleges);
		while($data_cocolleges=farray_fetch($res_cocolleges))
		{
			$Arr_CfCgId[]=$data_cocolleges['CfCgId'];
		}
?>
	<div class="col-md-2">
		<?php 
			select_college("1","1","","form-control input-sm","","where CgId IN ( '" . implode($Arr_CfCgId, "', '") . "' )");
			$college_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$sel_college' limit 1","CgCode");
		?>
	</div>
	<div class="col-md-2" style="margin-top: 21px;">
		<a href="<?echo $href;?>" target="<?echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px; margin-top:1%"></i></a>&nbsp;&nbsp;&nbsp;&nbsp;
		<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-bottom:3%" /></a>
	</div>

<?	} ?>			
<!--<div class="col-md-2"><label>Approved By</label><?php //sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm')?></div>-->
	<? 
	if($_POST['sel_session']!=''&& $_POST['sel_course']!=''){?>
	<!--<div class="col-md-2"> 
		<a href="stu_aprove_pdf.php?sel_session=<?echo $m_sel_session;?>&sel_faculty=<?echo $sel_faculty; ?>&m_sel_course=<?echo $m_sel_course; ?>&sel_college=<?echo $sel_college; ?>&sel_rmkby=<?echo $sel_rmkby; ?>" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size: 25px; margin-top: 28px;"></i></a>
	</div>-->
	<?}?>
</div>
<? 
	if($_POST['sel_session']!='' and $_POST['sel_college']!=''){?>
	<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
	<div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th width="02%" style="text-align:center">Sr. No.</th>
				<th width="04%" style="padding-left:4px;">Name of the Student</th>
				<th width="04%" style="padding-left:4px;">CET Type</th>
				<th width="04%" style="padding-left:4px;">Admission Date</th>
				<th width="04%" style="padding-left:4px;">Student Category</th>
				<th width="04%" style="padding-left:4px;">Admitted Category</th>
				<th width="04%" style="padding-left:4px;">Type of Quota</th>
			</tr>
		</thead>
			<?
			 $sql="select Name,Father,CfLastName,CfCetType,app_date,Caste,CfAdmiCate,CfQuotaId from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and CgId='$sel_college'";
			$result=fexecute($sql);
			$i=1;
			while($fetch=farray_fetch($result))
			{
				$Name=$fetch['Name'];
				$Father=$fetch['Father'];
				$CfLastName=$fetch['CfLastName'];
				$CfCetType=$fetch['CfCetType'];
				$admi_date1=$fetch['app_date'];
				$admi_date=substr($admi_date1,0,10);
				$admi_date = date("d-m-Y", strtotime($admi_date));
				$Caste=$fetch['Caste'];
				$CfAdmiCate=$fetch['CfAdmiCate'];
				$QuotaId=$fetch['CfQuotaId'];
				$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId'","QuotaName");
				$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
				$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste'","CatCode");
				$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
			?>	
				<tr>
					<td width="02%" style="text-align:center"><?php echo $i++;?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $EntShName; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $admi_date; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $StuCatName; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
					<td width="04%" style="padding-left:4px;"><?php echo $QuotaName; ?></td>
					
				<tr>
			<?}
			?>
		</table>
		</div>
	</div>
	</div>
<? } ?>
	</form>
</div>