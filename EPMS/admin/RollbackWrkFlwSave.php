<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#Entpdf").hide();</script><?
$ShowStudListFunc='ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollbackWrkFlwSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdWrkFlw","",".body_overlay","TdWrkFlw")');
}
if ($_REQUEST['spcl_value']=='TdWrkFlw') {
     ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_workflow_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_workflow_type("1","0","","form-control input-sm",$disabled," where CdType='EE' and CdCode Not In (6) order by CdSeq " ,'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#StudentMarksList","",".body_overlay","Exam")');
}
if($_REQUEST['spcl_value']=='Exam')
{	
	if ($sel_workflow_type!="") 
	{
        ?><script>$("#Entpdf").show();</script><?
       
    	?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
	}
    include("RollbackWrkFlwTbl.php");
}
//for otp//
if($_REQUEST['spcl_value']=='GenrOTP')
{

	//$otp = randomOtp();
	$otp = "exxon123";
	$RgNo=$_REQUEST['del_id'];//die();
	$login_id=$_SESSION['login_id'];
	?>
	<script type="text/javascript">
		ajax_combo3('RollbackWrkFlwSave.php','#RollbckwrkFlw','#res','','.body_overlay','SubmitOtp',<? echo $RgNo;?>);
	</script> <?	
}

if($_REQUEST['spcl_value']=='SubmitOtp')
{ 
	$RgNo=$_REQUEST['del_id'];?>
	<script type="text/javascript"> $('#addBookDialog').modal('show'); //$('#addBookDialog').modal({backdrop: 'static', keyboard: false}) ;</script>
	<div class="modal fade" id="addBookDialog" data-keyboard="false" style="margin-top:150px"> 
	<div class="modal-dialog modal-md" id="DelModal" style="left: 454.83;margin-left: 0px;">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><p><b><center>Submit OTP</center></b></p></h4>
			</div>

			<div class="modal-body">
					<div class="form-group">
						<label class="control-label col-md-3 col-md-offset-1" for="password">Enter OTP<font color="red">*</font></label>
						<div class="col-md-6">
							<input type="password" class="form-control" id="MobileOtp" name="MobileOtp" require/>
						</div>
					</div>
					<input type="hidden" name="HidRgNo" value="<? echo base64_encode($RgNo);?>">
			
					<br>
					<div class="modal-footer" style="margin-top:40px;">
						<button type="button" class="btn btn-success" id="btnSaveIt" onclick='ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#res","",".body_overlay","DelRegForm","<? echo base64_encode($RgNo);?>");'>Save</button>
						<button type="button" class="btn btn-danger" id="btnSaveIt" onclick="window.location.href='StudWrkFlwList.php'">Cancel</button>
					</div>
			</div>
		</div>
		</div>
    </div>
   
    <?
}

if($_REQUEST['spcl_value']=='Rollback')
{
    if(!empty($RgNos))
    {
        $EmSrNo=GetEmSrNo($EmId);
        foreach($RgNos as $key => $value)
	    {
            if($sel_workflow_type=='2')
            {
                $sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' and WrkFlwId='$sel_workflow_type' limit 1";
                $Res_Elg=fexecute($sql_del_stu_elg_master);
                
                $sql_del_adm_form="delete from CtAdmsnForm where SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId'  limit 1";
                $Res_Adm=fexecute($sql_del_adm_form);
                if($EmSrNo=='1')
                {
                    $Updicrregnforms="update icrregnforms set CfAdmForm='0' where BatchNo='$sel_session' and RgNo='$value' and EmId='$EmId'  limit 1";
                    $Resicrregnforms=fexecute($Updicrregnforms);
                }

            }
            elseif($sel_workflow_type=='3')
            {
                $sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' 	and WrkFlwId='$sel_workflow_type' limit 1";
                $Res_Elg=fexecute($sql_del_stu_elg_master);
                
                $sql_del_exam="delete from ExamForms where SnNo='$sel_session' and EfRgId='$value' and ExmId='$ExmId'  and 	EfEmId='$EmId' limit 1";
                $Res_Exm=fexecute($sql_del_exam);

            }
            elseif($sel_workflow_type=='5')
            {
                $sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and  SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' and 	WrkFlwId='$sel_workflow_type' limit 1";
                $Res_Elg=fexecute($sql_del_stu_elg_master);
            }
            
           // $SqlTrack="INSERT INTO `CtChngMarkTrack`(`ExmId`, `EmId`, `RgNo`, `ResProCnt`, `ResProStat`, `WrkFlwId`, `CondId`, `EntryUser`, `EntryTime`,`WrkFlwModule`) VALUES ('$ExmId','$EmId','$value','','','$sel_workflow_type','-11','$login_id','$TimeStamp','ROLLBCK')";
           // $ResSqlTrack=fexecute($SqlTrack);
            ChngMarksTrack($ExmId,$EmId,$value,$login_id,$TimeStamp,$sel_workflow_type,'-11','ROLLBCK');

        }
        if($Res_Elg)
        {
            ?><script>ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#StudentMarksList","",".body_overlay","Exam");</script><?
            new_alert('fa fa-check', 'SUCCESS', 'Students Record Deleted Successfully...!', 'Green', 'close','','','');
        }

    }
    else 
    {
        new_alert('fa fa-CLOSE', 'WARNING', 'Please Select Atleast one Student...!', 'RED', 'close','','','');
    }
}

if($_REQUEST['spcl_value']=='DelRegForm')
{
	$RgNo=base64_decode($_REQUEST['HidRgNo']);
	$MobileOtp=$_REQUEST['MobileOtp'];
	$CgCode=$_SESSION['CgCode']; 
	
	
	foreach($RgNos as $key => $value)
	{
		if($sel_workflow_type=='2')
		{
			$sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' and WrkFlwId='$sel_workflow_type' limit 1";
			$Res_Elg=fexecute($sql_del_stu_elg_master);
			
			$sql_del_adm_form="delete from CtAdmsnForm where SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId'  limit 1";
			$Res_Adm=fexecute($sql_del_adm_form);
			
			
		}
		elseif($sel_workflow_type=='3')
		{
			$sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' and WrkFlwId='$sel_workflow_type' limit 1";
			$Res_Elg=fexecute($sql_del_stu_elg_master);
			
			$sql_del_exam="delete from ExamForms where SnNo='$sel_session' and EfRgId='$value' and ExmId='$ExmId'  and 	EfEmId='$EmId' limit 1";
			$Res_Exm=fexecute($sql_del_exam);
		}
		elseif($sel_workflow_type=='5')
		{
			$sql_del_stu_elg_master="delete from CtStuWrkFlwElgMaster where ElgStat=1 and SnNo='$sel_session' and RgNo='$value' and ExmId='$ExmId'  and EmId='$EmId' and 	WrkFlwId='$sel_workflow_type' limit 1";
			$Res_Elg=fexecute($sql_del_stu_elg_master);
		}
	
	 }
      new_alert('fa fa-check', 'SUCCESS', 'Students Record Deleted Successfully...!', 'Green', 'close','','','');
      ?> <!-- <script> $( ".modal-backdrop fade in" ).remove();</script> --><?
      exit();
	 // alert_sucess("StudWrkFlwList.php", "Students Record Deleted Successfully...!");exit();
}
?>