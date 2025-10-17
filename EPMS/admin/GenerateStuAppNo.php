<?php
require_once("../shared/shared_files.php");
if (PARAM_CONFIG_MODE=="BATU") 
{
    echo $Sql="SELECT a.StuSnNo,b.StuAcadEmId,b.StuAcadCgId,a.StuUniqId,b.StuAcadFacId,b.StuAcadCoId,a.StuId FROM `TabStuPersonal` as a join TabStuAcademic as b  on a.StuId=b.StuId where StuAppNo='' and a.StuStat='1' and a.EntryStat IN ('A','7','8') order by b.StuAcadCgId,b.StuAcadEmId asc"; 
    $res=fexecute($Sql);
    while($data=farray_fetch($res))
    {
        extract($data);
        echo "<br>".$StuId;
        ////GenerateStuAppNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuUniqId,$StuId);
    }
}

/*require_once("../shared/shared_files.php");
$SnNo='1'; 
$EmId='1'; 
$CgId='1'; */

// Function to Generate Application Serial Number 
/*function GenerateStuAppNo1($SnNo,$EmId,$CgId)
{
    //check for duplicate counter for
    $ChkDupStuAppSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' limit 1","CId");
    if($ChkDupStuAppSrNo=='')
    {
        $InsStuAppSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'StuAppSrNo', '1', '0')"; 
        $ResStuAppSrNoCounter=fexecute($InsStuAppSrNoCounter);
    }

    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    $A= substr($SnYear,2,2);
    $B= substr($SnYear,7,9);
    
    $AcdYear= $A.$B;

    $k=3;
    $Lock=rand();
    
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $StuAppSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            
        }
    }
 
    ///$SqlTabStuPersonal="SELECT * from  TabStuPersonal as a  join TabStuAcademic as b on a.StuUniqId=b.StuUniqId  and a.StuStat=b.StuStat where a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1' and a.StuAppNo='' and a.EntryStat='6'";

    echo $SqlTabStuPersonal="SELECT * from  TabStuPersonal as a  join TabStuAcademic as b on a.StuUniqId=b.StuUniqId  and a.StuStat=b.StuStat where a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1' and a.StuAppNo=''";die();

    $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
    while($GetResult=farray_fetch($ResTabStuPersonal))
    {
        extract($GetResult);
        $paddedNum = sprintf("%05d", $StuAppSrNoCounter);
        $StuAppNumber=$AcdYear.$paddedNum; 
        echo"<br>".$UpdateTabStuPersonal="update TabStuPersonal set StuAppNo='$StuAppNumber' where StuSnNo='$SnNo' and StuUniqId='$StuUniqId' and StuId='$StuId' and StuAppNo=''";
        $ResUpdate=fexecute($UpdateTabStuPersonal);
        ++$StuAppSrNoCounter;
    }
    
    $SqlLockCounter="update counter set CounterLock='0', Counter='$StuAppSrNoCounter' where CSnNo='$SnNo' and CounterFor='StuAppSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
}

GenerateStuAppNo1($SnNo,$EmId,$CgId);*/
?>