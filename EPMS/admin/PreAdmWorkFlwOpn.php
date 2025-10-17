<?php
$ChkDup=get_val("select CId from counter where ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMSEATNO' and EmId='-11' and CgId='-11' AND CfCoId='-11' limit 1","CId");
if($ChkDup=='')
{
    $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
    ('$sel_session', '$ArrAdmModeId[0]', '-11', '-11', '-11', '-11', '-11', 'PREADMSEATNO', '0', '0')";
    $ResCounter=fexecute($InsCounter);
}
?>