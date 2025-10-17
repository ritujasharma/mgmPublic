<?
// $ShowHeader='1';
// $ShowFooter='1';
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");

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
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
    '.UNIVERSITY_ADDRESS.'<br>
    </td>
</tr>
<tr>
    <td colspan="3" align="center" ><h4>Paper Wise Attendance Sheet and Junior Supervisor Report For </h4> '.$CoName.' '.$ExmName.' '.$BrName.' '.$SnName.'
    	<p><b>Town Code</b> : '.$TnName.' ( '.$TnCode.' )</p>
    	<p><b>Exam Center</b> : '.$CenterName.' </p>
    	<p><b>Address </b> : '.$CfAdd1.' '.$CfAdd2.' </p>
    	<p><b>Taluka </b> : '.$TnName.' <b>District</b> : '.$DsName.' , <b>Pin</b> : '.$CfPinCod.' </p>
    </td>
</tr>
<tr>
    <td colspan="2" padding="20px;"><b>'.$SubjectName1.' : </b>'.$SubjectName.' '.$PaperName.'</td>
    <td padding="20px;"><b>Total Count Of Student : </b></td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tr>
        <td colspan="2" style="font-size: 11px;"><b>Declaration by Jr. Supervisor:</b> I have verified the Seat No of all the students on the each answer sheet submitted by each student in the blcok and tallies wtih number alloted by the University / College. <br> <br>
        <p style="text-align: left;"><b>Total Present Students:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>Total Absent Students:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>Total No. of Students in block:</b></p><br><br>
        </td>
    </tr>
    <tr>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Senior Supervisor</b></td>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Junior Supervisor</b></td>
    </tr>
    <tr>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Name</b></td>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Name</b></td>
    </tr>
    <tr>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Designation</b></td>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Designation</b></td>
    </tr>
    <tr>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Signature</b></td>
        <td colspan="" style="font-size: 11px;padding: 5px;"><b>Signature</b></td>
    </tr>
</table>
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        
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
    table tbody tr td {
   		font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<br>
<?
if (STUDENT_CENTER_ASSIGN_TH=='SFACULTY') 
{
    $SubDateSql="select * from ". TABLE_TIME_TABLE ." where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Paper='$sel_paper' and Verified='FS' and delete_stat!='delete' order by Sr_No";
}else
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
if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
{
   $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
}
elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
{
    $sql="select distinct(BlockId) from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
}

$res=fexecute($sql);unset($ArrBlockId);
while ($data=farray_fetch($res)) 
{
    $BlockId=$data['BlockId'];
    $ArrBlockId[]=$data['BlockId'];
    $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where BlockName like '%|$BlockId|%' and EntryFlag='E' and EntryStat='1' and CoId='$sel_course' limit 1";
    $res_query=fexecute($sql_query);
    $dataquery=farray_fetch($res_query);
    $ArrBlockName[]=$dataquery['BlockName'];
    $ArrBlockCapacity[]=$dataquery['BolckCapacity'];

}

$ExamFormSql="select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCent='$sel_center' and EfAprEsId like '%|$sel_subject|%' and EfPayStat='E'";
$ResExam=fexecute($ExamFormSql);unset($ArrEfRgId);
while ($ExamData=farray_fetch($ResExam)) 
{
   $ArrEfRgId[]=$ExamData['EfRgId'];
}

foreach ($ArrBlockId as $key => $SingleBlockId) 
{   
    $SingleBlockName=$SingleBlockId;
    ?>
    <table width="100%" border="1" style="border-collapse: collapse;">
        <thead>
            <tr>
            <th colspan="2" align="left"><b>Block Number : </b><? echo $SingleBlockName; ?></th>
            <th align="left">Date : <b><? echo date("d/m/Y", strtotime($ExmDate)); ?> </b> <br><b>Time : <? echo $ExmFrmTime." - ".$ExmToTime ?> </b> </th>
            <th align="left">QP Code : <b></b> <br>SLR NO : </th>
            <th align="left">Seat No. from : <br>Seat No. To: </th>
        </tr>
        
        <tr>
            <th width="10%" style="text-align:center;" rowspan="2">Sr. No</th>
            <th width="" style="text-align:center;" rowspan="2">Seat No / Desk No</th>
            <th width="" colspan="2" rowspan="" style="text-align:center;">Answer Book Number</th>
            <th width="" align="left" style="text-align:center;" rowspan="2">Superviser Signature</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Main Answer Book No.</td>
            <td>Supplement No./ICR sheet No.</td>
        </tr>
        <?
        $cond1=" and RgNo in ( '" . implode($ArrEfRgId, "', '") . "' )";
        if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
        {
           $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$SingleBlockId' and SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
        }
        elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
        {
            $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$SingleBlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC";
        }
        
        $resreg=fexecute($sqlreg);$cnt=0;
        while ($data1=farray_fetch($resreg)) 
        {
            $RgNo=$data1['RgNo'];
            $RollNo=$data1['RollNo'];
        ?>
            <tr>
                <td style="text-align: center;font-size: 12px;" ><? echo ++$cnt; ?></td>
                <td style="text-align:center;font-size: 12px;"><? echo $RollNo; ?></td>
                <td style="text-align:left;"></td>
                <td style="text-align:center;"></td>
                <td style="text-align:center;"></td>
            </tr>

        <?
        }
        ?> </tbody>
    </table>  <pagebreak><br><?  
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
//$mpdf->WriteFixedPosHTML($paragrafo, 15, 220, 200, 90, 'auto');
$mpdf->Output();
?>