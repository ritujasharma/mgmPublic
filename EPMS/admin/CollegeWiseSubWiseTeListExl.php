<?php
ini_set ('max_execution_time', 1200000); 
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CollegeWiseSubjectWiseTeacherList.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
?>
<p><b>Academic Subject :</b> <? echo $subName=get_val("SELECT EsName FROM `CtAcadSub` where Id='$sel_subject' limit 1","EsName"); ?> </p>
   
<table id="myTable" class="table table-hover" border="1">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            
            <th>Name of Faculty </th>
            <th>Course level (all )</th>
            <th>Name of college</th>
            <th>Name of teacher</th>
            <th>Mobile Number</th>
            <th>Email Id</th>
            <th>Subject Name</th>
        </tr>
    </thead>
    <?php
    $sqlFac="SELECT CfFacId,FcDesc FROM `Faculty` where EntryStat='1'";
    $resFac=fexecute($sqlFac);
    while ($facData=farray_fetch($resFac)) 
    {
        extract($facData);
        $ArrOfFac[$CfFacId]=$FcDesc;
    }
    $sqlCoLevel="SELECT LevelId,LevelDesc FROM `CtCourseLevel` where EntryStat='E'";
    $resCoLevel=fexecute($sqlCoLevel);
    while ($CoLevelData=farray_fetch($resCoLevel)) 
    {
        extract($CoLevelData);
        $ArrOfCoLevel[$LevelId]=$LevelDesc;
    }
    $sqlCollege="SELECT CgId,CgName FROM `Colleges` where CfCgAffStat='CA' and EntryStat='1'";
    $resCollege=fexecute($sqlCollege);
    while ($collData=farray_fetch($resCollege)) 
    {
        extract($collData);
        $ArrOfCollege[$CgId]=$CgName;
    }
    $CtacadSubMaster="SELECT Id,EsName FROM `CtAcadSub` where EntryStat='1'";
    $resCtAcad=fexecute($CtacadSubMaster);
    while ($SubData=farray_fetch($resCtAcad)) 
    {
        extract($SubData);
        $SubNameArr[$Id]=$EsName;
    }
    $Sub=array_filter(explode("|", $sel_subject));
    $sqlTeacherData="SELECT t.TeacherId,t.FullName,t.MiddleName,t.LastName,t.CfFacId,t.CgId,t.Mobile,t.EmailId,ta.AcadDeptLvl,ta.CurrAcadTeachSub FROM TeacherProfile as t inner join TeacherAcad as ta on t.TeacherId=ta.TeacherId where t.CgId='$sel_college' and t.CfFacId='$sel_faculty' and ta.CurrAcadTeachSub in ( '" . implode($Sub, "', '") . "' )";
    $resTeacherData=fexecute($sqlTeacherData);
    ?>
    <tbody id="myTableBody">
    <?php 
    $SrNo=0;
    while ($DataTeacher=farray_fetch($resTeacherData)) 
    {
         extract($DataTeacher);
    ?>
        <tr>
            <td><?echo ++$SrNo;?></td>
            
            <td><?php echo $ArrOfFac[$CfFacId]; ?></td>
            <td><?php echo $ArrOfCoLevel[$AcadDeptLvl]; ?></td>
            <td><?php echo $ArrOfCollege[$CgId]; ?></td>
            <td><?echo $FullName." ".$MiddleName." ".$LastName;?></td>
            <td><?echo $Mobile;?></td>
            <td><?echo $EmailId;?></td>
            <td><?echo $SubNameArr[$CurrAcadTeachSub]; ?></td>
        </tr>
    <?}
    if ($SrNo==0) 
    {
        ?>
        <tr><td align="center" colspan="8"><p style="color: red;">No Records found..!</p></td> </tr>
        <?
    }
    ?>
    </tbody>
</table>
