<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,53,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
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
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}
if(NAAC_CAPTION=='True')
{
    $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Attendance Sheet</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:5px;">
<tbody>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
</tr>
<tr>
    <td><b>Exam : </b>'.$EmName.'</td>
    <td><b>Subject : </b>'.$SubjectName.'</td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:5px;">
<tbody>
<tr>
    <td align="left"><b>College :</b> '.$CgName.'</td>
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
        <td width="53.33%" style="font-size:12px; border:0px !important; text-align:right;">Signature Of HOD&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Of DEAN</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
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
<?
	//$CurrentPg=basename($_SERVER['PHP_SELF']);
	//if(in_array($CurrentPg,$CondPhpArrr))
	{
		$ExmSrNo=GetExmSrNo($ExmId);
		$Key=array_search($CurrentPg,$CondPhpArrr);
		$CondId=$CondIdsArrr[$Key];
		$WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
	}
	
	if(SESSION_CALENDAR=="True")
	{
		DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "0", "Attendance Entry Date Is Closed...!");
	}
	
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
	
    $CritLevel=get_val("select CritLevel from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' order by AtndId desc limit 1","CritLevel");

    if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
    {
        $SubAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='SUB' order by ExmSrNo desc limit 1","AssesVal");
        $ColSpan="4";
    }
    elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
    {
        $ThAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='TH' order by ExmSrNo desc limit 1","AssesVal");
        $PrAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='PR' order by ExmSrNo desc limit 1","AssesVal");
        $ColSpan="5";
    }
    else
    {
        $ColSpan="3";
    }
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
    <tr>
        <th style="text-align:center">No.</th>
        <th style="text-align:center">PR No.</th>
        <th style="text-align:left">Student Name</th>
        <?
        if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
        {  
        ?>
        <th style="text-align:center">Attendance (%)</th>
        <?
        }
        elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
        {
        ?>
        <th style="text-align:center">Theory Attendance (%)</th>
        <th style="text-align:center">Practical Attendance (%)</th>
        <?
        }
        ?>
        <th align="center">Student Signature</th>
    </tr>
    </thead>
    <tbody>
    <?
        if($_SESSION['CgId']==""){
            $CgId=$sel_college;
        }
        
        if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
        else
        {
            $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
        }
        $Queryicrregnforms="select $NameColumns as FullName, CfIsProv, RgNo from icrregnforms where RgNo IN (select RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and  WrkFlwId='$WrkFlwId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId!=0 and Extra1 like '%|$sel_subject|%') and CfCoId='$sel_course'";
        $ResQueryicrregnforms=fexecute($Queryicrregnforms);
        while($DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms))
        {
            $ArrRgNo[]=$DataQueryicrregnforms['RgNo'];
            $ArrStudName[]=$DataQueryicrregnforms['FullName'];
            $ArrIsProv[]=$DataQueryicrregnforms['CfIsProv'];
        }

        $sql="select AfId, RgNo from CtStuWrkFlwElgMaster where ElgStat=1 and  WrkFlwId='$WrkFlwId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and Extra1 like '%|$sel_subject|%' order by RgNo";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);

            $IndexOfRgNo=array_search($RgNo,$ArrRgNo);
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $ArrIsProv[$IndexOfRgNo]=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }

            if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
            {
                $SubAttend=get_val("select AtndPrcnt from CtStuAtendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='SUB' and AfId='$AfId' and RgNo='$RgNo' order by AtndId desc limit 1","AtndPrcnt");
            }
            elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
            {
                $ThAttend=get_val("select AtndPrcnt from CtStuAtendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='TH' and AfId='$AfId' and RgNo='$RgNo' order by AtndId desc limit 1","AtndPrcnt");
                $PrAttend=get_val("select AtndPrcnt from CtStuAtendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='PR' and AfId='$AfId' and RgNo='$RgNo' order by AtndId desc limit 1","AtndPrcnt");
            }
    ?>
            <tr>
            <td style="text-align:center"><?echo ++$count;?></td>
            <td style="text-align:center"><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
            <td><?echo $ArrStudName[$IndexOfRgNo];?></td>
            <?
                if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
                {
                ?>
                <td style="text-align:center"><? echo $SubAttend; ?></td>
                <?
                }
                elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
                {
                ?>
                <td style="text-align:center"><? echo $ThAttend; ?></td>
                <td style="text-align:center"><? echo $PrAttend; ?></td>
                <?
                }
            ?>
            <td></td>
            </tr>
    <? 
        }
    ?>
    </tbody>
</table>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>