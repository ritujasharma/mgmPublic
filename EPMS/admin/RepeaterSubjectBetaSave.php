<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
$date=date('Y-m-d h:i:s');
$TimeStamp=date('Y-m-d h:i:sa');
$LogFileName="SubjectSelection.txt";
$Module="SubjectChange";
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
extract($_POST);
?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdCourse","",".body_overlay","Faculty")',$label,$name,$value,'1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,$label,$name,$value,'1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course')";
    }
    // ShowClgCode defined in shared_files.php 

    select_college("1","","","form-control input-sm chosen",$disabled," $Condition ","",'ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdBranch","",".body_overlay","Course2")','1','','',$ShowClgCode);
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }    
    // BranchCondition defined in shared_files.php 
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RepeaterSubjectBetaSave.php","#RepeaterSub","#StudentList","",".body_overlay","Exam")',$label,$value,$IsLabel,'1');
}
if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='ShowRegistrationList')
{
    ?><script>$(".abc").hide();</script><?
    if(!empty($sel_workflow_type))
    {
        include("RepeaterSubjectBetaTbl.php");
    }
}

if($_REQUEST['spcl_value']=='SaveRepeatSubjects')
{
    $WrkFlwArr=array('2'=>"admission form",'3'=>"exam form",'5'=>"hallticket");
    $SqlCtStuWrkFlwElgMaster="select Extra1,RgNo as WrkFlwRgNo,WrkFlwId from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo in ('" . implode($RgNo, "', '") . "') and WrkFlwId in (3,5)";//WrkFlwId >='$sel_workflow_type' and 
    $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
    ///$CtStuWrkFlwElgMasterDetails=array();
    while($CtStuWrkFlwElgMasterInfo=farray_fetch($ResCtStuWrkFlwElgMaster))
    {
        extract($CtStuWrkFlwElgMasterInfo);
        $CtStuWrkFlwElgMasterDetails[$WrkFlwRgNo."_".$WrkFlwId]=$Extra1;
    }

    foreach($RgNo as $SingleRgNo)
    {
        $ArrOfSubjects=$_REQUEST["SubSelection_".$SingleRgNo]; 
        unset($ArrOfEsId);
        foreach($ArrOfSubjects as $Index1 => $SingleSubject)
        {
            $ArrOfSingleSubject=explode("*",$SingleSubject);
            $ArrOfEsId[]=$ArrOfSingleSubject[1];
        }
       
        unset($WrkFlwArr[$sel_workflow_type]);
        foreach($MasterEsId as $EsId)
        {
            if(in_array($EsId,$ArrOfEsId))//subject selected
            {
                foreach ($WrkFlwArr as $index => $WrkFlw) 
                {
                    $WrkFlwWiseSubSelection=$CtStuWrkFlwElgMasterDetails[$SingleRgNo."_".$index];
                    if($index < $sel_workflow_type and strpos($WrkFlwWiseSubSelection, '|'.$EsId.'|') === false)
                    {
                        new_alert('fa fa-warning', 'WARNING','Please add the respective subjects to  '.$WrkFlw, 'Red', 'close','','','',$Element);exit();
                    }
                }
            }
            if(!in_array($EsId,$ArrOfEsId))//subject are not selected the check for assignmnent
            {
                foreach ($WrkFlwArr as $index => $WrkFlw) 
                {
                    $WrkFlwWiseSubSelection=$CtStuWrkFlwElgMasterDetails[$SingleRgNo."_".$index];
                    if($index > $sel_workflow_type and strpos($WrkFlwWiseSubSelection, '|'.$EsId.'|') !== false)
                    {
                        new_alert('fa fa-warning', 'WARNING', 'Please remove respective subjects from  '.$WrkFlw, 'Red', 'close','','','',$Element);exit();
                    }
                }
            }
        }
    }
    foreach($RgNo as $SingleRgNo)
    {
        unset($ArrOfSubjects);
        unset($ArrOfOpCode);
        unset($ArrOfEsId);
        $ArrOfSubjects=$_REQUEST["SubSelection_".$SingleRgNo];
        
        foreach($ArrOfSubjects as $Index1 => $SingleSubject)
        {
            $ArrOfSingleSubject=explode("*",$SingleSubject);
            $ArrOfOpCode[]=$ArrOfSingleSubject[0];
            $ArrOfEsId[]=$ArrOfSingleSubject[1];
        }

        $PipeOpCode="|".implode("|",$ArrOfOpCode)."|";
        $PipeSubjects="|".implode("|",$ArrOfEsId)."|";

        $SqlWrkElgMast="update CtStuWrkFlwElgMaster set Extra1='$PipeSubjects' where WrkFlwId ='$sel_workflow_type' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$SingleRgNo'"; 
        $ResWrkElgMast=fexecute($SqlWrkElgMast);

        if($sel_workflow_type=='2')
        {
           $SqlAdmForm="update CtAdmsnForm set AdmEsOpCode='$PipeOpCode', AdmEsId='$PipeSubjects', ExmEsId='$PipeSubjects', AtndEsId='$PipeSubjects' where  EmId='$EmId' and ExmId='$ExmId' and RgNo='$SingleRgNo' limit 1";//SnNo='$sel_session' and ExmId='$ExmId' and 
            $ResAdmForm=fexecute($SqlAdmForm);
        }
        if($sel_workflow_type=='3')
        {
            $SqlAdmForm="update ExamForms set EfAprEsId='$PipeSubjects' where  ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$SingleRgNo' limit 1";
            $ResAdmForm=fexecute($SqlAdmForm); 
        }
        
        $TrackCtStuWrkFlwElgMaster=array("Table"=>"CtStuWrkFlwElgMaster","Extra1"=>$PipeSubjects,"WrkFlwId"=>$sel_workflow_type,"SnNo"=>$sel_session,"ExmId"=>$ExmId,"EmId"=>$EmId,"RgNo"=>$SingleRgNo,"EntryUser"=>$login_id,"EntryTime"=>$date);
        // CreateErrorLog($LogFileName,$Module,$TrackCtStuWrkFlwElgMaster);
        change_log($login_id,$SqlWrkElgMast,$SingleRgNo,'SubjectChange'); 
    }
    
    ?><script>
        var complex = <?php echo ($page_href); ?>;
        getresult('RepeaterSubjectBetaTbl.php?page='+complex,'#RepeaterSub','#StudentList','.body_overlay');
    </script><?

    if(sizeof($ArrRgNoS)>0)
    {
        ?><script>$(".abc").show();</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Appearing subject details saved successfully', 'Green', 'close');  exit();
    }
    else 
    {
        ?><script>$(".abc").show();</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Appearing subject details saved successfully', 'Green', 'close'); exit();
    }
}
?>