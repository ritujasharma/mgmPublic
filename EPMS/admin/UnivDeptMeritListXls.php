<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$MCaptSchmId=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnSrNo<='$SnSrNo' and FcId='$sel_faculty' and CfCoId='$sel_course' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");

$SqlFetchStudent="select * from UnivDeptMeritMaster where SnNo='$sel_session' and CfCoId='$sel_course' and CgId='$sel_college' and StuUniqId IN (select distinct StuUniqId from MarkCaptStuQual where QualUniType='$QualUniType' and SnNo='$sel_session') order by Tie1 desc, Tie2 desc, DateOfBirth desc";
$ResFetchStudent=fexecute($SqlFetchStudent);  
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=University_Department_Merit_List.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$SnName=get_val("select SnYear as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$CoName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");

?>
<table border='0'>
    <tr nowrap>
        <th colspan="9" style='text-align:center'><? echo UNIVERSITY_NAME; ?></th>
    </tr>
    <tr nowrap>
        <th colspan="9" style='text-align:center'><? echo $CgName; ?></th>
    </tr>
    <tr nowrap>
        <th colspan="9" style='text-align:center'><? echo $CoName. " Admissions ".$SnName; ?></th>
    </tr>
    <tr nowrap>
        <th colspan="9" style='text-align:center'>Final Merit List for <? echo UNIVERSITY_NAME; ?> Students</th>
    </tr>
</table>
<table border='1' style=' border-collapse: collapse;'>
    <tr>
        
    </tr>
    <tr>
        <th style='text-align:center'>Merit No.</th>
        <th style='text-align:left'>Name of the Student</th>
        <th style='text-align:left'>Category</th>
        <th style='text-align:center'>Marks Obtd. (5th & 6th Sem)</th>
        <th style='text-align:center'>Total Marks (5th & 6th Sem)</th>
	    <th style='text-align:center'>Percentage ( % )</th>
        <th style='text-align:center'>Marks in Theory (5th & 6th Sem)</th>
        <th style='text-align:center'>No. of attempts</th>
        <th style='text-align:left'>Preference</th>
    </tr>
<?
    while($GetFetchStudent=farray_fetch($ResFetchStudent))
    {
        extract($GetFetchStudent);
        $PrefId=get_val("select PrefId from `UnivDeptPrefMaster` where ModuleId='1' and StuUniqId='$StuUniqId' and SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CgId='$sel_college' and PrefStat='1' and EntryStat='E' limit 1","PrefId");

        unset($ArrCfBrId);
        unset($ArrCfBrName);
        $SqlUnivDeptPrefChild="select a.CfBrId, (select branch_name from branch where CfBrId=a.CfBrId) as CfBrName from UnivDeptPrefChild as a where a.PrefId='$PrefId' and a.MCaptSchmId='$MCaptSchmId' and a.ChildPrefStat='1' and a.EntryStat='E'";
        $ResUnivDeptPrefChild=fexecute($SqlUnivDeptPrefChild);
        while($Row=farray_fetch($ResUnivDeptPrefChild))
        {
            $ArrCfBrId[]=$Row['CfBrId'];
            $ArrCfBrName[]=$Row['CfBrName'];
        }

        $SqlStuPersInfo="select StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuBirthDate, StuGender from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
        $ResStuPersInfo=fexecute($SqlStuPersInfo);
        $GetStuPersInfo=farray_fetch($ResStuPersInfo);
        extract($GetStuPersInfo);
        
        $StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");

        $SqlMarkCaptStuQual="select MarkObt, MarkTot, Percent from MarkCaptStuQual where StuUniqId='$StuUniqId' and SnNo='$sel_session' and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and HeadId='1' and StuMarkExmStat='1' and EntryStat='E' limit 1";
        $ResMarkCaptStuQual=fexecute($SqlMarkCaptStuQual);
        $RowMarkCaptStuQual=farray_fetch($ResMarkCaptStuQual);
        $MarkObt=$RowMarkCaptStuQual['MarkObt'];
        $MarkTot=$RowMarkCaptStuQual['MarkTot'];
        $Percent=$RowMarkCaptStuQual['Percent'];

        $MarkObtTH=get_val("select MarkObt from MarkCaptStuQual where StuUniqId='$StuUniqId' and SnNo='$sel_session' and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and HeadId='2' and StuMarkExmStat='1' and EntryStat='E' limit 1","MarkObt");
        $AtmptCnt=get_val("select sum(ExmAtmpt) as AtmptCnt from MarkCaptStuExm where StuUniqId='$StuUniqId' and MCaptSchmId='$MCaptSchmId' and HeadId='1' and StuMarkExmStat='1' and EntryStat='E'","AtmptCnt");
?>
    <tr>
        <td style="text-align:center"><? echo ++$Counter; ?></td>
        <td style="text-align:left"><? echo $StuLastNameEng." ".$StuFirstNameEng." ".$StuMidNameEng." ".$StuMothNameEng; ?></td>
        <td style="text-align:left"><? echo $StuCaste; ?></td>
        <td style="text-align:center"><? echo $MarkObt; ?></td>
        <td style="text-align:center"><? echo $MarkTot; ?></td>
        <td style="text-align:center"><? echo $Percent; ?></td>
        <td style="text-align:center"><? echo $MarkObtTH; ?></td>
        <td style="text-align:center"><? echo $AtmptCnt; ?></td>
        <td style="text-align:left"><? echo implode(" / ",$ArrCfBrName); ?></td>
    </tr>
<?
    } 
?>
</table>
