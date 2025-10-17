<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?><script>$("#Entpdf").hide();</script><?
?><script>$("#RemoveSeatNo").hide();</script><?

$ShowStudListFunc='ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_workflow_type"];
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1','','',$ShowClgCode);
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_branch("1","0","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdWrkFlw","",".body_overlay","TdWrkFlw")');
}
if ($_REQUEST['spcl_value']=='TdWrkFlw') {
     ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_workflow_type("","0","","form-control input-sm",$disabled," where CdType='EE' order by CdSeq",'');
}
if($_REQUEST['spcl_value']=='Exam')
{	
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_workflow_type"];
    foreach($ArrBlank as $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields With <font color="red"><b>*</b></font> Mark...!', 'Red', 'close','','','');
            exit();
        }
    }

    if($EmId!='' and $sel_workflow_type=='3'){
        ?><script>$("#RemoveSeatNo").show();</script><?
    }

	if ($sel_workflow_type!="") 
	{
        ?><script>$("#Entpdf").show(); $(".abc").show();$("#btn_print").prop("disabled",false);</script><?
    }
    
    if($sel_workflow_type=='2' or $sel_workflow_type=='3' or $sel_workflow_type=='5')
    {
        include("StudWrkFlwListTbl.php");
        ?><script>$(".HideOnConvoReport").show(); $(".ShowOnConvoReport").hide();</script><?
    }
    elseif($sel_workflow_type=='6')
    {
        include("StudWrkFlwListTbl2.php");
        ?><script>$(".HideOnConvoReport").hide(); $(".ShowOnConvoReport").show();</script><?
    }
    elseif($sel_workflow_type=='4')
    {
        include("StudWrkFlwListTbl.php");
        ?><script>$(".HideOnConvoReport").hide(); $(".ShowOnConvoReport").hide();</script><?
    }
}
if($_REQUEST['spcl_value']=='DeleteRecord')
{
    if($Mode=='Backend'){
        $ElgId=$_REQUEST['del_id'];
        echo $SqlWrkFlwRecord="select * from CtStuWrkFlwElgMaster where ElgId=$ElgId and WrkFlwId=$sel_workflow_type and ElgStat='1'  limit 1";
        $ResWrkFlwRecord=fexecute($SqlWrkFlwRecord);
        $GetWrkFlwRecord=mysqli_fetch_assoc($ResWrkFlwRecord);
        extract($GetWrkFlwRecord);

        if($sel_workflow_type==5){
            $Cond=" ExmId>$ExmId";
        }
        else{
            $Cond=" ExmId=$ExmId";
        }
        
        $WrkFlwIdCheck=array("2"=>3,"3"=>5,"5"=>2);
        $LevelVar=array("2"=>"Exam Form","3"=>"Hallticket","5"=>"Next Examination Admission Form");
        echo $SqlCheckRef="select WrkFlwId as CheckWrkFlwId, ExmId as CheckExmId from CtStuWrkFlwElgMaster where $Cond and RgNo='$RgNo' and EmId=$EmId and WrkFlwId=$WrkFlwIdCheck[$sel_workflow_type]  and ElgStat='1'  limit 1";
        $ResCheckRef=fexecute($SqlCheckRef);
        $GetCheckRef=farray_fetch($ResCheckRef);
        extract($GetCheckRef);
        if($CheckWrkFlwId!='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Delete record of <b>'.$LevelVar[$sel_workflow_type].'</b> available at <b>'.GetExmName($CheckExmId).'</b>', 'Red', 'close','','','');
            exit();
        }

        unset($ArrayOfData);
        $ArrayOfData[]=$GetWrkFlwRecord;
        $ArrayOfData[]=array("LoginId"=>$login_id,"Time"=>$CurrentTime);
        
        $LogFileName="WorkFlowDelete.txt";
        $Module="DeleteWorkFlow_".$sel_workflow_type;
        CreateErrorLog($LogFileName,$Module,$ArrayOfData);
    
        if($sel_workflow_type==2)
        {
            echo $SqlAdmsnForm="select * from CtAdmsnForm where ExmId=$ExmId and EmId=$EmId and RgNo='$RgNo' limit 1";
            $ResAdmsnForm=fexecute($SqlAdmsnForm);
            $GetAdmsnForm=farray_fetch_assoc($ResAdmsnForm);
            unset($ArrayOfData);
            extract($GetAdmsnForm);
            $ArrayOfData[]=$GetAdmsnForm;
            $ArrayOfData[]=array("LoginId"=>$login_id,"Time"=>$CurrentTime);
            $Module="AdmissionForm";
            CreateErrorLog($LogFileName,$Module,$ArrayOfData);
    
            if($FormStat==1)
            {
                echo $SqlDeleteAdmForm="delete from CtAdmsnForm where AfId=$AfId and EmId=$EmId and ExmId=$ExmId limit 1";
                $ResDeleteAdmForm=fexecute($SqlDeleteAdmForm);
    
                if($ResDeleteAdmForm)
                {
                    echo $SqlIcrUpdate="update icrregnforms set CfAdmForm=0 where FormNo=$FormNo and EmId=$EmId and CfAdmForm=1 limit 1";
                    $ResIcrUpdate=fexecute($SqlIcrUpdate);

                    $ResetEmSrNo=$EmSrNo-1;
                    if($ResetEmSrNo>0)
                    {
                        echo $ResetNextAdmForm="update CtAdmsnForm set NextAdmForm=0 where RgNo='$RgNo' and FormNo=$FormNo and EmSrNo=$ResetEmSrNo limit 1";
                        $ExecNextAdmForm=fexecute($ResetNextAdmForm);
                    }
                }
            }
        }
        elseif($sel_workflow_type==3)
        {
            $SqlExamForm="select * from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfRgId='$RgNo' limit 1";
            $ResExamForm=fexecute($SqlExamForm);
            $GetExamForm=farray_fetch_assoc($ResExamForm);
            unset($ArrayOfData);
            extract($GetExamForm);
            $ArrayOfData[]=$GetExamForm;
            $ArrayOfData[]=array("LoginId"=>$login_id,"Time"=>$CurrentTime);
            $Module="ExamForms";
            CreateErrorLog($LogFileName,$Module,$ArrayOfData);
    
            if($FormStat==1)
            {
                $SqlDeleteExmForm="delete from ExamForms where EfId=$EfId limit 1";
                $ResDeleteExmForm=fexecute($SqlDeleteExmForm);
            }
        }
        
        echo $SqlDeleteWrkFlw="delete from CtStuWrkFlwElgMaster where ElgId=$ElgId and ElgStat='1'  limit 1";
        $ResDeleteWrkFlw=fexecute($SqlDeleteWrkFlw);
        ?><script>ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","Exam");</script><?php
        new_alert('fa fa-check', 'Success', 'Record deleted successfully...!', 'green', 'close','','','');
        exit();
    }
    else{
        new_alert('fa fa-warning', 'WARNING', 'You are not authorized for this activity...!', 'Red', 'close','','','');
        exit();
    }
    
}
if($_REQUEST['spcl_value']=='RemoveSeatNo')
{
    if($Mode=='Backend' and $EmId!='' and $sel_workflow_type==3){

        if(sizeof($RemoveSeatNo)==0){
            new_alert('fa fa-warning', 'WARNING', 'Please select atleast one record...!', 'Red', 'close','','','');
            exit();
        }

        $SqlUpdate="update ExamForms set EfRollNo='' where EfId IN ('" . implode($RemoveSeatNo, "', '") . "')";
        $ResUpdate=fexecute($SqlUpdate);

        $ArrayOfData[]=$SqlUpdate;
        $ArrayOfData[]=array("LoginId"=>$login_id,"Time"=>$CurrentTime);
        $Module="Eligible Student List";
        CreateErrorLog('RemoveSeatNo.txt',$Module,$ArrayOfData);

        ?><script>ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","Exam");</script><?php
        new_alert('fa fa-check', 'Success', 'Seat No. removed successfully...!', 'green', 'close','','','');
        exit();
    }else{
        new_alert('fa fa-warning', 'WARNING', 'You are not authorized for this activity...!', 'Red', 'close','','','');
        exit();
    }
}
?>