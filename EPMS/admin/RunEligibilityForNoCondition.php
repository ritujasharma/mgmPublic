<?php
if($WrkFlwId==2 and ($CurrentLatEntry=='Y' or $CurrentEmSrNo==1) and sizeof($ArrOfStudentData)>0) 
{
    $Counter=0;
    foreach($ArrOfStudentData as $SingleStudentData)
    {
        $PatchType=$SingleStudentData['PatchType'];
        $SnNo=$SingleStudentData['SnNo'];
        $ExmId=$SingleStudentData['ExmId'];
        $SnSrNo=$SingleStudentData['SnSrNo'];
        $ExmSrNo=$SingleStudentData['ExmSrNo'];
        $ArrFormNo[]=$SingleStudentData['FormNo'];
        $PRNo=$SingleStudentData['PRNo'];
        $CollegeId=$SingleStudentData['CollegeId'];
        $ExmEsId=$SingleStudentData['ExmEsId'];
        $FormStat=$SingleStudentData['FormStat'];

        $Counter++;
        if($Counter==1)
        {
            $SqlInsert="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','0','0','$PRNo','R','1','$ExmEsId','$FormStat')";
        }
        elseif($Counter>1)
        {
            $SqlInsert=$SqlInsert.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','0','0','$PRNo','R','1','$ExmEsId','$FormStat')";
        }
    }
    $ResInsert=fexecute($SqlInsert);

    //$SqlUpdateIcrForms="update icrregnforms set CfAdmForm=1 where FormNo IN ( '" . implode($ArrFormNo, "', '") . "' )";
    //$ResUpdateIcrForms=fexecute($SqlUpdateIcrForms);
}
elseif($WrkFlwId==3 and sizeof($ArrOfStudentData)>0) 
{
    $Counter=0;
    foreach($ArrOfStudentData as $SingleStudentData)
    {
        $PatchType=$SingleStudentData['PatchType'];
        if($PatchType=='All')
        {
            $AfId=$SingleStudentData['AfId'];
            $SnNo=$SingleStudentData['SnNo'];
            $ExmId=$SingleStudentData['ExmId'];
            $SnSrNo=$SingleStudentData['SnSrNo'];
            $ExmSrNo=$SingleStudentData['ExmSrNo'];
            $PRNo=$SingleStudentData['PRNo'];
            $CollegeId=$SingleStudentData['CollegeId'];
            $ExmEsId=$SingleStudentData['ExmEsId'];
            $Counter++;
            if($Counter==1)
            {
                $SqlInsert="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','0','$PRNo','R','1','$ExmEsId','0')";
            }
            elseif($Counter>1)
            {
                $SqlInsert=$SqlInsert.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','0','$PRNo','R','1','$ExmEsId','0')";
            }
        }
    }
    $ResInsert=fexecute($SqlInsert);
}
elseif($WrkFlwId==5 and sizeof($ArrOfStudentData)>0) 
{
    $Counter=0;
    foreach($ArrOfStudentData as $SingleStudentData)
    {
        $PatchType=$SingleStudentData['PatchType'];
        if($PatchType=='All')
        {
            $AfId=$SingleStudentData['AfId'];
            $EfId=$SingleStudentData['EfId'];
            $SnNo=$SingleStudentData['SnNo'];
            $ExmId=$SingleStudentData['ExmId'];
            $SnSrNo=$SingleStudentData['SnSrNo'];
            $ExmSrNo=$SingleStudentData['ExmSrNo'];
            $PRNo=$SingleStudentData['PRNo'];
            $CollegeId=$SingleStudentData['CollegeId'];
            $ExmEsId=$SingleStudentData['ExmEsId'];
            $Counter++;
            if($Counter==1)
            {
                $SqlInsert1="INSERT IGNORE INTO `CtStuWrkFlwElgMaster`(`ElgId`, `WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`) VALUES ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','$EfId','$PRNo','R','1','$ExmEsId','0')";
            }
            elseif($Counter>1)
            {
                $SqlInsert1=$SqlInsert1.", ('','$WrkFlwId','$SnNo','$ExmId','$EmId','$CollegeId','$AfId','$EfId','$PRNo','R','1','$ExmEsId','0')";
            }
        }
    }
    $ResInsert1=fexecute($SqlInsert1);
}
?>