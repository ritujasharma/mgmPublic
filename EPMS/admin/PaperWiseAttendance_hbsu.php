<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,5);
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
    <td colspan="3" align="center" ><h4>Paper Wise Attendance Sheet</h4> '.$EmName.' '.$SnName.'
    	
    	<p><b>Exam Center</b> : '.$CenterName.'</p>
    	<p><b>Address </b> : '.$CfAdd1.' </p>
    </td>
</tr>
<tr>
    <td colspan="2"><b>Paper : </b>'.$SubjectName.' '.$PaperName.'</td>
    <td><b>Total Count Of Student : </b></td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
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
    $BlockId=$data['BlockId'];
    $ArrBlockId[]=$data['BlockId'];
    $CtAssiColgThExAutoId=get_val("select id from CtAssiColgThEx where SnNo='$sel_session' and ExmId='$ExmId' and CoId like '%|$sel_course|%' and CgId='$sel_center' and Centre_type='TH' and EntryStat='1' limit 1","id");
    $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where BlockName like '%|$BlockId|%' and EntryFlag='E' and EntryStat='1' and CoId='$sel_course' and CtAssignId='$CtAssiColgThExAutoId' limit 1";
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
$cond1=" and RgNo in ( '" . implode($ArrEfRgId, "', '") . "' )";

foreach ($ArrBlockId as $key => $SingleBlockId) 
{
        $cnt=0;
        $StartLimit=0;
        $EndLimit=$NoOfRecordsOnEachPage="20";
        $QueryStartLimit=$StartLimit;
        
        //To get count of students assigned to that block...
        $TotalStuCount=get_val("select Count(*) as TotalStuCount from CtAssignBlock where BlockId='$SingleBlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1","TotalStuCount");
        $SubDateSql="select ExmFrmTime,ExmToTime,ExmDate from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EntryFlag='E' limit 1";
        $SubRes=fexecute($SubDateSql);
        $SubData=farray_fetch($SubRes);
        extract($SubData);
        if (PARAM_CONFIG_MODE=="BATU") 
        {
            $NameHead="PR NO";
        }else{$NameHead="Exam Seat Number";}
        if($NoOfRecordsOnEachPage>$TotalStuCount){ $NoOfRecordsOnEachPage=$TotalStuCount; }
        $Mod=$TotalStuCount%$EndLimit;
        $ForLimit=ceil($TotalStuCount/$EndLimit);
        for($i=0;$i<$ForLimit;$i++)
        {
            ?>
            <table width="100%" border="1" style="border-collapse: collapse;">
                <thead>
                    <tr>
                        <th colspan="" align="left"><b>Block Number : </b><? echo $SingleBlockId; ?></th>
                        <th align="left">Date : <b><? echo date("d/m/Y", strtotime($ExmDate)); ?> </b> <br><b>Time : <? echo $ExmFrmTime." - ".$ExmToTime ?> </b> </th>
                        <th align="left">QP Code : <b></b><!--  <br>SLR NO : --> </th>
                        <th align="left" colspan="3">Seat No. from : <br><br>Seat No. To: </th>
                    </tr>
                    <tr>
                        <th width="10%" style="text-align:center;" rowspan="2">Sr. No</th>
                        <th width="15%" style="text-align:center;" rowspan="2"><?echo $NameHead;?></th>
                        <th width="" style="text-align:left;" rowspan="2">Student Name</th>
                        <th width="" colspan="2" rowspan="" style="text-align:left;">Answer Book Number</th>
                        <th width="" align="left" colspan="" style="text-align:center;padding: 17px;" rowspan="2">Signature Of Student</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Main Answer Book No.</td>
                        <td>Supplement No./ICR sheet No.</td>
                    </tr>
            <?
            $NoOfRecordsOnPage=0;
            $SqlStudData="select RgNo,RollNo from CtAssignBlock where BlockId='$SingleBlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' $cond1 order by RollNo ASC limit $QueryStartLimit, $NoOfRecordsOnEachPage";
            $ResStudData=fexecute($SqlStudData);
            while($GetStudData=farray_fetch($ResStudData))
            {
                extract($GetStudData);
                $NoOfRecordsOnPage++;
                if (PARAM_CONFIG_MODE=="BATU") 
                {
                    $RollNo=$RgNo;
                }
            ?>
                <tr>
                    <td style="text-align: center;font-size: 12px;padding: 5px;" ><? echo ++$cnt; ?></td>
                    <td style="text-align:center;font-size: 12px;"><? echo $RollNo; ?></td>
                    <td style="text-align:left;"><? echo $StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' limit 1","FullName"); ?></td>
                    <td style="text-align:center;" width="15%"></td>
                    <td style="text-align:center;" width="15%"></td>
                    <td style="text-align:center;padding: 17px;"></td>
                </tr>
            <?
            } 
            $StartLimit=$StartLimit+$NoOfRecordsOnEachPage;
            $EndLimit=$EndLimit+$NoOfRecordsOnEachPage;
            if($EndLimit>$TotalStuCount){$EndLimit=$TotalStuCount;}
            $QueryStartLimit=$StartLimit;
            ?>
            </tbody>
        </table>
        <? if($NoOfRecordsOnPage>13){?>
        <pagebreak>
        <?
        }
        }
        ?>
        <br>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tr>
                <td colspan="2" style="font-size: 11px;"><b>Declaration by Jr. Supervisor:</b> I have verified the Seat No of all the students on the each answer sheet submitted by each student in the blcok and tallies wtih number alloted by the University / College. <br> <br>
                <p style="text-align: left;"><b>Total Present Students:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<textarea  cols="10" style="vertical-align:middle;"></textarea>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <b>Total Absent Students:</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<textarea  cols="10" style="vertical-align:middle;"></textarea>&nbsp;&nbsp;<br><br>
                <b>Total Students :</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<textarea cols="10" style="vertical-align:middle;"></textarea></p><br><br>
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
        <pagebreak>
        <?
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