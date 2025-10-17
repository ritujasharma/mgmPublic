<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d/m/Y');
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

$SqlUniv="select * from UnivBoardMaster where UnivBoardStat='1' and UnivBoardCurrent='1' and EntryStat='E' limit 1";
$ResUniv=fexecute($SqlUniv);
$GetResUniv=farray_fetch($ResUniv);
extract($GetResUniv);

$StateName=get_val("select StateName from CtState where StateId='$UnivBoardState' limit 1","StateName");
?>
<html>
<head>
	<style type="text/css">
		table thead th { font-size:12px; }
	table tbody td { font-size:12px; }
	#page-border{
	   width: 100%;
	   height: 100%;
	   padding-top:5%;
	   border:4px solid black;
	}
	#certiNum
	{
		margin-right: 100px;
	}
	#UnivLogo
	{
		margin: auto;
		text-align: center;
	}
	#UnivNameHead
	{
		text-transform: uppercase;
		text-align: center;
		font-weight: bold;
	}
	#univDesc
	{
		text-align: center;
		font-size: 16px;
	}
	#univDesc1
	{
		text-align: center;
		font-size: 16px;
		background-color: #ff0000;
	}
	#RegCerti
	{
		background: #DB827C !important;
		text-align: center;
		margin-top: 15px;
		font-size: 25px;
		font-weight: bold;
		padding: 10px;
	}
	.RegCertiTd
	{
		padding-top: 30px;
	}
	#stuDetail
	{
		font-family: apple !important;
		font-size: 20px;
		letter-spacing: 1px;
		text-align: center;
		line-height: 40px;
	}
	#Stamp
	{
		font-family: apple !important;
		font-size: 20px;
		letter-spacing: 1px;
		line-height: 20px;
		font-weight: 500 !important;
	}
	</style>
</head>
<body>
<div id="page-border">
    <?
	if(!empty($_SESSION['CgId']))
	{
		$sel_college=$_SESSION['CgId'];
	}

	if($StuId!='')
	{
		$Cond=" and uniq_id='$StuUniqId' and StuId='$StuId' ";
	}
	
  	$StudArrvList="select * from  icrregnforms where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and Branch in (select branch_code from branch where CfBrId='$sel_branch') and EmId='$EmId' and CgId='$sel_college' and RgNo!='' and CfApprovStat='H' $Cond"; 
    $ResStudArrvList=fexecute($StudArrvList);
    while($GetStudArrvList=farray_fetch($ResStudArrvList))
    {
		extract($GetStudArrvList);
		$ArrRgCertSrNo=array_filter(explode('|',$RgCertSrNo));
		$LastIndexForSlNo=count($ArrRgCertSrNo);
		$SlNo=$ArrRgCertSrNo[$LastIndexForSlNo];
		$CoName=GetMasterName('Courses',$CfCoId);
		$CgName=GetMasterName("Colleges",$CgId);
		$SqlTabPer = "SELECT StuSnNo,StuMothNameEng,StuMidNameEng,StuMothNameEng,StuFullNameEng,StuAdmDate from TabStuPersonal where StuRgNo='$RgNo' limit 1";
		$ResTabPer=fexecute($SqlTabPer);
		$GetTabPer=farray_fetch($ResTabPer);
		extract($GetTabPer);
		$SnYear=get_val("SELECT SnYear from  Sessions where SnNo='$StuSnNo'","SnYear");
		$CdDesc=get_val("SELECT CdDesc from  codes where CdType='UBCate' ","CdDesc");
		$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where StuUniqId='$uniq_id'","StuProfFile");
        ?>
        <table  width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="0" >
		<tr>
			<td align="center" style="padding-left:55%;font-size:16px"> SI.No. : <? echo $SlNo;?></td>
		</tr>
        <tr>
            <td align="center"><img src="<? echo UNIVERSITY_LOGO; ?>" height="15%" width="16%" /></td>
        </tr>
        <tr>
            <td align="center" style=" padding-top:10px; text-transform: uppercase;"><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3></td>
        </tr>
        <tr>	
            <td align="center" style=" padding-top:10px;"><span style="font-size: 16px;;">(<?echo $CdDesc;?>) </span></td>
        </tr>
        <tr>
            <td align="center" style=" padding-top:10px;"><span style="font-size: 16px;;">NARAKARSUR HILLTOP, BHANGAGARH, GUWAHATI, ASSAM (INDIA)</span></td>
        </tr>
        <tr>
            <td align="center" class="RegCertiTd"><h2 id="RegCerti"> &nbsp; REGISTRATION CERTIFICATE &nbsp;</h2></td>
        </tr>
		
		</table>
		<table width="100%" style="margin-top:10px; margin-bottom:10px;" border="0" id="stuDetail">
			<tr>
            	<td align="right" style="padding-bottom: 50px;padding-right: 25px;"><span>Date : <b><?echo $TimeStamp;?></b></span></td>
			</tr>
			<tr>
				<td>Certified that <b><?php echo ucwords(strtolower($StuFullNameEng));?></b></td>
			</tr>
			<tr>
				<td>Son/Daughter of <b><?php echo ucwords(strtolower($StuMidNameEng)); ?></b> (Father) </td>
			</tr>
			<tr>
				<td>
					and <b> <? echo ucwords(strtolower($StuMothNameEng)); ?></b> (Mother)
				</td>
			</tr>
			<tr>
				<td>a student of <b><?php echo $CgName; ?></b></td>
			</tr>
			<tr>
				<td>is registered as a student of this University.</td>
			</tr>
			<tr>
				<td>His/Her Registration Number is <b><?php echo $RgNo;?></b> of 
					<b>
					<?php echo substr($SnYear, 0, -5);?>.
					</b>
				</td>
			</tr>
			<tr>
				<td>Date of Birth: <b><?php echo date("d/m/Y", strtotime($BirthDate)); ?></b></td>
			</tr>
			<tr>
				<td></td>
			</tr>
		</table>
		<table width="100%" style="padding-top:100px; " border="0" id="Stamp">
			<tr>
				<td style="padding-left:70%;font-size:15px;">Registrar</td>
			</tr>
			<tr>
				<td style="padding-left:58%;font-size:15px;">
					<?php echo substr(UNIVERSITY_NAME_HALLTICKET,0,-26); ?>
				</td>
			</tr><tr>
				<td style="padding-left:66%;font-size:15px;">
					<?php echo str_replace(", Assam","",substr(UNIVERSITY_NAME_HALLTICKET,31));?>
				</td>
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
// $stylesheet1 = file_get_contents('../css/RegCetiCss.css');
// $mpdf->WriteHTML($stylesheet1, 1); // CSS Script goes here.
$mpdf->WriteHTML($html); //HTML Content goes here.
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>

        <tr>
            <td align="center" style=" padding-top:10px;"><span style="font-size: 16px; "><?echo $UnivBoardAddr;?> </span> </td>
        </tr>
        <tr>
            <td align="center" style=" padding-top:10px;"><span style="font-size: 16px; "> E-mail: <?echo $UnivBoardEmail;?> Website: <?echo $UnivBoardWeb;?></span> </td>
        </tr>

				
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