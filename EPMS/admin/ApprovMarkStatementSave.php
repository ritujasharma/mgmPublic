<?
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
$ShowPagination=1;
?><script>$("#rowcount").val('');</script><?
$del_id=$_REQUEST['del_id'];
$ShowStudListFunc='ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdCourse","",".body_overlay","Faculty")');
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

elseif($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")',"0","","",$ShowClgCode); ?>
    <script type="text/javascript">
        $(".chosen").chosen();
    </script>
	<?
}

elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // BranchCondition defined in shared_files.php 
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdExam","",".body_overlay","Branch")');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData")');
    // select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData");getSelectedValues();');
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData");');
}

elseif($_REQUEST['spcl_value']=='StuData')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);
    </script><?
    if(!empty($EmId))
    {
        $ExmSrNo=GetExmSrNo($ExmId);
        $GetOthMarkSheet=get_val("select MarkSheetId from AssignMarkSheet where EmId='$EmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","MarkSheetId");

        if ($GetOthMarkSheet == '9999') { ?>
            <script>
                // Get references to the buttons
                var staticButton = document.getElementById('staticMarksheetBtn');
                var bulkButton = document.getElementById('bulkMarksheetBtn');
                
                // Show static button and hide bulk button
                staticButton.style.display = 'block';
                bulkButton.style.display = 'none';
                
                // Set onclick attribute for static button
                staticButton.setAttribute('onclick', 'BulkPdfStatic();');
            </script>
        <?php } else { ?>
            <script>
                // Get references to the buttons
                var staticButton = document.getElementById('staticMarksheetBtn');
                var bulkButton = document.getElementById('bulkMarksheetBtn');
                
                // Show bulk button and hide static button
                bulkButton.style.display = 'block';
                staticButton.style.display = 'none';
                
                // Set onclick attribute for bulk button
                bulkButton.setAttribute('onclick', 'BulkPdfNew();');
            </script>
        <?php }
        
        include("ApprovMarkStatementTbl.php");
    }
    
}

elseif($_REQUEST['spcl_value']=='UncheckTheAction')
{
    ?><script>
    del_id='<? echo $del_id;?>';
        $('#'+del_id).prop('checked', false);
        </script><?
}

elseif($_REQUEST['spcl_value']=='SaveMarkSheetStat')
{
    foreach($AllStudData as $Key => $SingleStud)
    {
		$PrevChkBxVal=$AllOldChkBx[$Key];
		$EfRgId=$AllStudRgId[$Key];
        
        $HeldBckRequest="HeldBck_".$EfRgId;
        $StudentWisResDte="StudentWiseResDt".$EfRgId;
        $StudentWisHeldDte="StudentWiseHeldDt".$EfRgId;
       
        $ValHeldBck=$_REQUEST[$HeldBckRequest];
        if(in_array($SingleStud,$ExmHeldDtStu))
		{
			$UpdResDeclDte="update ExamForms set EfExmHeldDt='$ExamHeldDt' where EfId='$SingleStud' limit 1";
			$ResUpdResDeclDte=fexecute($UpdResDeclDte);
        }
        else
        {
            $UpdStuWiseResDeclDte="update ExamForms set EfExmHeldDt='$_REQUEST[$StudentWisHeldDte]' where EfId='$SingleStud'  limit 1";
			$ResUpdStuWiseResDeclDte=fexecute($UpdStuWiseResDeclDte);
        }
		if(in_array($SingleStud,$ResDeclDtStu))
		{
			$UpdResDeclDte="update ExamForms set EfResDeclDt='$ResDeclareDt' where EfId='$SingleStud' limit 1";
			$ResUpdResDeclDte=fexecute($UpdResDeclDte);
        }
        else
        {
            $UpdStuWiseResDeclDte="update ExamForms set EfResDeclDt='$_REQUEST[$StudentWisResDte]' where EfId='$SingleStud'  limit 1";
			$ResUpdStuWiseResDeclDte=fexecute($UpdStuWiseResDeclDte);
        }
        if(in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='1')
		{
			$SqlApprovHallTkt1="update ExamForms set EfSemeResult='P',EfAction='' where EfId='$SingleStud' limit 1";
			$ResApprovHallTkt1=fexecute($SqlApprovHallTkt1);
		}
        if(!in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='0' and empty($ValHeldBck))
        {
            $SqlApprovHallTkt2="update ExamForms set EfSemeResult='N',EfAction='' where EfId='$SingleStud' limit 1";
            $ResApprovHallTkt2=fexecute($SqlApprovHallTkt2);
        }
        if(!in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='0' and !empty($ValHeldBck))
        {
            $SqlApprovHallTkt2="update ExamForms set EfAction='$ValHeldBck',EfSemeResult='N' where EfId='$SingleStud' limit 1";
            $ResApprovHallTkt2=fexecute($SqlApprovHallTkt2);
        }

    }

    if($ResApprovHallTkt1 or $ResApprovHallTkt2)
    {
	?>
		<script>
			//ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData");
            var complex = <?php echo ($page_href); ?>;
		    getresult('ApprovMarkStatementSave.php?spcl_value=StuData&del_id=&page='+complex,'#MarkStatement','#StudentList','.body_overlay');
            $('#ResDeclareDt').val('');
            $('#ExamHeldDt').val('');
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Marks Statement Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			//ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData");
            var complex = <?php echo ($page_href); ?>;
		    getresult('ApprovMarkStatementSave.php?spcl_value=StuData&del_id=&page='+complex,'#MarkStatement','#StudentList','.body_overlay');
            $('#ResDeclareDt').val('');
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Marks Statement Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>