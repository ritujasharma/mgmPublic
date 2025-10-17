<?
$SqlLvl="SELECT LevelId,LevelDesc FROM `CtCourseLevel`";
$ResSqlLvl=fexecute($SqlLvl);
$ArrLvlDesc=array();
while($GetLvl=farray_fetch($ResSqlLvl))
{
    extract($GetLvl);
    $ArrLvlDesc[$LevelId]=$LevelDesc;
}

$Sqlcodes="SELECT CdId,CdDesc,CdType FROM `codes` where CdType in ('QUALI_TYP','ADM_TYPE')";
$ResSqlcodes=fexecute($Sqlcodes);
$ArrCdDesc=array();
$ArrADM_TYPE=array();
while($GetCodes=farray_fetch($ResSqlcodes))
{
    extract($GetCodes);
    if($CdType=='QUALI_TYP'){  $ArrCdDesc[$CdId]=$CdDesc; }
    elseif($CdType=='ADM_TYPE'){  $ArrADM_TYPE[$CdId]=$CdDesc; }
   
}

$GetSqlCoursesElg="SELECT ElgCoLevel,ElgCoCode,ElgCoShName,ElgCoName,ElgCoPId,ElgCoGrpCode,ElgCoId,ElgCoType,ElgCoAdmMode FROM `CoursesElg` where ElgCoSnNo='$sel_session' and AdmCoId='$sel_course' and AdmBrId='$sel_branch' and AdmEmSrNo='$AdmEmSrNo' and ElgCoStat='1' and EntryStat='E' ";
$ResGetCoursesElg=fexecute($GetSqlCoursesElg);

unset($ElgCoGrpCode);
unset($ElgCoAdmMode);
unset($ArrElgCoGrpCode);
unset($ArrElgCoCode);
unset($ArrElgCoLevel);
unset($ArrElgCoId);
unset($ArrElgCoType);
unset($ArrElgCoPId);
unset($ArrElgCoAdmMode);
unset($ArrElgCoName);
while($GetCoursesElg=farray_fetch($ResGetCoursesElg))
{
    extract($GetCoursesElg);
    $ElgCoGrpCode=array_filter(explode('|',$ElgCoGrpCode));
   // $ElgCoAdmMode=array_filter(explode('|',$ElgCoAdmMode));
    foreach($ElgCoGrpCode as $ElgGrp)
    {
        $ArrElgCoGrpCode[]=$ElgGrp;
        $ArrElgCoAdmMode[]=$ElgCoAdmMode;
        $ArrElgCoCode[]=$ElgCoCode;
        $ArrElgCoLevel[]=$ElgCoLevel;
        $ArrElgCoName[]=$ElgCoName;
        $ArrElgCoId[]=$ElgCoId;
        $ArrElgCoType[]=$ElgCoType;
        $ArrElgCoPId[]=$ElgCoPId;
    }
}
$ArrUniqGrp=array_unique($ArrElgCoGrpCode);
sort($ArrUniqGrp);
?>
<table class='table table-bordered '>
    <thead>
        <th width="5%" style="text-align:center">Sr No</th>
        <th width="7%">Group</th>
        <th>Course Level</th>
        <th>Admission Mode</th>
        <th>Course Type</th>
        <th>Course Code</th>
        <th>Course Name</th>
        <th width="5%" style="text-align:center">Action</th>
    </thead>
    <tbody>
    <?$A=1;
    foreach($ArrUniqGrp as $KeyGrp => $UniGrp)
    { 
        unset($UniqCoLvl);
        unset($UniqCoCode);
        unset($UniqCoName);
        unset($UniqElgCoAdmMode);
        unset($UniqCoId);unset($UniqCoTyp); unset($UniqCoPId);
        unset($UniqCoId);unset($UniqCoTyp); unset($UniqCoPId);
        foreach($ArrElgCoGrpCode as $KeyGrpCode => $GrpCode)
        {
            if($GrpCode==$UniGrp)
            {
                $UniqCoLvl[]=$ArrElgCoLevel[$KeyGrpCode];
                $UniqCoCode[]=$ArrElgCoCode[$KeyGrpCode];
                $UniqCoName[]=$ArrElgCoName[$KeyGrpCode];
                $UniqCoId[]=$ArrElgCoId[$KeyGrpCode];
                $UniqCoTyp[]=$ArrElgCoType[$KeyGrpCode];
                $UniqCoPId[]=$ArrElgCoPId[$KeyGrpCode];
                $UniqElgCoAdmMode[]=$ArrElgCoAdmMode[$KeyGrpCode];
            }
        }
       ?>
        <tr>
            <td rowspan="<? echo count($UniqCoLvl)+1; ?>" align="center"><? echo $A++;?></td>
            <td rowspan="<? echo count($UniqCoLvl)+1; ?>"><? echo "Group - ".$UniGrp;?></td>
        </tr>
        <?foreach($UniqCoLvl as $KeyUniq=> $CoLvl)
        {
            $ElgCoAdmMode=array_filter(explode('|',$UniqElgCoAdmMode[$KeyUniq]));
            ?>
            <tr>
                <td><? echo $ArrLvlDesc[$CoLvl];?></td>
                <td><? foreach($ElgCoAdmMode as $AdmMode){ echo $ArrADM_TYPE[$AdmMode]; echo "<br>";}?></td>
                <td><? echo $ArrCdDesc[$UniqCoTyp[$KeyUniq]];?></td>
                <td><? echo $UniqCoCode[$KeyUniq];?></td>
                <td><? echo $UniqCoName[$KeyUniq];?></td>
                <td align="center"> 
                    <?
                    if($UniqCoPId[$KeyUniq]==$UniqCoId[$KeyUniq])
                    {?>
                        <a  onclick='ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","ShowEditMode","<? echo $UniqCoId[$KeyUniq]; ?>")'> <i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;padding-right:2px;"></i></a>
                            |<?
                    }?>
                   
                    <a href="#"  onclick="return  FuncDelete('<? echo $UniqCoId[$KeyUniq]; ?>');" ><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;padding-left:2px;"></i>
                            </a></td>
            </tr>
        <?}
    }?>
    </tbody>
</table>