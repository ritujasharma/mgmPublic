<?php
session_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);

$GetSnYear = GetSnName($sel_session);
$Faculty = GetMasterName('Faculty',$sel_faculty);
$CourseLevel = GetMasterName('CtCourseLevel',$sel_level);
$Region = get_val("select DivName from ". TABLE_DIVISION ." WHERE DivId='$sel_division' limit 1",'DivName');
$District = get_val("select DsName from ". TABLE_DISTRICT . " WHERE CfDivId='$sel_division' AND CfDsId='$sel_district' and DsStat='1' limit 1",'DsName');
if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $FacCondiForClg=" CfFcId='$sel_faculty' AND ";
}
else 
{
    $FacCondiForClg=" CfFcId LIKE '%|$sel_faculty|%' AND ";
}
$College=get_val("SELECT concat(CgCode,' - ',CgName) as CgName from Colleges where $FacCondiForClg CgId='$sel_college' limit 1","CgName");
$IntakeTyp = get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='QuotaTy' AND CdId='$QuataAssiTy' limit 1","CdDesc");

extract($_POST);
require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,10,10);
$mpdf->SetDisplayMode('fullpage');
ob_start();
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
        </tr>
        <tr>
            <td style="padding:5px 8px; font-size:12px;"><b>Academic Year : </b>'.$GetSnYear.'</td>
            <td style="padding:5px 8px; font-size:12px;"><b>Faculty : </b>'.$Faculty.'</td>
        </tr>
        <tr>
            <td style="padding:5px 8px; font-size:12px;"><b>Course Level : </b>'.$CourseLevel.'</td>
            <td style="padding:5px 8px; font-size:12px;"><b>Intake Type : </b>'.$IntakeTyp.'</td>
        </tr>
        <tr>
            <td style="padding:5px 8px; font-size:12px;"><b>Region : </b>'.$Region.'</td>
            <td style="padding:5px 8px; font-size:12px;"><b>District : </b>'.$District.'</td>
        </tr>
        <tr>
            <td style="padding:5px 8px; font-size:12px;" colspan="2"><b>College: </b>'.$College.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.mytable tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
    font-size:12px!important;
}
table.head tr td { background: #eee; }
.inner_table { }
.block { display: block; }
</style>
</head>
<body>
    <div class="container-fluid">
    <table border="1" class="table mytable table-hover" width="100%" style="font-size:12px;border-collapse: collapse;">
        <thead>
            <tr>
                <td width="10%" style="text-align:center;padding: 5px 5px;"><b>Sr No.</b></td>
                <td width="90%" style="padding: 5px 5px;"><b>Course Name</b></td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align:center;"><?echo ++$Count;?></td>
                <td >
                     <table class="table mytable table-hover" width="100%" style="font-size:12px;border-collapse: collapse;margin: 10px 5px;" >
                        <thead>
                            <tr>
                                <td width="75%" style="padding: 5px 5px;"><b>Course/Branch Name</b></td>
                                <td width="25%" style="padding: 5px 5px;" align="center"><b>InTake Capacity</b></td>
                            </tr>
                        </thead>
                        <tbody>
                            <?
                            $sql_intake="SELECT CfCoId,CoName,CoCode from " . TABLE_COURSES . " where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and CfCoId not in (select CfCoId from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl!='$QuataAssiTy' and CfLevelId='$sel_level') ";
                            $res_intake=fexecute($sql_intake);
                            $m_cnt=0;
                            while($rows=farray_fetch($res_intake))
                            {
                                $co_id=$rows['CfCoId'];
                                $co_name=$rows['CoName'];
                                $CoCode=$rows['CoCode'];
                                if($QuataAssiTy=='1')//course Level
                                {
                                    $CCgIntake=get_val("select Intake from " . TABLE_COCOLLEGES . " where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$co_id' and CfIntkLvl='1' and CfBrId='0' and CfLevelId='$sel_level' limit 1","Intake");
                                    if(!empty($CCgIntake))
                                    {?>
                                        <tr>
                                            <td style="padding: 5px 5px;"><? echo $co_name;?></td>
                                            <td style="padding: 5px 5px;" align="center"> <?echo $CCgIntake;?></td>
                                        </tr><?
                                    }    
                                }
                                if($QuataAssiTy=='2')
                                {
                                    // All branch of course
                                    $SqlBranch="SELECT CfBrId, branch_name FROM " . TABLE_BRANCH . " where CfCoId='$co_id' and CfCoId!=''";
                                    $ResBranch=fexecute($SqlBranch);
                                    while($RowBranch=farray_fetch($ResBranch))
                                    {
                                        extract($RowBranch);
                                        $co_name1=$rows['CoName'];
                                        $ArrBranchId[] = $CfBrId;
                                        $ArrBranchName[] = $branch_name;
                                        $AssignedCoBr = get_val("SELECT CfBrId FROM " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl='$QuataAssiTy' and CfBrId='$CfBrId' and CfLevelId='$sel_level'","CfBrId");
                                        if($CfBrId == $AssignedCoBr)
                                        {
                                            $co_name=$co_name1. ' ( ' .$branch_name. ' ) ';
                                            $CgIntake=get_val("select Intake from " . TABLE_COCOLLEGES . " where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$co_id' and CfIntkLvl='$QuataAssiTy' and CfBrId='$CfBrId' and CfLevelId='$sel_level'  limit 1","Intake");?>
                                            <tr>
                                                <td style="padding: 5px 5px;"><? echo $co_name;?></td>
                                                <td style="padding: 5px 5px;"align="center"><?echo $CgIntake;?> </td>
                                            </tr><? 
                                        }
                                    }
                                }
                            }?>
                        </tbody>
                    </table>
                </td>
            </tr> 
        </tbody>
    </table>
</div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>