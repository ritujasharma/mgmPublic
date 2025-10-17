<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];

?><script>$("#Entpdf").hide(); $(".Print").hide();</script><?
if($sel_session!=''){ ?><script>$("#Entpdf").show(); $(".Print").show();</script><? }

if($SpclValue=="Session")
{	
    $ArrBlank=["FacId", "sel_division", "CfDsId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivDistrict","",".body_overlay","Division")',"sel_division","sel_division","1");
}
elseif($SpclValue=='Division')
{
    $ArrBlank=["FacId","CfDsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_district("1",$required,$size,"form-control input-sm",$disabled,'0','ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivFaculty","",".body_overlay","District")',$dependant,"CfDsId",$sel_division,"","CfDsId","0");
	
}
elseif($SpclValue=='District')
{
    $ArrBlank=["FacId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivFaculty","",".body_overlay","Faculty")',"","FacId","FacId","1");
	
}
elseif($SpclValue=="Faculty")
{
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#ShowStudList","",".body_overlay","ShowStudList")',"","FacId","FacId","1");
	?>
		<script>
			ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#ShowStudList","",".body_overlay","ShowStudList");
		</script>
	<?
	
}
elseif($SpclValue=="ShowStudList")
{
	?><script>$(".abc").show();</script><?
    include("TeacherDesigListTbl.php");
}

?>