<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,65,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']!="")
{
   $sel_center=$CgId;  
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
//$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$CollegeSql="select CfPinCod,DsName,CfAdd1,CfAdd2,CgName,TnCode,TnName from Colleges where CgId='$sel_center'";
$ResCollege=fexecute($CollegeSql);
$CollData=farray_fetch($ResCollege);
extract($CollData);
$CenterName=$CgName;
$SubjectName="";
if($sel_subject!="")
{
    $EsNamesql="select EsName,EsCode from ExamSub where EsId='$sel_subject' and EntryStat='1' limit 1";
    $ResEsName=fexecute($EsNamesql);
    $EsData=farray_fetch($ResEsName);
    $SubjectName=$EsData['EsName'];
    $SubjectCode=$EsData['EsCode'];
}
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$PaperNameSql="select EsName,EsCode from ExamSub where EsId='$sel_paper' and EntryStat='1' limit 1";
$ResPaper=fexecute($PaperNameSql);
$PaperData=farray_fetch($ResPaper);
$PaperName=$PaperData['EsName'];
$PaperCode=$PaperData['EsCode'];
if (PARAM_CONFIG_MODE=='MUHS') 
{
   $HeadName="Seat Summary Report";
   $SubjectName1="Subject";  
}
else
{
    $HeadName="Paper Wise Attendance Sheet and Junior Supervisor Report For";
    $SubjectName1="Paper";
}

$CenterSession=get_val("SELECT CenterSession  FROM `CtAssiColgThEx` WHERE `CgId` ='$sel_center' and Centre_Type='TH' and EntryStat='1' and ExmId='$ExmId' and FcId='$sel_faculty'","CenterSession");
if($CenterSession == '|M|'){$CenterSession ="Morning";}
elseif($CenterSession == '|E|'){$CenterSession="Evening" ;}
elseif ($CenterSession=='|M|E|') 
{
    $CenterSession ="Morning And Evening";
}

if (PARAM_CONFIG_MODE!='MUHS') 
{
    //$NameDis='.$BrName.' '.$SnName.';
    //<p><b>Town Code</b> : '.$TnName.' ( '.$TnCode.' )</p>
}
if (STUDENT_CENTER_ASSIGN_TH=='SFACULTY') 
{
    $SubDateSql="select * from ". TABLE_TIME_TABLE ." where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Paper='$sel_paper' and Verified='FS' and delete_stat!='delete' order by Sr_No";
}
else
{
    $SubDateSql="select ExmFrmTime,ExmToTime,ExmDate from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EntryFlag='E' limit 1";
}
$SubRes=fexecute($SubDateSql);
$SubData=farray_fetch($SubRes);
extract($SubData);
if (STUDENT_CENTER_ASSIGN_TH=='SFACULTY') 
{
    $ExmDate=$GetDate=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$Date_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","date_of_exam");
    $ExmFrmTime=$Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","Stime"); 
    $ExmToTime=$Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","Etime");
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5>
    '.UNIVERSITY_ADDRESS.'<br>
    </td>
</tr>
<tr>
    <td colspan="3" align="center" ><h4>'.$HeadName.' </h4> '.$CoName.' '.$ExmName.'
    	
    	<p><b>Exam Center</b> : '.$CenterName.' </p>
    	<p><b>Address </b> : '.$CfAdd1.' '.$CfAdd2.' </p>
    	<p><b>Taluka </b> : '.$TnName.' <b>District</b> : '.$DsName.' , <b>Pin</b> : '.$CfPinCod.' </p>
    </td>
</tr>
<tr>
    <td colspan="2"><b>Date : </b>'. date("d/m/Y", strtotime($ExmDate)).'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Time:</b> '.$ExmFrmTime." - ".$ExmToTime.'</td>
    <td colspan=""><b>Session : </b>'.$CenterSession.'</td>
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
        
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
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
    table tbody tr td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
{
   $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' order by BlockId ASC";
}
elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
{
    $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' order by BlockId ASC";
}

$res=fexecute($sql);unset($ArrBlockId);
while ($data=farray_fetch($res)) 
{
   $ArrBlockId[]=$data['BlockId'];
}

$ExamFormSql="select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCent='$sel_center' and EfAprEsId like '%|$sel_subject|%' and EfPayStat in('E','S')";
$ResExam=fexecute($ExamFormSql);unset($ArrEfRgId);
while ($ExamData=farray_fetch($ResExam)) 
{
   $ArrEfRgId[]=$ExamData['EfRgId'];
}

foreach ($ArrBlockId as $key => $BlockId) 
{
    $CtAssiColgThExAutoId=get_val("select id from CtAssiColgThEx where SnNo='$sel_session' and ExmId='$ExmId' and CoId like '%|$sel_course|%' and CgId='$sel_center' and Centre_type='TH' and EntryStat='1' limit 1","id");
    $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where BlockName like '%|$BlockId|%' and EntryFlag='E' and EntryStat='1' and CoId='$sel_course' and CtAssignId='$CtAssiColgThExAutoId' limit 1";
    $res_query=fexecute($sql_query);
    $dataquery=farray_fetch($res_query);
    $BlockName1=$dataquery['BlockName'];
    $BlockCapacity1=$dataquery['BolckCapacity'];

    $BlockName1=$BlockId;
    $DbBlockCapacity1=explode("|",$dataquery['BolckCapacity']);
    $DbBlockName=explode("|",$dataquery['BlockName']);
    $BlockNameKey=array_search($BlockName1, $DbBlockName);
    $BlockCapacity1=$DbBlockCapacity1[$BlockNameKey];

    $StudCount=get_val("select count(*) as cnt from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'","cnt");
   

?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
         <tr>
            <td colspan="10"><b><? echo $SubjectName1;?>:</b>  <?echo $SubjectName.' '.$PaperName;?> &nbsp;&nbsp; &nbsp;&nbsp;<b>SubjectCode:</b>  <?echo $SubjectCode;//."-".$PaperCode;?></td>
            <td colspan="10" align=""><b>Student Count : </b><?echo $StudCount;?></td>
        </tr>
         <tr>
            <td colspan="20"><b>Block Number : </b><?echo $BlockName1;?></td>
            
        </tr>
    </tbody>
</table>
	<?
	$cond1=" and RgNo in ( '" . implode($ArrEfRgId, "', '") . "' )";
    if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
    {
       $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
    }
    elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
    {
        $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
    }
    
    $resreg=fexecute($sqlreg);$cnt=0;
    $m_max_cols=10;
    $m_cnt=0;
    echo "<table border =\"1\" style='border-collapse: collapse' width='100%'>";
    echo "<tr> \n";
    while ($data1=farray_fetch($resreg)) 
    {
        if (PARAM_CONFIG_MODE=="BATU")
        {
            $RollNo=$data1['RgNo'];
        }else 
        {
            $RollNo=$data1['RollNo'];
        }
        echo "<td style='padding:10px;font-size:13px;'>".$RollNo."</td>";
        $m_cnt=$m_cnt+1;
        if($m_cnt==$m_max_cols)
        {
            echo "</tr> <tr>";
            $m_cnt=0;
        }
    }
    echo "</tr></table> <pagebreak>";
}
?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output();
?>