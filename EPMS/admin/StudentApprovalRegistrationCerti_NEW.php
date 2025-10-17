<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,10,10,10,1);
$mpdf->SetDisplayMode('fullpage');
$StuUniqId=base64_decode($_REQUEST['A']);
$StuId=base64_decode($_REQUEST['DD']);
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_course=$_REQUEST['sel_course'];
$sel_branch=$_REQUEST['sel_branch'];
$EmId=$_REQUEST['EmId'];
$sel_college=$_REQUEST['sel_college'];

$SqlUniv="SELECT * from UnivBoardMaster where UnivBoardStat='1' and UnivBoardCurrent='1' and EntryStat='E' limit 1";
$ResUniv=fexecute($SqlUniv);
$GetResUniv=farray_fetch($ResUniv);
extract($GetResUniv);

$StateName=get_val("SELECT StateName from CtState where StateId='$UnivBoardState' limit 1","StateName");
?>
<html>
<head>

</head>
<body>
<div id="page-border">
    <?php
	if(!empty($_SESSION['CgId'])){ $sel_college=$_SESSION['CgId']; }

	if($StuId!='')
	{
		$Cond=" and uniq_id='$StuUniqId' and StuId='$StuId' ";
	}
	
  	$StudArrvList="SELECT * from  icrregnforms where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and Branch in (SELECT branch_code from branch where CfBrId='$sel_branch') and EmId='$EmId' and CgId='$sel_college' and RgNo!='' and CfApprovStat='H' $Cond"; 
    $ResStudArrvList=fexecute($StudArrvList);
    while($GetStudArrvList=farray_fetch($ResStudArrvList))
    {
		extract($GetStudArrvList);
		$ArrRgCertSrNo=array_filter(explode('|',$RgCertSrNo));
		$LastIndexForSlNo=count($ArrRgCertSrNo);
		$SlNo=$ArrRgCertSrNo[$LastIndexForSlNo];
		$CoName=GetMasterName('Courses',$CfCoId);
		$CgName=GetMasterName("Colleges",$CgId);
		$SqlTabPer = "SELECT StuSnNo,StuFullNameEng,StuLastNameEng,StuMothNameEng,StuAdmDate from TabStuPersonal where StuRgNo='$RgNo' limit 1";
		$ResTabPer=fexecute($SqlTabPer);
		$GetTabPer=farray_fetch($ResTabPer);
		extract($GetTabPer);
		$SnYear=get_val("SELECT SnYear from  Sessions where SnNo='$StuSnNo'","SnYear");
		$CdDesc=get_val("SELECT CdDesc from  codes where CdType='UBCate' ","CdDesc");
		$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where StuUniqId='$uniq_id'","StuProfFile");
        ?>
        <div class="container-fluid">
        	<div class="row">
        		<div class="col-md-12">
        			<p class="text-right" id="certiNum"> SI.No. : <? echo $SlNo;?></p>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12">
        			<div id="UnivLogo">
        				<img src="<?php echo UNIVERSITY_LOGO; ?>" height="15%" width="16%" />
        			</div>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12">
        			<h3 id="UnivNameHead"><?php echo UNIVERSITY_NAME_HALLTICKET; ?></h3>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12">
        			<div id="univDesc">(<?echo $CdDesc;?>)</div>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12">
        			<div id="univDesc1">NARAKARSUR HILLTOP, BHANGAGARH, GUWAHATI, ASSAM (INDIA)</div>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12"  id="RegCerti">
        			<div>REGISTRATION CERTIFICATE</div>
        		</div>
        	</div>
        	<div class="row">
        		<div class="col-md-12">
        			<div id="Date">Date : <b><?echo $TimeStamp;?></div>
        		</div>
        	</div>
        </div>
        <table  width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="0" >
        
			<tr>
            <td  align="left" style=" padding-top:30px;padding-left:70%;"><span style="font-size: 16px;;"></b></span></td>
			</tr>
		</table>
		<table width="100%" style="margin-top:10px; margin-bottom:10px; margin-right:5%" border="0" >
			<tr style=" padding-top:20px;">
				<td width="30%" style="padding-left:8%;font-size: 16px; font-style: italic;">Certified that </td>
				<td width="60%" style="font-size: 16px; font-style: italic;" >
						<b><? echo $Name;?></b>
				</td>
				
					<? 
					$upload_dire="../uploads/$uniq_id/$StuProfFile";
					if($StuProfFile!="")
					{
						?>
						<td  rowspan="4" style="paddin-top:10%;" align="center">
							<img  style="border:1px solid #000;" src="<? echo $upload_dire;?>" alt="" height="30%" width="25%"/>
						</td><?
					}
					elseif($StuProfFile=="")
					{
						?><td rowspan="4" style="border:1px solid #000; padding:15%; width: 27%;" >
						</td><?
					}
					?>
			</tr>
			<tr style="padding-top:15px;">
				<td width="30%" style="padding-left:8%;font-size: 16px; font-style: italic;">Son/Daughter of  </td>
				<td width="40%" style="font-size: 16px; font-style: italic;" ><span style="font-size: 16px; font-style: italic;">
					 <b><? echo $StuFullNameEng;?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Father)</span></b>
				</td>
				
			 </tr>
			 <tr >
				<td style="padding-left:8%;font-size: 16px; font-style: italic;">and  </td>
				<td style="font-size: 16px; font-style: italic;" ><span style="font-size: 16px; font-style: italic;">
					 <b><? echo $StuMothNameEng;?></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Mother)</span></span></b>
				</td>
				
			 </tr>
			 <tr >
				<td style="padding-left:8%;font-size: 16px; font-style: italic;">a student of  &nbsp;</td>
				<td style="font-size: 16px; font-style: italic;" ><span style="font-size: 16px; font-style: italic;">
					 <b> <? echo $CgName;?></b></span></span></b>
				</td>
			</tr>
		</table>
		<table width="100%" style=" margin-bottom:10px;" border="0" >
			<tr>
				<td width="70%" style=" padding-left:7%;font-size: 15px;font-style: italic;">is registered as a student of this University.</td>
				<td>
				</td>
			</tr>
			<tr>
				<td   style=" padding-top:70px;padding-left:7%;font-size: 15px;font-style: italic;">His/Her Registration Number is &nbsp;&nbsp; <b><? echo $RgNo;?></b> of &nbsp;&nbsp;<b> <? echo  substr($SnYear, 0, -5);?></b></td>
			</tr>
			<tr>
				<td   style=" padding-top:10px;padding-left:7%;font-size: 15px;font-style: italic;">Date of Birth: &nbsp;&nbsp; <b><?  echo date("d-m-Y", strtotime($BirthDate));?> </b></td>
			</tr>
		</table>
		<table width="100%" style="padding-top:100px; " border="0" >
				<tr>
					<td style="padding-left:62%;font-size:15px;"><b>Deputy Registrar</b></td>
				</tr>
				<tr>
					<td style="padding-left:53%;font-size:15px;"><b><?echo substr(UNIVERSITY_NAME_HALLTICKET,0,-26);?></b></td>
				</tr><tr>
					<td style="padding-left:57%;font-size:15px;"><b><? echo substr(UNIVERSITY_NAME_HALLTICKET,31);?></b></td>
				</tr>
		</table>

        <pagebreak>
		<?php
	} 
?>
</div>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();

$stylesheet = file_get_contents('../bootstrap/css/bootstrap.min.css');
$stylesheet1 = file_get_contents('../css/RegCetiCss.css');
$mpdf->WriteHTML($stylesheet, 1); // CSS Script goes here.
$mpdf->WriteHTML($stylesheet1, 1); // CSS Script goes here.
$mpdf->WriteHTML($html, 2); //HTML Content goes here.

// $mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>