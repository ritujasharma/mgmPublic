
<?

require_once("../shared/shared_files.php");
echo $Sql="SELECT a.StuSnNo,b.StuAcadEmId,b.StuAcadCgId,a.StuUniqId,b.StuAcadFacId,b.StuAcadCoId,a.StuId FROM `TabStuPersonal` as a join TabStuAcademic as b  on a.StuId=b.StuId where (StuEnrollNo='' or StuEnrollNo is NULL) and a.StuStat='1' and a.EntryStat='8' order by b.StuAcadCgId,b.StuAcadEmId asc"; 
$res=fexecute($Sql);
while($data=farray_fetch($res))
{
    extract($data);
    GenerateEnrollNo($StuSnNo,$StuAcadEmId,$StuAcadCgId,$StuId);
}
/* $SnNo='1'; 
$EmId='1'; 
$CgId='1'; 
$StuId=''; */
//$RgNo='2019000528'; 
/* function GenerateEnrollNo($SnNo,$EmId,$CgId,$RgNo)
{

    //check for duplicate counter for

    $ChkDupEnrollSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' limit 1","CId");
    if($ChkDupEnrollSrNo=='')
    {
        $InsEnrollSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'EnrollSrNo', '1', '0')"; 
        $ResEnrollSrNoCounter=fexecute($InsEnrollSrNoCounter);
    }
    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    $A= substr($SnYear,2,2);
    $B= substr($SnYear,7,9);
    
    $AcdYear= $A.$B; 
    $k=3;
    $Lock=rand();
   
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $EnrollSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            
        }
      
    }
  
    $SqlTabStuPersonal="select distinct(a.StuUniqId), a.StuId, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1' and a.EntryStat='7'";
    $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
    while($GetResult=farray_fetch($ResTabStuPersonal))
    {
        extract($GetResult);
        $paddedNum = sprintf("%05d", $EnrollSrNoCounter);
        echo   "<br>".++$Count ." ->".$EnrollNumber=$AcdYear.$paddedNum; 
        echo $UpdateTabStuPersonal="update TabStuPersonal set StuEnrollNo='$EnrollNumber' where StuSnNo='$SnNo' and  EntryStat='7' and StuUniqId='$StuUniqId' ";
        $ResUpdate=fexecute($UpdateTabStuPersonal);
        ++$EnrollSrNoCounter;
    }
    
    $SqlLockCounter="update counter set CounterLock='0', Counter='$EnrollSrNoCounter' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
}

echo GenerateEnrollNo($SnNo,$EmId,$CgId,$RgNo); */


/* function GenerateEnrollNoNew($SnNo,$EmId,$CgId,$StuId)
{
    //check for duplicate counter for

    $ChkDupEnrollSrNo=get_val("select CId from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' limit 1","CId");
    if($ChkDupEnrollSrNo=='')
    {
        $InsEnrollSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('$SnNo', '-11', '-11', '-11', '-11', '-11', '-11', 'EnrollSrNo', '1', '0')"; 
        $ResEnrollSrNoCounter=fexecute($InsEnrollSrNoCounter);
    }

    //fetch snyear out of the function and pass it as a parameter
    $SnYear=get_val("select SnYear from Sessions where SnNo='$SnNo' limit 1","SnYear");
    $A= substr($SnYear,2,2);
    $B= substr($SnYear,7,9);
    
    $AcdYear= $A.$B; 
    $k=3;
    $Lock=rand();
    
    for($i=0;$i<$k;$i++)
    {
        $SqlLockCounter="update counter set CounterLock='$Lock' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock='0' and EmId='-11' limit 1";
        $ResLockCounter=fexecute($SqlLockCounter);

        $GetLockStat=get_val("select CounterLock from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","CounterLock");
        if($GetLockStat!=$Lock)
        {
            $k=$k+1;
        }
        elseif($GetLockStat==$Lock)
        {
            $k=0;
            $EnrollSrNoCounter=get_val("select Counter from counter where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1","Counter");
            
        }
    }
	
	$GetUniCode=get_val("select UnivBoardCode from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardCode");
    $GetUniId=get_val("select UnivBoardDisId from UnivBoardMaster where UnivBoardIsHome='1' limit 1","UnivBoardDisId");
   
    // NO NEED OF THOS QUERY, ADD UNIQUE ID AS A PARAMETER IN FUNCTION INSTEAD
    // NO NEED TO FETCH StuRgNo column, not used below
    $SqlTabStuPersonal="select distinct(a.StuUniqId), a.StuId, a.StuRgNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode, b.StuAcadFacId, b.StuAcadCoId, b.StuAcadCgId from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$SnNo' and a.StuStat='1' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$CgId' and a.StuStat='1' and b.StuStat='1' and a.StuId='$StuId' and StuEnrollNo is null";
    $ResTabStuPersonal=fexecute($SqlTabStuPersonal);
    while($GetResult=farray_fetch($ResTabStuPersonal))
    {
        extract($GetResult);
        $paddedNum = sprintf("%06d", $EnrollSrNoCounter);
        $EnrollNumber= $GetUniCode.$GetUniId."W".$B.$paddedNum;
        if(PARAM_CONFIG_MODE=="SRTMU")
        {
            //extra --> add this into function parameter
            $GetFacCode=get_val("select FcCode from Faculty where CfFacId='$StuAcadFacId' limit 1","FcCode");

            //extra --> add this into function parameter
            $GetCoCode=get_val("select CoCode from Courses where CfCoId='$StuAcadCoId' limit 1","CoCode");

            //extra --> add this into function parameter
            $GetClgCode=get_val("select CgCode from Colleges where CgId='$StuAcadCgId' limit 1","CgCode");

            //extra --> add this into function parameter
            $GetEmSrNo=get_val("select EmSrNo from Exams where EmId='$StuAcadEmId' limit 1","EmSrNo");
            
            $ClgCode=substr($GetClgCode,2,10);
            //$EnrollNumber= $GetFacCode.$GetCoCode.$B.$GetClgCode.$StuGender.$paddedNum;

            $EnrollNumber= "T".$GetCoCode.$GetEmSrNo.$B.$ClgCode.$paddedNum;
        }
        $UpdateTabStuPersonal="update TabStuPersonal set StuEnrollNo='$EnrollNumber' where StuSnNo='$SnNo' and StuUniqId='$StuUniqId' and StuId='$StuId'";
        $ResUpdate=fexecute($UpdateTabStuPersonal);
        ++$EnrollSrNoCounter;
    }
    
    $SqlLockCounter="update counter set CounterLock='0', Counter='$EnrollSrNoCounter' where CSnNo='$SnNo' and CounterFor='EnrollSrNo' and CounterLock!='0' and EmId='-11' limit 1";
    $ResLockCounter=fexecute($SqlLockCounter);
}
echo GenerateEnrollNo($SnNo,$EmId,$CgId,$StuId,$StuUniqId,$GetFacCode,$GetCoCode,$GetEmSrNo,$SnYear,$GetUniCode,$GetUniId); */
?>