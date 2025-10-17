<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$sel_session;
$lvlCond = $_REQUEST['ActionTyp'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$SnSrNo=GetSnSrNo($sel_session);

$faculty_code=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");

$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$LevelDesc=GetMasterName("CtCourseLevel",$sel_level);
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
$session_name=get_val("select SnName from Sessions where SnNo='$m_sel_session'","SnName");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

echo $header = '<table style="width: 100%;">
            <tr>
                <td width="10%">
                        <img src="../shared/images/logo_muhs.png" height="75" width="100" class="img" class="img-responsive">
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
            <td  style="font-size:12px;"><b>Course Level : </b>'. $LevelDesc .'</td>
            <td  style="font-size:12px;"><b>Course Name : </b>'. $course_name .'</td>
        </tr>
</table>';
    
echo $footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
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
  
    <table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th width="5%" style="text-align:center">Sr No.</th>
            <th width="10%">Course Code</th>
            <th width="60%">Course Name</th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
        $SnSrNo=GetSnSrNo($sel_session);
    
        $ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' and EntryTyp='2'  limit 1","ElgId");
         ?><input type="hidden" name="HiddenElgId[]" id="HiddenElgId[]" value="<? echo $ElgId; ?>"><?
        
        $sqlCourse="select CoId,BrId from CtElgCourseChild where ElgId='$ElgId'";
        $ResCourse=fexecute($sqlCourse);
        while($Cou=farray_fetch($ResCourse))
        {  $ArrCoId[]=$Cou['CoId']; $ArrBrId[]=$Cou['BrId'];}


        if($ActionTyp=='1'){ $lvlCond='2';}  if($ActionTyp=='2'){ $lvlCond='1';}
        $sqlval="select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and Level='$lvlCond'  and EntryTyp='2'";
        $Resval=fexecute($sqlval);unset($ArrValCou);
        while($val=farray_fetch($Resval))
        {  
            $valElgId=$val['ElgId'];
            $sqlvalco="select CoId from CtElgCourseChild where ElgId='$valElgId'";
            $Resvalco=fexecute($sqlvalco);
            while($valco=farray_fetch($Resvalco))
            {
                $ArrValCou[]=$valco['CoId'];
            } 

        }
        
        $ImpoldeArrValCou='"'.implode('","',$ArrValCou ).'"';
        $ImpoldeArrCoId='"'.implode('","',$ArrCoId ).'"';
         $sql="select CfCoId, CoName,CoCode from " . TABLE_COURSES . " where  IsExamDept='1' and CfCoId not in ($ImpoldeArrValCou) and CfCoId not in ($sel_course) and CfCoId in ($ImpoldeArrCoId)";
        
        $ressql=fexecute($sql);
        $m_cnt=0;
        while($rows=farray_fetch($ressql))
        {
           extract($rows);

           if($ActionTyp=='1')
           {?>
                <tr>
                    <td style="text-align:center"><? echo ++$m_cnt;?></td>
                    <td><? echo $CoCode;?></td>
                    <td><? echo $CoName;?></td>
                </tr><?
            }
            if($ActionTyp=='2')
            {
               echo $sql_branch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId='$CfCoId' and CfCoId!=''";
                $res_branch=fexecute($sql_branch);
                while($branch=farray_fetch($res_branch))
                {
                   extract($branch);
                    $co_name=$CoName. ' ( ' .$branch_name. ' ) ';
                   ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$m_cnt;?></td>
                        <td><? echo $CoCode;?></td>
                        <td><? echo $co_name;?></td>
                    </tr><?

                }
            }?>

            <?

        }
        ?>
    </tbody>
</table>

</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>