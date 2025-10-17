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
$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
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
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><h4>Attendance Sheet</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
    <td colspan="2"><b>Subject Name : </b>'.$SubjectName.' '.$PaperName.'</td>
</tr>
<tr>
	<td  colspan="4"><b>Centr Name : </b>'.$CenterName.'</td>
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
    table,td
    {
        font-size:12px;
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
   $ArrBlockId[]=$data['BlockId'];
}
if (PARAM_CONFIG_MODE=="BATU") 
{
    $TableHeadName="Unique No";
}
else
{
    $TableHeadName="Student Seat No";
}
foreach ($ArrBlockId as $key => $BlockId) 
{
	$CtAssiColgThExAutoId=get_val("select id from CtAssiColgThEx where SnNo='$sel_session' and ExmId='$ExmId' and CoId like '%|$sel_course|%' and CgId='$sel_center' and Centre_type='TH' and EntryStat='1' limit 1","id");
    $sql_query="select BlockName,BolckCapacity from CtAssiColgThExChild where BlockName like '%|$BlockId|%' and EntryFlag='E' and EntryStat='1' and CoId='$sel_course' and CtAssignId='$CtAssiColgThExAutoId' limit 1";
    $res_query=fexecute($sql_query);
    $dataquery=farray_fetch($res_query);
    $BlockName1=$BlockId;
    $DbBlockCapacity1=explode("|",$dataquery['BolckCapacity']);
    $DbBlockName=explode("|",$dataquery['BlockName']);
    $BlockNameKey=array_search($BlockName1, $DbBlockName);
    $BlockCapacity1=$DbBlockCapacity1[$BlockNameKey];
    ?>
    
    <table border="1" width="100%" style="border-collapse: collapse;">

        <tr>
            <td colspan="6"><b>Block Name : </b><? echo $BlockName1; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
        </tr>
        <thead>
        <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="" style="text-align:center;">Sr. No</th>
            <th width="" style="text-align:left;">Student Name</th>
            <th width="" style="text-align:center;">Student PRN No</th>
            <th width="" style="text-align:center;"><?echo $TableHeadName;?></th>
            <th width="" style="text-align:center;">Attendance</th>
            <th width="" style="text-align:center;">Remark</th>
        </tr>
        </thead>
        <?
        if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
        {
           $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
        }
        elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
        {
            $sqlreg="select RgNo,RollNo from CtAssignBlock where BlockId='$BlockId' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
        }
        
        $resreg=fexecute($sqlreg);$cnt=0;
        while ($data1=farray_fetch($resreg)) 
        {
            $RgNo=$data1['RgNo'];
            $RollNo=$data1['RollNo'];
            $StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1","FullName");
            $AtndFlag=get_val("select AtndFlag from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='$sel_paper' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","AtndFlag");
            $Remark=get_val("select Remark from CtStuExamAttend where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='$sel_paper' and BlockId='$BlockId' and CgId='$sel_center' and RgNo='$RgNo' order by AtndId desc limit 1","Remark"); 
            if (STUDENT_CENTER_ASSIGN_TH=='MFACULTY') 
            {
                $Remark=get_val("select UnfairType from CtUnfairTypeMaster where Ut_Id='$Remark' limit 1","UnfairType");
            } 
            ?>
            <tbody>
            <tr>
                <td style="text-align: center;"><? echo ++$cnt; ?></td>
                <td style="text-align:left;"><? echo $StudName; ?></td>
                <td style="text-align:center;"><? echo $RgNo; ?></td>
                <td style="text-align:center;"><? echo $RollNo; ?></td>
                <td style="text-align:center;">
                    <? if ($AtndFlag==1) {echo "Present";}elseif ($AtndFlag==2) {echo "Absent";}
    				elseif ($AtndFlag==3) {echo "Unfair Means";} ?>
                    
                </td>
                <td style="text-align:center;">
                    <? echo  $Remark; ?>
                </td>
            </tr>
            </tbody>
        <?
        }
        ?>
    </table><pagebreak>
    <?
}

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output();
?>