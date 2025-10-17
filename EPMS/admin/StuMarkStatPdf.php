<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;  
}
$CgName=GetMasterName("Colleges",$CgId);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>'.$CgName.'</h4><br><h4>Marks Entry Statistics</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="50%" ><b>Course: </b>'.$CoName.'</td>	
</tr>

<tr>
	<td colspan="2"  ><b>Branch: </b>'.$BrName.'</td>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
  
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="53.33%" style="font-size:14px; border:0px !important; text-align:right;">Signature Of HOD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Of DEAN</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

//College wise report by pooja supe 16/7/21
// College condition added Mamta
if($_SESSION['CgId']!='')
{
	$ClgId = $_SESSION['CgId'];
	$ExpldCgId = array_filter(explode("|",$ClgId));
	$ImplodeClgId="'".implode("','",$ExpldCgId)."'";
	$ColgCondi = " and CgId IN ($ImplodeClgId) ";
}
elseif($sel_college!="")
{
	$ExpldCgId = array_filter(explode("|",$sel_college));
	$ImplodeClgId="'".implode("','",$ExpldCgId)."'";
	$ColgCondi = " and CgId IN ($ImplodeClgId) ";
}
if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
         $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
         $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
     $SqlClg="select  CgId, CgName from  ". TABLE_COLLEGE . " "  . $condition . $ColgCondi ." and EntryStat='1'";
    $Result=fexecute($SqlClg);
    while($GetClg=farray_fetch($Result))
    {
        extract($GetClg);
        $ArrCgId[]=$CgId;
        $ArrCgName[]=$CgName;
    }
   //echo $ImplodeClgId="'".implode("','",$ArrCgId)."'"; 
?>

<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
	<?php
		$SqlCodes="select CdCode, CdDesc from codes where CdType='EHIH' order by CdSeq";
		$ResCodes=fexecute($SqlCodes);
		while($GetCodes=farray_fetch($ResCodes))
		{
			extract($GetCodes);
			$ArrOfHeadCode[]=$CdCode;
			$ArrOfHeadName[]=$CdDesc;
		}

		$SqlSubHeadMaster="select EsThPr from ExamSub where EsEmId='$EmId' and EsType='H' and EntryStat='1'";
		$ResSubHeadMaster=fexecute($SqlSubHeadMaster);
		while($GetSubHeadMaster=farray_fetch($ResSubHeadMaster))
		{
			extract($GetSubHeadMaster);
			$ArrOfSubMastHeadCode[]=$EsThPr;
		}
		
		foreach($ArrOfHeadCode as $MyIndex2 => $SingleMasterHeadCode)
		{
			if(in_array($SingleMasterHeadCode,$ArrOfSubMastHeadCode))
			{
				$FinalDisplayHeadCode[]=$SingleMasterHeadCode;
				$FinalDisplayHeadName[]=$ArrOfHeadName[$MyIndex2];
			}
		}
		$ColSpan=sizeof(array_unique($ArrOfSubMastHeadCode));

		$SqlSubMaster="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
		$ResSubMaster=fexecute($SqlSubMaster);
		while($GetSubMaster=farray_fetch($ResSubMaster))
		{
			extract($GetSubMaster);
			$ArrofEsId[]=$EsId;
			$ArrOfEsName[]=$EsName;
		}

		foreach($ArrCgId as $key=> $Cgval)
		{
			$sel_college = $Cgval;
			$CollegeName = $ArrCgName[$key];
		?>
		<p><b>College Name :<?echo $CollegeName; ?></b></p>
		<table border="1" width="100%" style="border-collapse: collapse;">
			<thead>
				<tr>
					<th style="text-align: left; vertical-align:middle;">Subjects</th>
					<th style="text-align: center; vertical-align:middle;">No. of Students</th>
					<th style="text-align: center; vertical-align:middle;">Present Studens</th>
					<th style="text-align: center; vertical-align:middle;">Absent Studens</th>
					<th style="text-align: center; vertical-align:middle;" colspan="<?echo $ColSpan;?>">Internal</th>
					<th style="text-align: center; vertical-align:middle;" colspan="<?echo $ColSpan;?>">External</th>
				</tr>
			
				<tr>
					<th style="text-align: left; vertical-align:middle;" ></th>
					<th style="text-align: left; vertical-align:middle;" ></th>
					<th style="text-align: left; vertical-align:middle;" ></th>
					<th style="text-align: left; vertical-align:middle;" ></th>
					<?php
						foreach($FinalDisplayHeadName as $SingleDisplayHeadName)
						{
							?>
							<th style="text-align: center; vertical-align:middle;" ><?php echo $SingleDisplayHeadName; ?></th>
							<?php
						}
						
						//External loop
						foreach($FinalDisplayHeadName as $SingleDisplayHeadName)
						{
							?>
							<th style="text-align: center; vertical-align:middle;" ><?php echo $SingleDisplayHeadName; ?></th>
							<?php
						}
					?>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach($ArrOfEsName as $MyIndex1 => $SingleEsName)
				{
					$GetNoOfStudent=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and CgId='$sel_college' and  Extra1 LIKE '%|$ArrofEsId[$MyIndex1]|%' and ElgStat='1' limit 1","studcnt");

					$GetAbsentStudent=get_val("select count(distinct (RgNo)) as absent from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId like '%|$ArrofEsId[$MyIndex1]|%' and ObtMarks like '%-11%' limit 1","absent");

					$GetPresentStud=$GetNoOfStudent-$GetAbsentStudent;
				
				?>			
				<tr>
					<td style="text-align: left; vertical-align:middle;" ><?php echo $SingleEsName; ?></td>
					<td style="text-align: center; vertical-align:middle;" ><?php echo $GetNoOfStudent;?></td>
					<td style="text-align: center; vertical-align:middle;" ><?php echo $GetPresentStud;?></td>
					<td style="text-align: center; vertical-align:middle;" ><?php echo $GetAbsentStudent;?></td>
					<?php
						foreach($FinalDisplayHeadName as $MyIndex4 => $SingleDisplayHeadName)
						{
							$HeadEsId=get_val("select EsId from ExamSub where EsPSubId='$ArrofEsId[$MyIndex1]' and EsType='H' and EsThPr='$FinalDisplayHeadCode[$MyIndex4]' and EsParent IN (select EsId from ExamSub where EsType='E' and EsThPr='IN' and EsParent='$ArrofEsId[$MyIndex1]' and EsPSubId='$ArrofEsId[$MyIndex1]' and EntryStat='1') and EntryStat='1' limit 1","EsId");
							if($HeadEsId=='')
							{
								$Count="NA";
							}
							else
							{
								$ChildEsId=GetChildEsId($HeadEsId);
								$Count=get_val("select count(distinct(RgNo)) as TotMarksEntry from CtStuMarksMaster where ExmId='$ExmId' and CgId='$sel_college' and EmId='$EmId' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId='$ChildEsId' and EntryFlag='E' and  ObtMarks>0 ","TotMarksEntry");
							}
							
							?><td style="text-align: center; vertical-align:middle;"><?php echo $Count; ?></td><?
						}

						foreach($FinalDisplayHeadName as $MyIndex4 => $SingleDisplayHeadName)
						{
							$HeadEsId=get_val("select EsId from ExamSub where EsPSubId='$ArrofEsId[$MyIndex1]' and EsType='H' and EsThPr='$FinalDisplayHeadCode[$MyIndex4]' and EsParent IN (select EsId from ExamSub where EsType='E' and EsThPr='EX' and EsParent='$ArrofEsId[$MyIndex1]' and EsPSubId='$ArrofEsId[$MyIndex1]' and EntryStat='1') and EntryStat='1' limit 1","EsId");
							if($HeadEsId=='')
							{
								$Count="NA";
							}
							else
							{
								$ChildEsId=GetChildEsId($HeadEsId);
								$Count=get_val("select count(distinct(RgNo)) as TotMarksEntry from CtStuMarksMaster where ExmId='$ExmId' and CgId='$sel_college' and EmId='$EmId' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId='$ChildEsId' and EntryFlag='E' and  ObtMarks>0 ","TotMarksEntry");
							}
							
							?><td style="text-align: center; vertical-align:middle;"><?php  echo $Count; ?></td><?
						}
					?>
				</tr>
				<?php
				}
				?>
			</tbody>
		</table>
		<? }
	?>
</body>
</html>
<?php
 $html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
?>
