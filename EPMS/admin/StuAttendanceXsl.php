<?php
$IsExcel = $_GET['excel'];
if ($IsExcel == 'yes') 
{
    $JqueryInclude='1';
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=StudentAttendance.xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
    include 'ClgStudAttendTbl.php';
}
else 
{
ob_start();
ini_set('max_execution_time', 99999990);
$JqueryInclude='1';
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=StudentAttendance.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
extract($_POST);
$CgId=$_SESSION['CgId'];
if($_SESSION['CgId']==""){ $CgId=$sel_college; }

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
// Passing marks
$SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$sel_subject' limit 1";
$ResExamSub=fexecute($SqlExamSub);
$DataExamSub=farray_fetch($ResExamSub);
extract($DataExamSub);
// college name
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}
?>

<html>
<body>
    <?php
    $CurrentPg='ClgStudAttendSave.php';
    if(in_array($CurrentPg,$CondPhpArrr))
    {
        $ExmSrNo=GetExmSrNo($ExmId);
        $Key=array_search($CurrentPg,$CondPhpArrr);
        $CondId=$CondIdsArrr[$Key];
        $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
    }

    // For Roll number
    $SqlBarcodeSheet="select b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b where  a.ExmId='$ExmId' and b.ExmId='$ExmId' and b.EfCgId='$CgId' and a.WrkFlwId='$WrkFlwId' and b.EfAprEsId like '%|$sel_subject|%' and a.AfId=b.AfId  and ElgStat='1'";
    $ResBarcodeSheet=fexecute($SqlBarcodeSheet);
    
    if(SESSION_CALENDAR=="True")
    {
        DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "0", "Attendance Entry Date Is Closed...!");
    }
    
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    
    $CritLevel=get_val("select CritLevel from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' order by AtndId desc limit 1","CritLevel");
    $ArrCritLvl1 = [2,5,6];
    $ArrCritLvl2 = [3,4,7];
    if(in_array($CritLevel,$ArrCritLvl1))
    {
        $SubAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='SUB' order by ExmSrNo desc limit 1","AssesVal");
    }
    elseif(in_array($CritLevel,$ArrCritLvl2))
    {
        $ThAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='TH' order by ExmSrNo desc limit 1","AssesVal");
        $PrAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='PR' order by ExmSrNo desc limit 1","AssesVal");
    }
    else { }
    $HeaderColspan=9;
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87); width:100%;">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Subject : <? echo $SubjectName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
</table>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Student Name</th>
            <th style="text-align:center">Roll No</th>
            <th style="text-align:center">Unique Key</th>
            <th style="text-align:center">Unique Key 1</th>
            <?php
                if(in_array($CritLevel,$ArrCritLvl1))
                {  
                    ?>
                        <th style="text-align:center">
                            Attendance Criteria <br>
                            ( <span style="color:red;">
                            <?php echo "Min. ".$SubAssesVal;?>%</span> )
                        </th>
                        <th>  Student Attendance</th>
                    <?php
                }
                elseif(in_array($CritLevel,$ArrCritLvl2))
                {
                    ?>
                    <th style="text-align:center">
                        Theory Attendance Criteria<br>( <span style="color:red;">
                        <?php echo "Min. ".$ThAssesVal;?>%</span> ) <br>
                    </th>
                    <th>Student <br> Theory Attendance</th>
                    <th style="text-align:center">
                        Practical Attendance Criteria<br>( <span style="color:red;">
                            <?echo "Min. ".$PrAssesVal;?>%</span> )<br>
            
                    </th>
                    <th> Student <br> Practical Attendance</th>
                    <?php
                }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
            elseif(PARAM_CONFIG_MODE=='MGM')
            {
                $NameColumns="Name";
            }
            else
            {
                $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
            }

            $sql="SELECT AfId, RgNo from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId!=0 and Extra1 like '%|$sel_subject|%' and ElgStat='1'";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                // Roll Number
                $RollNo = farray_fetch($ResBarcodeSheet);
                extract($RollNo);

                $EfFormNo = get_val("SELECT FormNo from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","FormNo");
                //Unique key 1
                $Key=encode('0', $WrkFlwId, $EfFormNo, $ExmId);
                $StudentName=get_val("select $NameColumns as Name from ". TABLE_ICRREGN ." where RgNo='$RgNo' limit 1","Name");
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:left"><?echo $RgNo;?></td>
                    <td style="text-align:left"><?echo $StudentName;?></td> 
                    <td style="text-align:center"><?echo $EfRollNo;?></td>
                    <td style="text-align:center"><?echo $sel_subject;?></td>
                    <!-- This is unique 1 to get wrkflw id  and other values -->
                    <td style="text-align:center;mso-number-format:'@';">
                        <?php echo $Key; ?>
                    </td>
                    <?php 
                    if(in_array($CritLevel,$ArrCritLvl1))
                    // if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6") 
                    {
                        ?>
                        <td style="text-align:center"><? echo $SubAssesVal.'%'; ?></td>
                        <td></td>
                        <?php  
                    }
                    elseif(in_array($CritLevel,$ArrCritLvl2))
                    // elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
                    {  
                        ?>
                        <td style="text-align:center"><?php echo $ThAssesVal; ?></td>
                        <td><?php echo $ThAttend;?></td>
                        <td style="text-align:center"><?php echo $PrAssesVal; ?></td>
                        <td><?php echo $PrAttend;?></td>
                        <?php  
                    }
                    ?>
                </tr>
                <?php
            }
        ?>
    </tbody>
</table>
<?
}