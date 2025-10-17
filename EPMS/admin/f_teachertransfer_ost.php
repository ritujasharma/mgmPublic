<div class="panel panel-default" style="margin-bottom:10px;">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Transfer Details</strong></div>
    <div class="panel-body" style="background-color:#EEEEEE;" id="pbody_qual_det">
        <div class="row">
            <div class="form-group col-md-2">
                <?
                    select_tansfermode($condition,'1',$required,$size,'form-control input-sm',$disabled,'TransferMode','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#TransferResponse","",".body_overlay","TransferMode");',$compl);
                ?>
            </div>
            <div class="form-group col-md-2">
                <?
                    select_promotype($condition,'1',$required,$size,'form-control input-sm',$disabled,'PromoType','ajax_combo3("teacher_profile_ost_save.php","#tprofile","#TransferResponse","",".body_overlay","TransferType");',$compl);
                ?>
            </div>
            <div class="form-group col-md-2">
            <?
                $sql="select LevelId, LevelDesc from CtCourseLevel where AlwCrntAcad='1' order by AlwCrntAcadOdr";
            ?>
                <label for="CourseLevel">Course Level</label>
                <select name="TrnLevelId[]" id="TrnLevelId" class="form-control input-sm" multiple="multiple">
                    <?  
                        global $conn;
                        $result1 = $conn->query($sql);
                        
                        while($orow1 = $result1->fetch_assoc())
                        {
                            $a1 = $orow1['LevelId'];
                            $a2 = $orow1['LevelDesc']; ?>
                            <option <? if(in_array($a1,$LevelId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                    <? } 
                    ?>
                <select> 
            </div>
            <div class="form-group col-md-2">
                <label for="TransferDate">Transfer Date</label>
                <input type="date" class="form-control input-sm" name="TrnDate" id="TrnDate" value="<? echo $CurrentDate; ?>" max="<? echo $CurrentDate; ?>" />
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-2 col-md-offset-10">
                <button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_qual_det" id="btn_qual_det" onclick='ajax_combo3("teacher_profile_ost_save.php","#tprofile","#TransferResponse","",".body_overlay","SaveTransfer");'>Save Transfer Details</button>
            </div>
        </div>

        <div id="TransferResponse"></div>
    </div>
</div>
<?
$ArrHtmDisblTrnsfr=['PromoType','TrnLevelId'];
foreach($ArrHtmDisblTrnsfr as $HtmlEle1)
{
    ?><script>
        $("#<? echo $HtmlEle1;?>").val("");
        $("#<? echo $HtmlEle1;?>").attr("disabled",true);
    </script><?
}
?>