<script type="text/javascript">
	$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
$Time=date('Y-m-d h:i:sa');
$ShowPagination='1';
extract($_POST);
$CgId_sess=$_SESSION['CgId'];
$_SESSION['fac_id'];
$DelId=$_REQUEST['del_id'];

if($_SESSION['UserRole']=='R24')
{
	$RoleCond="ApproveStat='C'"; // C Means Bos User
}
elseif($_SESSION['UserRole']=='R4')
{
    $RoleCond="ApproveStat='H'"; // H Means hod or Acadamic Council
}
elseif($_SESSION['UserRole']=='R26')
{
    $RoleCond="ApproveStat='COE'"; // 
}
else
{
	$RoleCond="ApproveStat='F'"; // F Faculty or Registrar
}
if ($CgId_sess) {
	$sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId_sess' limit 1","CfFcId");
}
if ($_GET['spcl_value']=='Session') 
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();</script><?
	$ValidArray=['sel_level','sel_course','sel_branch','EmId','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#courselevel","",".body_overlay","FacChange")');
}
if($_GET['spcl_value']=='FacChange')
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
	$ValidArray=['sel_level','sel_course','sel_branch','EmId','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    ?>  <label>Course Level</label> <?
	sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL." where EntryStat='E'","LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#td_course","",".body_overlay","DeptList")');
}

if($_GET['spcl_value']=='DeptList')
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
    $ValidArray=['sel_course','sel_branch','EmId','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#TdBranch","",".body_overlay","Branch")',"","","","","1","","","1");
    ?>
    	<script type="text/javascript">
        	ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#Dept","",".body_overlay","college");
        </script>
    	 <?
}
if ($_GET['spcl_value']=='Branch')
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
    $ValidArray=['sel_branch','EmId','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","","","form-control input-sm","and CfCoId='$sel_course' and PBrId='0'","",'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#TdExam","",".body_overlay","ShowExams")',$label,'',$IsLabel,$name);
}
if ($_GET['spcl_value']=='ShowExams')
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
    $ValidArray=['EmId','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exam("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',$label,$value,$IsLabel,$compl,$multicheckbox,$CustomComboVal);
} 
if ($_GET['spcl_value']=='cts_course') 
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		//$("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

	</script>

	<?
	$ValidArray=['sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	unset($CfCgId);
	$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' and EntryStat='1'";
	$res_sql=fexecute($sql_cg);
	while ($row=farray_fetch($res_sql)) 
	{
		
		$CfCgId[]=$row['CfCgId'];
	}
 	select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty'","",'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#Dept","",".body_overlay","college")');

}

if ($_GET['spcl_value']=='college') 
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
	$ValidArray=['sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level' and EntryStat='1'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#sub","",".body_overlay","exp_dept")');
    $condition="";
    if ($sel_college=='All') 
	{
		$sql_cg="select CgId from Colleges where CfCgAffTo='1' and CfCgAffStat='CA' and CfFcId='$sel_faculty' and CgId in ( select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' ) order by CgCode";
		$res_sql=fexecute($sql_cg);
		while ($row=farray_fetch($res_sql)) 
		{
			$Arrsel_college[]=$row['CgId'];
		}
		foreach ($Arrsel_college as $key => $value) 
		{
			?> <input type="hidden" name="CgId_arr[]" value="<? echo $value;  ?>"> <?
		}
	}
	else
	{
		?> <input type="hidden" name="CgId_arr[]" value="<? echo $sel_college;  ?>"> <?
	}
}

if ($_GET['spcl_value']=='exp_dept') 
{
	$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
	foreach ($ButtonArray as $key => $Btnvalue) 
	{
		?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",true);</script><?
	}
	?><script>$(".abc").hide();//$("#btn_print").prop("disabled",true);$("#BulkMail").prop("disabled",true);</script><?
	$ValidArray=['sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptId='$sel_dept' and CfBrId='$sel_branch' and EmId='$EmId' and EntryStat='1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept' and DeptLvl='$sel_level'
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist")',"Subject","sel_subject","sel_subject","");
}

if ($_GET['spcl_value']=='tlist') 
{
	?><script>$(".abc").hide();</script> <?
	if ($sel_subject!='') 
	{
		$ButtonArray=['btn_print','BulkMail','PdfT','PdfR'];
		foreach ($ButtonArray as $key => $Btnvalue) 
		{
			?><script>$("#<? echo $Btnvalue; ?>").prop("disabled",false);</script><?
		}
		?><script>$(".abc").show();//$("#btn_print").prop("disabled",false);$("#BulkMail").prop("disabled",false);</script><?
		include("SubjectWiseTlistApprTbl.php");
	}
}

if ($_GET['spcl_value']=='FacApproval') 
{
	$HtmlArray=['sel_session','sel_faculty','sel_level','sel_course','sel_college','sel_dept','sel_subject'];
	foreach($HtmlArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
	if (empty($CheckTid)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close'); 
       	exit();
	}
	foreach ($CheckTid as $key => $SignleTid) 
	{
		$upd_TeacherProfile="update ". TABLE_TSUB ." set $RoleCond ,FromDate='$FromDate',ToDate='$ToDate', ApprovedBy='$login_id', ApprovedOn='$Time' where TeacherId='$SignleTid' and CfFacId='$sel_faculty' and CfCoId='$sel_course' and CfCoLvlId='$sel_level' and CfDeptId='$sel_dept' and CfSubId='$sel_subject' and CgId='$sel_college' and EntryStat='1'";
		$resupd_TeacherProfile=fexecute($upd_TeacherProfile);
	}
	if ($resupd_TeacherProfile) 
	{
		?> 
			<script type="text/javascript">ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist");</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Profile Has Been Successfully Verified...!', 'Green', 'close');
        exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Failed To Verified Profile...!', 'Red', 'close'); 
       	exit();
	}
	
}
if ($_GET['spcl_value']=='BulkMailSend') 
{
	$HtmlArray=['sel_session','sel_faculty','sel_level','sel_course','sel_college','sel_dept','sel_subject'];
	foreach($HtmlArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
	if (empty($CheckEmailTid)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close'); 
       	exit();
	}
	$CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' and CoStat='1' limit 1","CoName");
	$SubName=get_val("select EsName from CtAcadSub where CfFacId='$sel_faculty' and DeptId='$sel_dept' and CfCoId='$sel_course' and IsActive='1' limit 1","EsName");
	$link="https://exams.kimskarad.in/index.php";
	foreach ($CheckEmailTid as $key => $SignleTid) 
	{
		$TeacherId1=get_val("select TeacherId from TeacherProfile where TId='$SignleTid' and IsRelieved='0' limit 1","TeacherId");
		$CfExamId=get_val("select CfExamId from teachertaughtsub where TeacherId='$SignleTid' and CfFacId='$sel_faculty' and CfCoId='$sel_course' and CfDeptId='$sel_dept' and CfSubId='$sel_subject' and EntryStat='1'  limit 1","CfExamId");
		$ExamName=get_val("select EmName from Exams where EmId='$CfExamId' and EntryStat='1' limit 1","EmName");
		$t_email=get_val("select EmailID from " . TABLE_TPROFILE ." where TId='$SignleTid' limit 1","EmailID");
		$t_name=get_val("select FullName from " . TABLE_TPROFILE ." where TId='$SignleTid' limit 1","FullName");
		$RecipientEmail=$t_email;
		$Subject="KLE Notification";
		$Message=
		"Dear Sir / Madam, ".$t_name.",<br>
		    <pre> Appointment as Examiner For ".$CourseName." ".$ExamName." ".$SubName.". Please Check Notification On Your Login. Click Here For Login. ".$link." </pre>

	        From,</br>
	        ". EMAIL_SENDER .".";
		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
		{
			$InsertQ="INSERT INTO `TeacherApprovalDetails`(`TeId`, `SnNo`, `SentMailDate`, `AcptMailDate`, `AcptStat`, `SubId`, `EntryStat`, `EntryBy`, `EntryTime`,`FacId`,`CoId`,`DeptId`,`CgId`) VALUES ('$SignleTid','$sel_session','$Time','','','$sel_subject','1','$login_id','$Time','$sel_faculty','$sel_course','$sel_dept','$sel_college')";
			$resins=fexecute($InsertQ);	
		}
		
	}
	if ($resins) 
	{
		?> 
			<script type="text/javascript">ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist");</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Mail Send Successfully...!', 'Green', 'close'); 
    	exit();
	}
	
}
if ($_GET['spcl_value']=="AcceptStatus") 
{
	$SqlUpdateStatus="update TeacherApprovalDetails set AcptStat='Y',EntryBy='$login_id',EntryTime='$Time' where Id='$DelId'";
	$ResUpStat=fexecute($SqlUpdateStatus);
	if ($ResUpStat) 
	{
		?> 
		<script type="text/javascript">ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist");</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Your Request Is Accepted Successfully...!', 'Green', 'close'); 
    	exit();
	}
}
elseif ($_GET['spcl_value']=="RejectStatus") 
{
	$SqlUpdateStatus="update TeacherApprovalDetails set AcptStat='N',EntryBy='$login_id',EntryTime='$Time' where Id='$DelId'";
	$ResUpStat=fexecute($SqlUpdateStatus);
	if ($ResUpStat) 
	{
		?> 
		<script type="text/javascript">ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist");</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Your Request Is Rejected Successfully...!', 'Green', 'close'); 
    	exit();
	}
}
elseif ($_GET['spcl_value']=="SaveRemark") 
{
	foreach ($HidId as $key => $value) 
	{
		
		$SqlUpdateStatus="update TeacherApprovalDetails set Remark='$remark[$key]',EntryBy='$login_id',EntryTime='$Time' where Id='$value'";
		$ResUpStat=fexecute($SqlUpdateStatus);
	}
	if ($ResUpStat) 
	{
		?> 
		<script type="text/javascript">ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","",".body_overlay","tlist");</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Remark Saved Successfully...!', 'Green', 'close'); 
    	exit();
	}
}
?>
