<?php
require_once("../shared/shared_files.php");

// $SqlSchools="select CgId as SchoolId from Colleges";
// $ResSchools=fexecute($SqlSchools);
// while($GetScholls=farray_fetch($ResSchools))
// {
//     extract($GetScholls);

//     $insert_code_college_sessions_relationship="insert into code_college_sessions_relationship (`id`, `code_id`, `college_id`, `sn_no`, `is_active`) values ('','1',$SchoolId,'1','1')";
//     $result_code_college_sessions_relationship=fexecute($insert_code_college_sessions_relationship);
// }

// $SqlCenter="select CenterId, CenterCode, CenterName from CenterMasterSeba";
// $ResCenter=fexecute($SqlCenter);
// while($GetCenter=farray_fetch($ResCenter))
// {
//     extract($GetCenter);

//     $CheckDuplicate=get_val("select CgId from Colleges where CgName='$CenterName' limit 1","CgId");
    
//     if($CheckDuplicate!='')
//     {
//         $UpdateColleges="update Colleges set CfCgOtherCode='$CenterCode' limit 1";
//         $ResultColleges=fexecute($UpdateColleges);

//         $SchoolId=$CheckDuplicate;
//     }
//     else 
//     {
//         $SqlInsertIntoColleges="insert into Colleges (`CgId`, `CgUnivId`, `CgCode`, `CgName`, `CgShName`, `CgOnlyCent`, `CfTnId`, `TnCode`, `TnName`, `CfDsId`, `DsCode`, `DsName`, `CfAdd1`, `CfAdd2`, `CfPinCod`, `CfDivision`, `CfFcId`, `CfCgType`, `CfCgTypeAcad`, `CfCgAffilationNo`, `CfCgPrinName`, `CfCgPrinContact`, `CfCgPrinEmail`, `CfCgWeb`, `CfCgOtherCode`, `CfBhiseCode`, `CfCgFax`, `CfCgAffTo`, `CfCgAffStat`, `CfCgStat`, `CfCgCate`, `CfCgMin`, `CfCgEst`, `CfCgActiveStat`, `CgNameMrth`, `CgAddressMrth`, `PrincipalNameMrth`, `PrincipalContactMrth`, `EntryBy`, `EntryStat`, `EntryTime`) values ('', '', '$CenterCode', '$CenterName', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$CenterCode', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '1', '$CurrentTime')";
//         $ResInsertIntoColleges=fexecute($SqlInsertIntoColleges);

//         $SchoolId=$conn->insert_id;
//     }

//     $insert_code_college_sessions_relationship="insert into code_college_sessions_relationship (`id`, `code_id`, `college_id`, `sn_no`, `is_active`) values ('','2',$SchoolId,'1','1')";
//     $result_code_college_sessions_relationship=fexecute($insert_code_college_sessions_relationship);
// }

$SqlFetchCenter="select college_id from code_college_sessions_relationship where code_id='2' and sn_no='1' and is_active='1' and college_id='972'";
$ResFetchCenter=fexecute($SqlFetchCenter);
while($GetFetchCenter=farray_fetch($ResFetchCenter))
{
    extract($GetFetchCenter);
    $GetCenterCgCode=get_val("select CfCgOtherCode from Colleges where CgId='$college_id' limit 1","CfCgOtherCode");

    $UpdateCenterId="update ";
}
?>