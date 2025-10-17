
<?php
require_once("../shared/shared_files.php");

function rand_string( $length ) 
{
    $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    return substr(str_shuffle($chars),0,$length);
}

$SqlCapUsers="select role_id, role_flag, role_description from RoleMaster where role_id IN ('CR1','CR2') and role_type='LOGIN' and role_flag IN ('CU','CV')"; //,'CR3','CD'
$ResCapUsers=fexecute($SqlCapUsers);
while($GetCapUsers=farray_fetch($ResCapUsers))
{
    extract($GetCapUsers);
    $ArrOfRoleId[]=$role_id;
    $ArrOfRoleFg[]=$role_flag;
    $ArrOfRoleDc[]=$role_description;
}
?>
<table class="table table-bordered">
    <tr>
        <td>Sr. No.</td>
        <td>College Code</td>
        <td>User</td>
        <td>Role</td>
        <td>User Name</td>
        <td>Password</td>
    </tr>
<?php
$SqlCollegeMaster="select * from Colleges where EntryStat='1' and CgId='582'"; //IN (Select distinct(CapCentId) from BundleMaster)
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    foreach($ArrOfRoleId as $Index => $RoleId)
    {
        $Counters++;
        $UserName=$CgCode.$RoleId;
        $DecPass=rand_string(8);
        $EncPass=base64_encode($DecPass);
        $FName=$ArrOfRoleDc[$Index];
        echo "<br>".$SqlLoginInsert="INSERT INTO `CtLogin`(`login_id`, `uname`, `upass`, `last_modify`, `CgCode`, `role_id`, `CgRegStat`) VALUES ('','$UserName','$EncPass','','$CgCode','$RoleId','N')";
        //$ResLoginInsert=fexecute($SqlLoginInsert);

        echo "<br>".$SqlUserInfo="INSERT INTO `CtUserInfo`(`Id`, `Fname`, `Mname`, `Lname`, `Gender`, `MobNo`, `EmailId`, `UsrName`, `EncPass`, `FcId`, `LevelId`, `CfCoId`, `CgId`, `IsActive`, `UsrDeptId`, `UsrRole`, `CreatedBy`, `LoginOtp`) VALUES ('','$FName','','','M','','','$UserName','$EncPass','|1|','|2|','','$CgId','1','|1|','$RoleId','','')";
        //$ResUserInfo=fexecute($SqlUserInfo);
        ?>
        <tr>
            <td><? echo $Counters; ?></td>
            <td><? echo $CgCode; ?></td>
            <td><? echo $FName; ?></td>
            <td><? echo $RoleId; ?></td>
            <td><? echo $UserName; ?></td>
            <td><? echo $DecPass; ?></td>
        </tr>
        <?php
    }
}
?>
</table>