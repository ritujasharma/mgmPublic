<?
session_start();
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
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
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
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

    if (PARAM_CONFIG_MODE == 'BATU') { $ShowClgCode = '1'; }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdBranch","",".body_overlay","Course2")','','','',$ShowClgCode);
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    if($_SESSION['CgId']!=''){ $CgId = $_SESSION['CgId']; }
    else{ $CgId = $sel_college; }
        // show only those branches that is assigned to that particular college
        $BranchCondi=" and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$CgId' and CfCoId='$sel_course' and EntryStat='1' )";

    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondi,'ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#TdGroup","",".body_overlay","TdGroup")');
}
if ($_REQUEST['spcl_value']=='TdGroup') 
{
   ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $sqlFetch="select OpCode,OpGrpName from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
    $ResFetch=fexecute($sqlFetch);
    ?>
    <label>Subject Group</label>
    <select name="GrpNameSelect" id="GrpNameSelect" class="form-control input-sm" onchange='return ajax_combo3("GroupMarksDashSave.php","#GrpMarksDashboard","#StudentMarksList","",".body_overlay","Exam") '>
        <option value="">Select</option>
        <? while ($FetchData=farray_fetch($ResFetch)) 
        {extract($FetchData);
            ?>
        <option value="<?echo $OpCode; ?>"><? echo $OpGrpName; ?></option>
        <? }?>
    </select>
    <?
}
if($_REQUEST['spcl_value']=='Exam')
{
    if ($GrpNameSelect!='') 
    {
        ?><script>$(".abc").show();$("#btn_print").prop("disabled",true);</script><?
        include("GroupMarksDashTbl.php");
    }
    else{
        ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    }
}
?>