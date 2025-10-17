<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Session')
{

    $ArrBlank=["ExmId","sel_faculty","sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    //select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#ShowList","",".body_overlay","Faculty")',"","","","1");
    $ArrBlank=["sel_faculty","sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#sel_level","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_level"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#ShowList","",".body_overlay","CourseLevel")','','','1'); 
}
elseif($_GET['spcl_value']=='CourseLevel')
{
    ?>
    <script>
    	ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#ShowList","",".body_overlay","ShowStuList");
	</script>
    <?
}
elseif($_GET['spcl_value']=='ShowStuList')
{ 
   // echo "hi";
    require_once("ClgCoAdmtCountTbl.php");
}


?>
<script type="text/javascript">
	$(function() {
	    $('.multiselect-ui').multiselect({
	        includeSelectAllOption: true
	    });
	});
</script>