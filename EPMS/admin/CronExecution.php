<?php
DEFINE('ELG_LIMIT_VALUE','500000');
require_once("../shared/shared_files.php");

//path for eligibility execution through CRON
if($_GET['CronMode']=='ExaminationSession'){
    $SqlSessionMaster="select SnNo from Sessions where SnStatus='O'";
    $ResSessionMaster=fexecute($SqlSessionMaster);
    while($GetSessionMaster=farray_fetch($ResSessionMaster)){
        extract($GetSessionMaster);

        $SqlExaminationSession="select ExmId from CtDefExam where SnNo=$SnNo and ExmStat=1 and ExmPub=1";
        $ResExaminationSession=fexecute($SqlExaminationSession);
        while($GetExaminationSession=farray_fetch($ResExaminationSession)){
        extract($GetExaminationSession);
            
        }
    }

    $SqlSchedules="select * from Schedules where ";
}
?>