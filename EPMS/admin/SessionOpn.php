<?php
$EmCoCode=get_val("select EmCoCode from Exams where EmId='$EmId' limit 1","EmCoCode");
$SnSrNo=GetSnSrNo($sel_session);
$GetRecentSession=get_val("select SnNo from cocolleges where SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");

//query to get the colleges to which selected course is assigned
$SqlClgId="select CfCgId, CCgCode from cocolleges where SnNo='$GetRecentSession' and CfCoId='$sel_course'";
$ResClgId=fexecute($SqlClgId);
while($GetClgId=farray_fetch($ResClgId))
{
    extract($GetClgId);
    $ClgIdArray[]=$CfCgId;
    $CgCodeArray[]=$CCgCode;
}

if(PARAM_CONFIG_MODE=="MGM")
{
    //to initiate the counter for seat no
    foreach($ClgIdArray as $keys => $SingleClgId)
    {
        $CgCode=$CgCodeArray[$keys];
        $ChkDup=get_val("select CId from counter where ExmId='$ExmId' and CounterFor='EXAM' and EmId='-11' and CgId='-11' limit 1","CId");
        if($ChkDup=='')
        {
            $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
            ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '0', '0')";
            $ResCounter=fexecute($InsCounter);
        }
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="KKSU")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '2000', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="MU")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '1', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="MUHS")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $SnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
        
        $Counter="00001";
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '$Counter', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="HBSU")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $SnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
        $Counter=substr($SnYear,0,-5)."0001";
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '$Counter', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="SSUHS")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $SnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
        //$Counter=substr($SnYear,0,-5)."0001";
        $Counter="200001";
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '$Counter', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE=="SUK")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '2000', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
elseif(PARAM_CONFIG_MODE!="MGM")
{
    $ChkDupSeat=get_val("select CId from counter where CSnNo='$sel_session' and ExmId='$ExmId' and CounterFor='EXAM' limit 1","CId");
    if($ChkDupSeat=='')
    {
        $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '$ExmId', '-11', '-11', '-11', '-11', '-11', 'EXAM', '100000', '0')";
        $ResCounter=fexecute($InsCounter);
    }

    $ChkDupAns=get_val("select CId from counter where CSnNo='-11' and ExmId='-11' and CounterFor='AnsSrNo' limit 1","CId");
    if($ChkDupAns=='')
    {
        $InsAnsSrNo="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'AnsSrNo', '9999', '0')";
        $ResAnsSrNo=fexecute($InsAnsSrNo);
    }

    $ChkDupMarkStmtSrNo=get_val("select CId from counter where CSnNo='$sel_session' and CounterFor='MarkSrNo' limit 1","CId");
    if($ChkDupMarkStmtSrNo=='')
    {
        $InsMarkSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
        ('$sel_session', '-11', '-11', '-11', '-11', '-11', '-11', 'MarkSrNo', '1', '0')";
        $ResMarkSrNoCounter=fexecute($InsMarkSrNoCounter);
    }
}
?>