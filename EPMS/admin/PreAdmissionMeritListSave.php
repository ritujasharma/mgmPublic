<?php 
session_start();
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
    ?>
    <script type="text/javascript">
        $("#myTable").hide();
        $("#pdf1").hide();
        $("#pdf2").hide();
        $(".DownFile").attr('disabled',true);
    </script>
    <?php
    $ArrBlank=["AdmModeId","sel_state","sel_district","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }

    SelectAdmModeType(" and AdmModeType='3' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session')",'1',"form-control input-sm",'AdmModeId','ajax_combo3("PreAdmissionMeritListSave.php","#PreAdmMarksImport","#ShowStudList","",".body_overlay","ShowStudData")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='ShowStudData')
{
    $ArrBlank=["AdmModeId"];
    foreach ($ArrBlank as $key => $value)
    {
        if ($$value == '')
        {
            ?>
            <script type="text/javascript">
                $("#myTable").hide();
                $("#pdf1").hide();
                $("#pdf2").hide();
                $(".DownFile").attr('disabled',true);
            </script>
            <?php
            exit;
        }
    }
    ?>
    <script type="text/javascript">
        $("#myTable").show();
        $("#pdf1").show();
        $("#pdf2").show();
        $(".DownFile").attr('disabled',false);
    </script>
    <?php
    include("PreAdmissionMeritListTbl.php");
}
?>