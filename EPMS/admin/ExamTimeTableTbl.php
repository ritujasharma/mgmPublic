<script>
    $("#btn_save").prop("disabled",false);
</script>
<?
    $GetWrkFlwTrk=get_val("select Id from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' limit 1","Id");
    if($GetWrkFlwTrk!="")
    {
?>
        <script>
            $("#btn_save").prop("disabled",true);
        </script>
<?
    }
  
    if(EXM_TIME_TBL=="PPR_LVL")
    {
        include("ExamTimeTableTblPprLvl.php");
    }
    elseif(EXM_TIME_TBL=="IS_EXM_LVL")
    {
        include("ExamTimeTableTblIsExmLvl.php");
    }