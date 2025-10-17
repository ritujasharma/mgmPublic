<?
require_once("../shared/shared_files.php");
extract($_POST);
$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=="Session")
{
	?><script>$('#pdf').prop('disabled',true);</script><?
    $ArrBlank=["ExmId","sel_center"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = "where ExmStat='1' and SnNo='$sel_session'";
    $onclick = 'ajax_combo3("PracticalDetailReportSave.php","#PracDetail","#centername","",".body_overlay","Examination")';
    select_exm_def("1",0,"","form-control input-sm",$disabled,$condition,$onclick);
}
elseif($SpclValue=="Examination") {
	?><script>$('#pdf').prop('disabled',true);</script><?
    $ArrBlank=["sel_center"];
    foreach($ArrBlank as $Element)
    {
        ?>
        <script>
        	$("#<?echo $Element;?>").val("");
        	$("<option value='All'>All Center</option>").insertAfter("#sel_center option:first");
        </script>
        <?php
    }
    $QryCondi = "  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='PR' AND SnNo='$sel_session' AND ExmId='$ExmId')";
	$onclick = 'ajax_combo3("PracticalDetailReportSave.php","#PracDetail","#AjaxResponse","",".body_overlay","center")';
	select_center("1","0","","form-control input-sm chosen",$disabled,$QryCondi,$onclick);
}
elseif ($SpclValue=="center")
{
	if ($sel_session !='' && $ExmId != '') {
		?><script>$('#pdf').prop('disabled',false);</script><?php
	}
}
?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>