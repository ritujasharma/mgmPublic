<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#TdCollege","",".body_overlay","Course1")';
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#TdBranch","",".body_overlay","Course2")',"","1","College");
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","0","","form-control input-sm",$disabled,$Cond,'ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData' and $EmId!='')
{
    ?><script>$(".abc").show();</script><?
    include("ThfConfigurationTbl.php");
}

if($_REQUEST['spcl_value']=='SaveThfConfiguration')
{
    $ArrOfColleges=array_unique(array_filter(explode("|",$sel_college)));

    //code to check whether result processing for particular thf combination is pending or not?
    $SqlCheckDuplicate="select ThfId as PendingThfId, ThfStructure as PendingThfStructure from ThfConfig where ThfExmId=$ExmId and ThfEmId=$EmId and ThfBatchStat=2 limit 1";
    $ResCheckDuplicate=fexecute($SqlCheckDuplicate);
    $GetCheckDuplicate=farray_fetch($ResCheckDuplicate);
    extract($GetCheckDuplicate);
    
    if($PendingThfId){
        $Display="<table width=100%><tr><th width=85%>Subject</th><th width=15%>Marks</th></tr>";
        $ArrOfPendingThfStructure=json_decode($PendingThfStructure);
        foreach($ArrOfPendingThfStructure as $SinglePendingThfStructure){
            $ThfEsId=$SinglePendingThfStructure->EsId;
            $ThfMarks=$SinglePendingThfStructure->ThfMarks;
            $Display=$Display."<tr><td>".$ArrOfThfEsIdName[$ThfEsId]."</td><td>".$ThfMarks."</td></tr>";
        }
        $Display=$Display."</table>";

        new_alert('fa fa-warning', 'Warning', 'THF is already applied, kindly process the result for combination <pre>'.$Display.'</pre>', 'red', 'close','','','','');
        exit();
    }
    //end code
    
    //thf combination entered on screen to JSON conversion & validation
    foreach($ArrOfThfEsId as $Index => $SingleThfEsId){
        $SingleThf=$ArrOfThf[$Index];
        if($SingleThf<0){
            new_alert('fa fa-warning', 'Warning', 'THF marks should be grater than zero...!', 'red', 'close','','','','');
            exit();
        }

        if($SingleThf>0){
            $ThfApplicableEsId[]=$SingleThfEsId;
        }
        $ArrOfThfStructure[]=array("EsId"=>$SingleThfEsId,"ThfMarks"=>$SingleThf);
    }
    $ThfStructure=json_encode($ArrOfThfStructure);
    $ThfColleges=json_encode($ArrOfColleges);
    //end code

    //check duplicate
    $SqlCheckDuplicate="select ThfId, ThfStructure, ThfBatchStat from ThfConfig where ThfExmId=$ExmId and ThfEmId=$EmId and ThfStructure='$ThfStructure' limit 1";
    $ResCheckDuplicate=fexecute($SqlCheckDuplicate);
    $GetCheckDuplicate=farray_fetch($ResCheckDuplicate);
    extract($GetCheckDuplicate);
    $LastInsId=$HidThfId;

    if($ThfId==''){
        $SqlThfConfig="INSERT INTO `ThfConfig`(`ThfExmId`, `ThfEmId`, `ThfStructure`, `ThfColleges`, `ThfBatchStat`, `EntryBy`, `EntryStat`, `EntryTime`) VALUES ('$ExmId','$EmId','$ThfStructure','$ThfColleges','1','$login_id','E','$CurrentTime')";
        $ResThfConfig=fexecute($SqlThfConfig);
        $LastInsId=$conn->insert_id;
        ?>
        <script type="text/javascript">
            $("#HidThfId").val("<?php echo $LastInsId; ?>");
        </script>
        <?php
    }
    //end code

    if($LastInsId){
        $SqlExamForms="select EfId, EfAprEsId, EfPasEsId, EfThfFlag from ExamForms where EfEmId=$EmId and ExmId=$ExmId and EfResult='F' and EfThfFlag=0 and EfCgId IN ( '" . implode($ArrOfColleges, "', '") . "' ) and ResProStat=1";
        $ResExamForms=fexecute($SqlExamForms);
        while($GetExamForms=farray_fetch($ResExamForms)){
            extract($GetExamForms);

            $CandidateNotElgForThf=false;
            $ArrOfEfAprEsId=array_filter(array_unique(explode("|",$EfAprEsId)));

            //code to check whether candidate is appeared subjects for which THF is given
            foreach($ArrOfThfStructure as $SingleRspThf){
                $ThfRspEsId=$SingleRspThf['EsId'];
                $ThfRspMark=$SingleRspThf['ThfMarks'];
                if(!in_array($ThfRspEsId,$ArrOfEfAprEsId) and $ThfRspMark>0){
                    $CandidateNotElgForThf=true;
                }
            }
            //end code
            
            //if candidate is eligible for THF
            if(!$CandidateNotElgForThf and $EfThfFlag==0){
                $ArrOfCandidateElgForThf[]=$EfId;
            }
        }

        $SqlUpdateExamForms="update ExamForms set EfThfFlag=$LastInsId where EfId IN ( '" . implode($ArrOfCandidateElgForThf, "', '") . "' ) and ResProStat=1";
        $ResUpdateExamForms=fexecute($SqlUpdateExamForms);

        $TotRecords=sizeof($ArrOfCandidateElgForThf);
        $SqlUpdateThfConf="update ThfConfig set TotRecords=$TotRecords, ThfBatchStat=2 where ThfId=$LastInsId and ThfBatchStat=1 limit 1";
        $ResUpdateThfConf=fexecute($SqlUpdateThfConf);
        ?>
        <script>
            ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#StudentList","",".body_overlay","StuData");
        </script>
        <?php
        if(sizeof($ArrOfCandidateElgForThf)>0){
            new_alert('fa fa-success', 'Success', 'THF applied succeessfully, kindly process result.', 'green', 'close','','','','');
            exit();
        }else{
            new_alert('fa fa-warning', 'Warning', 'Failed to apply THF.', 'red', 'close','','','','');
            exit();
        }
    }
}

if($_REQUEST['spcl_value']=='ReleaseProcess'){
    $DeleteThfId=$_REQUEST['del_id'];
    $SqlUpdateThfConf="update ThfConfig set ThfBatchStat=2, StartTime=NULL, EndTime=NULL where ThfId=$DeleteThfId and ThfBatchStat=3 limit 1";
    $ResUpdateThfConf=fexecute($SqlUpdateThfConf);
    ?>
    <script>
        ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#StudentList","",".body_overlay","StuData");
    </script>
    <?php
    if($ResUpdateThfConf){
        new_alert('fa fa-success', 'Success', 'Process for respective THF combination released / terminated successfully.', 'green', 'close','','','','');
        exit();
    }else{
        new_alert('fa fa-warning', 'Warning', 'Failed to release / terminate the process.', 'red', 'close','','','','');
        exit();
    }
}
?>