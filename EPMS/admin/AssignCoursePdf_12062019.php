<?
/*require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();*/
require_once("../shared/shared_files.php");
extract($_POST);
$sel_session;
$lvlCond = $_REQUEST['ActionTyp'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$SnSrNo=GetSnSrNo($sel_session);

//$faculty_code=get_val("select concat(FcCode, ' - ' ,FcDesc) as FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_code=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
//echo "SELECT CoId FROM `CtElgCourseParent` where Level='$lvlCond' and SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty'";
$sel_course=get_val("SELECT CoId FROM `CtElgCourseParent` where Level='$lvlCond' and SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty'","CoId");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$LevelDesc=GetMasterName("CtCourseLevel",$sel_level);
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
$session_name=get_val("select SnName from Sessions where SnNo='$m_sel_session'","SnName");
//echo "select SnYear from Sessions where SnNo='$m_sel_session'";
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

echo $header = '<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td colspan="2" style="text-align: center;text-transform:uppercase;font-size:12px"><b>Course eligibility list Report </b></td>
		</tr>
		<tr>
			<td style="font-size:12px;"><b>Session :</b>'. $session_name."-".$session_year .'</td>
			<td  style="font-size:12px;"><b>Faculty :</b>'. $faculty_code."".$faculty_name .'</td>
		</tr> 
		<tr>
			<td colspan="2" style="font-size:12px;"><b>Course Level : </b>'. $LevelDesc .'</td>
		</tr>
</table>';
	
echo $footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
//$mpdf->SetHTMLHeader($header);
//$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
	
}
table,td
{
	font-size:12px;
}

</style>
</head>
<body>

  <table id="myTable" class="table" width="100%">
    <thead>
        <tr>
            <th width="5%" style="text-align:center">Sr No.</th>
            <th width="5%" style="text-align:left">Course</th>
            <th width="60%" style="text-align:left">Eligible Course Name</th>
            
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
        if($ActionTyp=='1'){ $lvlCond='2';}  if($ActionTyp=='2'){ $lvlCond='1';}
        $SqlCourses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and CfCoId not in (SELECT CoId FROM `CtElgCourseParent` where Level='$lvlCond' and SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' )";
        $ResSqlCourses = fexecute($SqlCourses); 
        $CountSqlCourses = mysqli_num_rows($ResSqlCourses);
        while($DataSqlCourses=farray_fetch($ResSqlCourses))
        {
            $CfCoId=$DataSqlCourses['CfCoId'];
            $CoName=$DataSqlCourses['CoName'];
        }

        $SqlChkCou="select distinct(p.CoId) from CtElgCourseParent as p join CtElgCourseChild as c on p.ElgId=c.ElgId where p.SnNo='$sel_session' and p.SnSrNo='$SnSrNo' and p.FcId='$sel_faculty' and p.BrId='$brid' and p.Level='$ActionTyp'  and p.CoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1') and c.FcId='$EligiFac'";
        $ResChkCou = fexecute($SqlChkCou); unset($CfCoIdArr);
        while($DataChkCou=farray_fetch($ResChkCou))
        {   extract($DataChkCou);
            $CfCoIdArr[]=$DataChkCou['CoId'];
        }
        //print_r($CfCoIdArr);
        $implodeCfCoIdArr='"'.implode('","',$CfCoIdArr ).'"';
        $sql1="select CfCoId, CoName, CoCode, CfFcId from " . TABLE_COURSES . " where CfCoId in ($implodeCfCoIdArr ) and IsExamDept='1'";
        $ressql1=fexecute($sql1);
        $m_cnt=0;
    
        while($data=farray_fetch($ressql1))
        {
            extract($data);
            $CoName2=$data['CoName'];
            $CfCoId2=$data['CfCoId'];
            $CoCode=$data['CoCode'];
            $CfFcId=$data['CfFcId'];
    
            $ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and BrId='$brid' and Level='$ActionTyp' and CoId='$CfCoId2' limit 1","ElgId");
            $sqlCourse="select CoId, BrId from CtElgCourseChild where ElgId='$ElgId'";
            $ResCourse=fexecute($sqlCourse); 
            unset($ArrCoId);unset($ArrBrId);
            while($Cou=farray_fetch($ResCourse))
            {  
                $ArrCoId[]=$Cou['CoId'];
                $ArrBrId[]=$Cou['BrId'];
            }
        echo  $ImpoldeArrBrId='"'.implode('","',$ArrBrId ).'"';

            echo $sql="select CfCoId, CoName, CoCode, CfFcId from " . TABLE_COURSES . " where CfCoId in ( '" . implode($ArrCoId, "', '") . "' ) and IsExamDept='1'";
            $ressql=fexecute($sql);
            unset($ArrCoName);
            $count=0;
            while($rows=farray_fetch($ressql))
            {
                extract($rows);
                $ArrCoName[]=$CoName;
            
            }
            if($ActionTyp=='1')
            {
            ?> <tr>
                    <td width="5%" style="text-align:center;vertical-align: top;"><? echo ++$m_cnt;?></td>
                    <td width="5%" style="text-align:left;vertical-align: top;"><?echo $CoName2; ?></td>
                    <td  width="60%" style="text-align:left"><? 
                    foreach ($ArrCoName as $Ckey => $value) 
                    {
                        //echo $value."<br>";
                        echo ++$count.") ". $value."<br>";
                    }?></td>
                </tr>
            <?
            }


            if($ActionTyp=='2')
            {
                $sql_branch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId='$CfCoId2' and CfCoId!=''";
                $res_branch=fexecute($sql_branch);

                while($branch=farray_fetch($res_branch))
                    {
                    extract($branch);
                    $co_name=$CoName. ' ( ' .$branch_name. ' ) '."<br>";
                        
                        ?> 
                    <tr>
                        <td style="text-align:center;vertical-align: top;"><? echo ++$m_cnt;?></td>
                        <!--  <td><? echo $CoCode;?></td> -->
                        <td style="text-align:left;vertical-align: top;"><? echo $CoName2;?></td>
                            <td  width="60%" style="text-align:left"><? 
                        foreach ($ArrBrId as $Bkey => $Bvalue) 
                        {
                            //echo $value."<br>";
                            echo ++$count.") ". $Bvalue."<br>";
                        }?></td> 

                    </tr>
                <?
                }
            }
         //print_r($ArrBrId);
            
        }         
        ?>
    </tbody>
</table>

</body>
</html>
<?
/* $html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; */
?>