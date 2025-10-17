<?
foreach($ChkEmId as $IndexExmSn => $EmId)
{
    if(PARAM_CONFIG_MODE=="BATU")
    {
        $EfPrefCent=0;
        $Mode=0;
        $last_updated=date('Y-m-d h:i:s');
        if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
        $SqlCtStuWrkFlwElgMaster="SELECT RgNo as WrkflwRgId,CgId as WrkflwCgId,AfId as WrkflwAfId,Extra1 as WrkflwExtra1 FROM `CtStuWrkFlwElgMaster` WHERE ElgStat=1 and `WrkFlwId` = '3' AND `SnNo` ='$sel_session' AND `ExmId` ='$ExmId' AND `EmId` ='$EmId' and FormStat='0'";
        $ResSqlCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
        while($DataResSqlCtStuWrkFlwElgMaster=farray_fetch($ResSqlCtStuWrkFlwElgMaster))
        {
            extract($DataResSqlCtStuWrkFlwElgMaster);
            $AutoExmFormFill=GetInsExamForm($sel_session, $ExmId, $EmId, $WrkflwCgId, $WrkflwRgId, $WrkflwAfId, $Mode, $WrkflwExtra1, $last_updated, $login_id, $EfPrefCent);
        } 
    }
    if(PARAM_CONFIG_MODE!='KKSU')
    {
        ExmFormFilledStud($sel_session,$ExmId,$sel_course,$EmId,$sel_college);
    }

    MarkSheetSrNo($sel_session,$ExmId,$sel_course,$EmId);
}
?>
