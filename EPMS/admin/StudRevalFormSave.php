<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveRevalForm' or $_REQUEST['spcl_value']=='UpdateRevalForm')
{
    if(sizeof($RevalReqstArr)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Subject To Apply For Revaluation...!', 'Red', 'close',$BtnSave,'','');
        exit();
    }

    $RevalId=RevalRequest('1',$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$login_id,$EntryFlag,$CurrentTime);
    $RevalEsCount=get_val("SELECT RevalEsCount FROM `Exams` where EmId='$EmId' limit 1","RevalEsCount");
    $GrpEsId=get_val("SELECT group_concat(EsId) as GrpEsId FROM `CtStuRevalReqChild` where RevalId='$RevalId' and EntryStat='1' group by RevalId","GrpEsId");
    $ArrGrpEsId=explode(',',$GrpEsId);
    if(empty($ArrGrpEsId))
    {
        $ArrGrpEsId=array();
    }
    foreach($RevalReqstArr as $RevalIndex => $SingleRevalReqst)
    {
        $ArrOfReqDeatails=explode("_",$SingleRevalReqst);
        if(sizeof($ArrOfReqDeatails)>0)
        {
            $ArrGrpEsId[]=$ArrOfReqDeatails[1];
        }
    }
    $ArrGrpEsId=array_unique(array_filter($ArrGrpEsId));

    if($RevalEsCount < count($ArrGrpEsId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Revaluation Request Is Applicable For  '.$RevalEsCount.' Subjects Only...!', 'Red', 'close',$BtnSave,'','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='SaveRevalForm')
{
    $SqlExamFormsCol="SELECT count(*) as ExamFormsColumns FROM information_schema.columns WHERE table_schema = '$mysql_database' AND table_name = 'ExamForms'";
    $ResExamFormsCol=fexecute($SqlExamFormsCol);
    $GetExamFormsCol=farray_fetch($ResExamFormsCol);
    extract($GetExamFormsCol);

    $SqlExamFormsColReval="SELECT count(*) as ExamFormsColumnsPreReval FROM information_schema.columns WHERE table_schema = '$mysql_database' AND table_name = 'ExamFormsPreReval'";
    $ResExamFormsColReval=fexecute($SqlExamFormsColReval);
    $GetExamFormsColReval=farray_fetch($ResExamFormsColReval);
    extract($GetExamFormsColReval);

    $SqlMarksColumns="SELECT count(*) as CtStuMarksMasterCol FROM information_schema.columns WHERE table_schema = '$mysql_database' AND table_name = 'CtStuMarksMaster'";
    $ResMarksColumns=fexecute($SqlMarksColumns);
    $GetMarksColumns=farray_fetch($ResMarksColumns);
    extract($GetMarksColumns);

    $SqlMarksRevalColumns="SELECT count(*) as CtStuMarksMasterRevalCol FROM information_schema.columns WHERE table_schema = '$mysql_database' AND table_name = 'CtStuMarksMasterPreReval'";
    $ResMarksRevalColumns=fexecute($SqlMarksRevalColumns);
    $GetMarksRevalColumns=farray_fetch($ResMarksRevalColumns);
    extract($GetMarksRevalColumns);

    if($ExamFormsColumns!=$ExamFormsColumnsPreReval or $CtStuMarksMasterCol!=$CtStuMarksMasterRevalCol){
        new_alert('fa fa-warning', 'WARNING', 'Table Definition Mismatch Found. Kindly Contact To University or College...!', 'Red', 'close',$BtnSave,'','');
        exit();
    }

    $SqlDelExmForm="delete from `ExamFormsPreReval` where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1";
    $ResDelExmForm=fexecute($SqlDelExmForm);

    $SqlInsertExmForm="insert into `ExamFormsPreReval` select * from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1";
    $ResInsertExmForm=fexecute($SqlInsertExmForm);

    $SqlDelMarks="delete from `CtStuMarksMasterPreReval` where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo='$RgNo'";
    $ResDelMarks=fexecute($SqlDelMarks);

    $SqlInsertMarks="insert into `CtStuMarksMasterPreReval` select * from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and RgNo='$RgNo'";
    $ResInsertMarks=fexecute($SqlInsertMarks);

    $SqlDelMarks1="delete from `ExamFormsChildPreReval` where EfId=$EfId";
    $ResDelMarks1=fexecute($SqlDelMarks1);

    $SqlInsertMarks1="insert into `ExamFormsChildPreReval` select * from ExamFormsChild where EfId=$EfId";
    $ResInsertMarks1=fexecute($SqlInsertMarks1);
	
    //If candidate checked atleast n checkbox then this if will be executed
    if(sizeof($RevalReqstArr)>0 and $ResInsertExmForm and $ResInsertMarks)
    {
        //$RevalId=RevalRequest('1',$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$login_id,$EntryFlag,$CurrentTime);
        $SqlUpdRevalReq="update CtStuRevalReqChild set EntryStat='0' where RevalId='$RevalId'";
        $ResUpdRevalReq=fexecute($SqlUpdRevalReq);
        
        foreach($RevalReqstArr as $RevalIndex => $SingleRevalReqst)
        {
            //unset($ArrOfReqDeatails);
            $ArrOfReqDeatails=explode("_",$SingleRevalReqst);
            if(sizeof($ArrOfReqDeatails)>0)
            {
                $RevalReqFor=$ArrOfReqDeatails[0];
                $RevalSubjectId=$ArrOfReqDeatails[1];
                $RevalChildEsId=$ArrOfReqDeatails[2];
                $SqlRevalChild="insert into `CtStuRevalReqChild`(`RevalId`, `EsId`, `ChildEsId`, `ReqFor`, `EntryBy`, `EntryStat`, `EntryTime`, `EntryFlag`) VALUES ('$RevalId','$RevalSubjectId','$RevalChildEsId','$RevalReqFor','$login_id','1','$CurrentTime','E')";
                $ResRevalChild=fexecute($SqlRevalChild);
            }
        }
        $Request="Success";
    }
    elseif(sizeof($RevalReqstArr)==0)
    {
        $Request="Cancel";
    }

    if($_SESSION['sturoleid']=='')
    {
       
        ?><input type="hidden" name="SnNo" id="SnNo" value="<?echo $SnNo;?>" />
        <input type="hidden" name="ExmId" id="ExmId" value="<?echo $ExmId;?>" />
        <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
        <input type="hidden" name="CgId" id="CgId" value="<?echo $CgId;?>" />
       
        <?
         $BtnSave="ApplyForReval.php?sel_session=$SnNo&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$CgId&sel_branch=$sel_branch&EmId=$EmId"; 


    }
    elseif($_SESSION['sturoleid']!='')
    {
        $BtnSave="StuRevalReqst.php";
    }

    if($Request=="Success")
    {
        new_alert('fa fa-check', 'SUCCESS', 'Request for Revaluation Has Been Sent Successfully...!', 'Green', 'close', $BtnSave ,'','');
        exit();
    }
    elseif($Request=="Cancel")
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Apply For Revaluation...!', 'Red', 'close',$BtnSave,'','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='UpdateRevalForm')
{
    //If candidate checked atleast n checkbox then this if will be executed
    if(sizeof($RevalReqstArr)>0)
    {
        
        foreach($RevalReqstArr as $RevalIndex => $SingleRevalReqst)
        {
            //unset($ArrOfReqDeatails);
            $ArrOfReqDeatails=explode("_",$SingleRevalReqst);
            if(sizeof($ArrOfReqDeatails)>0)
            {
                $RevalReqFor=$ArrOfReqDeatails[0];
                $RevalSubjectId=$ArrOfReqDeatails[1];
                $RevalChildEsId=$ArrOfReqDeatails[2];
                $SqlRevalChild="insert into `CtStuRevalReqChild`(`RevalId`, `EsId`, `ChildEsId`, `ReqFor`, `EntryBy`, `EntryStat`, `EntryTime`, `EntryFlag`) VALUES ('$RevalId','$RevalSubjectId','$RevalChildEsId','$RevalReqFor','$login_id','1','$CurrentTime','E')";
                $ResRevalChild=fexecute($SqlRevalChild);
            }
        }
        $Request="Success";
    }
    elseif(sizeof($RevalReqstArr)==0)
    {
        //$RevalId=RevalRequest('0',$SnNo,$ExmId,$ExmSrNo,$CgId,$EmId,$RgNo,$login_id,$EntryFlag,$CurrentTime);
        $Request="Cancel";
    }

    if($_SESSION['sturoleid']=='')
    {
       
        ?><input type="hidden" name="SnNo" id="SnNo" value="<?echo $SnNo;?>" />
        <input type="hidden" name="ExmId" id="ExmId" value="<?echo $ExmId;?>" />
        <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
        <input type="hidden" name="CgId" id="CgId" value="<?echo $CgId;?>" />
       
        <?
         $BtnSave="ApplyForReval.php?sel_session=$SnNo&ExmId=$ExmId&sel_faculty=$sel_faculty&sel_course=$sel_course&sel_college=$CgId&sel_branch=$sel_branch&EmId=$EmId"; 


    }
    elseif($_SESSION['sturoleid']!='')
    {
        $BtnSave="StuRevalReqst.php";
    }

    if($Request=="Success")
    {
        new_alert('fa fa-check', 'SUCCESS', 'Request for Revaluation Has Been Sent Successfully...!', 'Green', 'close', $BtnSave ,'','');
        exit();
    }
    elseif($Request=="Cancel")
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Apply For Revaluation...!', 'Red', 'close',$BtnSave,'','');
        exit();
    }
}
?>