<style type="text/css">
    .multiselect-container dropdown-menu
    {
         border-left-width: 149px !important;
    }
</style>
<?
session_start();
$sel_college=$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$RecentSnNo=get_val("select max(SnNo) as MaxSnNo from CtAssign_student_th where EntryStat='1' and SnNo<='$sel_session' limit 1","MaxSnNo");

$RecentExmId=get_val("select max(ExmId) as MaxExmId from CtAssign_student_th where EntryStat='1' and SnNo<='$RecentSnNo' and ExmId<='$ExmId' limit 1","MaxExmId");

$ShowStudListFunc='ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    //$ShowStudListFunc='ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdBranch","",".body_overlay","Course2")';
    $CgCondi=" and CgId='$CgId' ";
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
     unset($EmId);
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","sel_center","EmId"];
    foreach($ArrBlank as $Element)
    { ?>
        <script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?

    }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","sel_center","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?
    }
    unset($EmId);
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdCourse","",".body_overlay","Faculty")','','','','1');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","sel_center"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?
    }
   unset($EmId);
    select_course("","1","0","","chosen form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","sel_center","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?
    }unset($EmId);
    
   /* if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }*/
    //select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdBranch","",".body_overlay","Course2")');
    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$RecentExmId' and EntryStat='1' and SnNo='$sel_session' and FcId='$sel_faculty' and Centre_type='TH' $CgCondi)",'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdBranch","",".body_overlay","Course2")',"1","");
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?
    }
   unset($EmId);
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$('#<? echo $Element;?>').val('').trigger('chosen:updated');</script><?
    }
    
    select_exam("1","0","","multiselect-ui  form-control input-sm",$disabled,'','ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#ShowData","",".body_overlay","ShowList")',$label,$value,$IsLabel,"1","1");
}


if($_REQUEST['spcl_value']=='ShowList')
{
      ?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);</script><?
    include 'ClgExmWiseStuNameListTbl.php';
}
?><script type="text/javascript">
        $(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
$(".chosen").chosen();

</script>