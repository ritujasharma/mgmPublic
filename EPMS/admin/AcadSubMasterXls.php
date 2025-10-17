<?
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
// $ExmName=GetExmName('1');
// $SnName=GetSnName('1'); 

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AcadSubMaster.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h3>"; 
echo "<h4>ACADEMIC SUBJECT LIST</h4>";
// echo "<h4><b>All Theory Center Details</b></h4>";
// echo "<h4>Faculty: ".$Faculty. "</h4>";
// echo "<h4>Course Level: ".$courselevel. "</h4>";

?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="50%">Faculty</th>
            <th width="50%">Course</th>
            <th width="50%">Course Level</th>
            <th width="50%">Department</th>
            <th width="50%">Subject Name</th>
            <th width="50%">Approved Status</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SFacId=get_val("select SFacId from Faculty where CfFacId='$sel_faculty' limit 1","SFacId");
        $condition="";
        if($sel_faculty!="")
        {
            $condition=" and CfFacId='$sel_faculty'";
            if($sel_course!="")
            {
                $condition=$condition." and CfCoId='$sel_course'";
                if($sel_level!="")
                {
                    $condition=$condition." and DeptLvl='$sel_level'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                elseif($sel_branch!="")
                {
                    $condition=$condition." and CfBrId='$sel_branch'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                if ($EmId!="") 
                {
                   $condition=$condition." and EmId='$EmId'";
                }
            }
        }

		if(PARAM_CONFIG_MODE!='MUHS' and $sel_dept=='')
		{
			die();
		}
		
        $sql="select Id, EsName, IsAprov, CfFacId, DeptLvl, CfCoId, DeptId from CtAcadSub where IsActive='1' $condition and EntryStat='1'";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);
            $Status="Yes";
            if($IsAprov=="0"){
                $Status="No";
            }
            $Faculty=GetMasterName('Faculty',$CfFacId);
            $course=GetMasterName('Courses',$CfCoId);
			$courselevel=GetMasterName('CtCourseLevel',$DeptLvl);
			$department=GetMasterName('CtDeptMaster',$DeptId);
            ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $Faculty;?></td>
                <td><?echo $course;?></td>
                <td><?echo $courselevel;?></td>
                <td><?echo $department;?></td>
                <td><?echo $EsName;?></td>
                <td style="text-align:center"><?echo $Status;?></td>
                
            </tr>
        <?}?>
    </tbody>
</table><br>
