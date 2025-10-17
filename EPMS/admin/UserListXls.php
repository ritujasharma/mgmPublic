<?php 
require_once("../shared/shared_files.php");
extract($_POST);
$UsrRole =$_POST['user_type'];
$UsrDeptId =$_POST['UsrDeptId'];
$role_description = get_val("select role_description from RoleMaster where role_id = '$UsrRole'","role_description");

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=UserDetails.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

?>
<table border='1' style=' border-collapse: collapse;'>
    <thead>
        <tr>
            <th>User Type</th>
            <th>Faculty</th>
            <th>Course Level</th>
            <th>Course</th>
            <th>Branch - Pattern</th>
            <th>College</th>
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Mobile No</th>
            <th>Email Id</th>
            <th>Gender</th>
            <th>Username</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        function getNamesWithConditions($ids, $type) {
            $id_array = explode("|", $ids);
            $nameArray = array_map(function($id) use ($type) {
                return GetMasterName($type, $id);
            }, $id_array);
        
            $totalNames = count($nameArray);
            $result = '';
            foreach ($nameArray as $index => $name) {
                $result .= $name;
                if ($index < $totalNames - 2) { // Keep this logic to match your original intent
                    if ($index > 0) {
                        $result .= "<hr>";
                    }
                }
            }
            return $result;
        }
        $setSql = "SELECT * FROM `CtUserInfo` WHERE `UsrRole`='$UsrRole' AND `UsrDeptId` = '|$UsrDeptId|'";  
        $setRec = fexecute($setSql);
        $count=fnum_rows($setRec);
		while ($data=farray_fetch($setRec)) 
		{ 
            extract($data);

            $faculties = getNamesWithConditions($FcId, "Faculty");
            $brnames = getNamesWithConditions($CfBrId, "branch");
            $conames = getNamesWithConditions($CfCoId, "Courses");
            $levelnames = getNamesWithConditions($LevelId, "CtCourseLevel");
            
            $CollegeName = GetMasterName("Colleges", $CgId);

            $SqlCoLvl="select LevelId, LevelName from CtCourseLevel where EntryStat='E'";
            $test = PasswordDecryption($EncPass, '{smb22');
            ?>
            <tr>
                <td><?php echo $role_description;?></td>
                <td><?php echo $faculties;?></td>
                <td><?php echo $levelnames;?></td>
                <td><?php echo $conames;?></td>
                <td><?php echo $brnames;?></td>
                <td><?php echo $CollegeName;?></td>
                <td><?php echo $Fname;?></td>
                <td><?php echo $Mname;?></td>
                <td><?php echo $Lname;?></td>
                <td><?php echo $MobNo;?></td>
                <td><?php echo $EmailId;?></td>
                <td><?php echo $Gender;?></td>
                <td><?php echo $UsrName;?></td>
            </tr>
        <?php }
        ?>
       
    </tbody>
</table>
