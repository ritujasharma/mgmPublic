<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
if(isset($_REQUEST['printExcel']))
{
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=AdmissionCutOff.xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  

    $fact_login=$_SESSION['froleid'];
    $scrut_login=$_SESSION['scroleid'];
    $hod_login=$_SESSION['hroleid'];
    $SnSrNo=GetSnSrNo($sel_session);
    $mode='Excel';

    if($_SESSION['CgCode'])
	{
		$CgCode=$_SESSION['CgCode'];
		$sel_college=$_SESSION['CgId'];
		$Arrsel_college[]=$sel_college;
	}
	else
	{
		$sel_college=$_REQUEST['sel_college'];
		$Arrsel_college=array_filter(explode('|',$sel_college));
    }
    
    $m_sel_course =$_REQUEST['sel_course'];
	$sel_level =$_REQUEST['sel_level'];
	$sel_session=$_REQUEST['sel_session'];
	$CfLevelIdCondition="CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

	$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
	$college_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
	$course=get_val("select CoName from " . TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CoName");
	

	date_default_timezone_set("Asia/Kolkata"); 
    $date=date("d-m-y h:i:s A");
    
}
?>
<html>
<head>

</head>
<body>
<table border='1' style=' border-collapse: collapse;' width="100%">
<tr><th colspan="2"  style="text-transform: uppercase;">Cut-Off-Date Report of Admission</th></tr>
	<tr><td ><b>Session :</b><? echo $SnName;?></td><!--<td><b>Faculty : </b>'.$faculty_name.'</td>-->
	<? if($m_sel_session!="" and $sel_level!=""  and $sel_college != "") {?>
		<td colspan=""><b>College : </b><? echo $college_name;?></td>
    <? } ?>
	</tr>
</table><br>
<?
unset($OverAllSumIntake);
unset($Overcount_stud);
unset($Overseats);
if($m_sel_session!="" and $sel_level!="" and $sel_college != "")
{
    $branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");	
    foreach ($Arrsel_college as $keyCg => $CgId) 
    {
        $sql_Colleges="select CgCode,CgName from Colleges where CgId='$CgId' limit 1";
        $ResCollege=fexecute($sql_Colleges);
        $DataClg=farray_fetch($ResCollege);
        $CgCode=$DataClg['CgCode'];
        $CgName=$DataClg['CgName'];
        ?>
        <div style="margin-top: 16px;"><h4><? echo $CgCode.'-'.$CgName;?></h4></div><?
        $SqlCourse="select distinct CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$CgId' and EntryStat='1' and $CfLevelIdCondition ";
        $ResCourse=fexecute($SqlCourse);
        while($DataCourse=farray_fetch($ResCourse))
        {
            $m_sel_course=$DataCourse['CfCoId'];
            include 'Admission_cut_off_report_tbl.php';echo "<br>";
        }echo "<br>";?>
        <?
    }
    ?><div>
        <? $SumOverAllSumIntake=array_sum($OverAllSumIntake);
        $SumOvercount_stud=array_sum($Overcount_stud);
        $SumOverseats=array_sum($Overseats);
        echo "<b><font color='".$color ."' size='". $FontSize ."' > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total seats =  ". $SumOverAllSumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats =  ". $SumOvercount_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacaunt Seats =  ".$SumOverseats."</font></B>";?>
        </div><br><?
        
}
?>
</body>
</html>