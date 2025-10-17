<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }

?>
	<script>
		$("#Entpdf").hide();$(".abc").hide();
	</script>
<?php

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","ExmType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("input[name='ExmType']").prop('checked', false);</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("examfeesreportsave.php","#examfeesreport","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","ExmType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("input[name='ExmType']").prop('checked', false);</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("examfeesreportsave.php","#examfeesreport","#SaveMsg","",".body_overlay","Faculty")','','','','1');
    exit;
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$("input[name='ExmType']").prop('checked', false);</script><?
}
elseif($_REQUEST['spcl_value']=='examtyp')
{
    ?><script>$("#Entpdf").show();$(".abc").show();</script><?php
    include("examfeesreportbl.php");
}