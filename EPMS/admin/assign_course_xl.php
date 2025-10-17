<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$GetSnYear = GetSnName($sel_session);
$Faculty = GetMasterName('Faculty',$sel_faculty);
$CourseLevel = GetMasterName('CtCourseLevel',$sel_level);
$Region = get_val("select DivName from ". TABLE_DIVISION ." WHERE DivId='$sel_division'",'DivName');
$District = get_val("select DsName from ". TABLE_DISTRICT . " WHERE CfDivId='$sel_division' AND CfDsId='$sel_district' and DsStat='1'",'DsName');
// $College = GetMasterName('Colleges',$sel_college);
$College=get_val("SELECT concat(CgCode,' - ',CgName) as CgName from Colleges where CfFcId LIKE '%|$sel_faculty|%' AND CgId='$sel_college'","CgName");
$IntakeTyp = get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='QuotaTy' AND CdId='$QuataAssiTy'","CdDesc");


header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AssignCourse.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
?>
<!DOCTYPE html>
<html>
<body>
	<table border="1" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td colspan='2' style="padding:5px 8px; font-size:12px;"><b>Academic Year : </b><?php echo $GetSnYear; ?></td>
            <td style="padding:5px 8px; font-size:12px;"><b>Faculty : </b><?php echo $Faculty; ?></td>
        </tr>
        <tr>
            <td colspan='2' style="padding:5px 8px; font-size:12px;"><b>Course Level : </b><?php echo $CourseLevel; ?></td>
            <td style="padding:5px 8px; font-size:12px;"><b>Intake Type : </b><?php echo $IntakeTyp; ?></td>
        </tr>
        <tr>
            <td colspan='2' style="padding:5px 8px; font-size:12px;"><b>Region : </b><?php echo $Region; ?></td>
            <td style="padding:5px 8px; font-size:12px;"><b>District : </b><?php echo $District; ?></td>
        </tr>
        <tr>
            <td style="padding:5px 8px; font-size:12px;" colspan="3"><b>College: </b><?php echo $College; ?>
        </td>
        </tr>
    </tbody>
</table>
<br>
<table border="1" style="font-size:12px;border-collapse: collapse;">
        <thead>
            <tr>
                <td width="10%" style="text-align:center;"><b>Sr No.</b></td>
                <td width="90%"><b>Course Name</b></td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td width="10%" style="text-align:center;vertical-align: middle;"><?echo ++$Count;?></td>
                <td width="90%">
                     <table border="1" width="100%" style="font-size:12px;border-collapse: collapse;" >
                        <thead>
                            <tr>
                                <td width="75%"><b>Course/Branch Name</b></td>
                                <td width="25%" align="center"><b>InTake Capacity</b></td>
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
                                            <td><? echo $co_name;?></td>
                                            <td> <?echo $CCgIntake;?></td>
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
                                                <td ><? echo $co_name;?></td>
                                                <td align="center"><?echo $CgIntake;?> </td>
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
</body>
</html>