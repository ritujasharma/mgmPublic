<legend>List Of Subjects</legend>
    <div class="table_responsive">
    <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr. No.</th>
            <th style="text-align:left">Subject Name</th>
            <th style="text-align:center">Marks Obtained</th>
            <th style="text-align:center">Total Marks</th>
            <th style="text-align:center">Rquest For</th>
        </tr>
    </thead>
    <tbody>
        <?
        $GetRevalId=get_val("select RevalId from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EntryStat='1' order by RevalId desc limit 1","RevalId");
        foreach($EfAprEsIdArray as $SingleAprEsId)
        {
            for($i=0; $i<sizeof($ArrayOfEsId); $i++)
            {
                if($ArrayOfEsId[$i]==$SingleAprEsId)
                {
                    $MarksEsId=$ArrayOfEsExmLvlId[$i];
                    $ChildEsId=GetChildEsId($MarksEsId);
                    $SqlMarksMaster="select ObtMarks, PassMarks, MaxMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$SingleAprEsId' and ChildEsId='$ChildEsId' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc limit 1";
                    $ResMarksMaster=fexecute($SqlMarksMaster);
                    $GetMarksMaster=farray_fetch($ResMarksMaster);
                    extract($GetMarksMaster);
                    if($ObtMarks<0){ $ObtMarks='AB'; }
                    $Value=$Name="ReqFor_".$MarksEsId;
                ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$count;?></td>
                    <td style="text-align:left;"><? echo $ArrayOfEsExmLvlName[$i];?></td>
                    <td style="text-align:center;"><? echo $ObtMarks;?></td>
                    <td style="text-align:center;"><? echo $MaxMarks;?></td>
                    <td style="text-align:center;">
                    <?
                    foreach($ArrOfCdId as $RevalIndex => $RevalId)
                    {
                        if($GetRevalId!='')
                        {
                            $GetStatus='';
                            $GetStatus=get_val("select RevChildId from CtStuRevalReqChild where RevalId='$GetRevalId' and EsId='$SingleAprEsId' and ChildEsId='$ChildEsId' and ReqFor='$RevalId' and EntryStat='1' order by RevChildId desc limit 1","RevChildId");
                            if($GetStatus!=''){ $Checked="checked disabled"; }
                            elseif($GetStatus==''){ $Checked=""; }
                        }
                        $RevalDesc=$ArrOfCdDesc[$RevalIndex];
                        ?>
                        <input type="checkbox" value="<? echo $RevalId."_".$SingleAprEsId."_".$ChildEsId; ?>" name="RevalReqstArr[]" id="RevalReqstArr[]" <? echo  $Checked; ?> onchange='return ajax_combo3("StudRevalFormSave.php","#RevalForm","#Feestbl","",".body_overlay","Fees")'><? echo " ".$RevalDesc." &nbsp;&nbsp;";?> 
                        <?
                    }
                    ?>
                    </td>
                </tr>
                <?
                }
            }
        }
        ?>
        </tbody>
    </table>
    </div>
    <div class="row">
	<?
	if($GetRevalId=='')
	{
		 ?>
        <div class="form-group col-md-2" id="SaveBtn">
            <div style="margin-top:25px;">  
                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Apply For Revaluation" onclick='ajax_combo3("StudRevalFormSave.php","#RevalForm","#RevalShowMsg","",".body_overlay","SaveRevalForm")' style="width:100%;"/>
            </div>
        </div>
    <?}
    elseif($GetRevalId!='' and $_SESSION['sturoleid']=='')
	{
		 ?>
        <div class="form-group col-md-2" id="SaveBtn">
            <div style="margin-top:25px;">  
                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Apply For Revaluation ( Update )" onclick='ajax_combo3("StudRevalFormSave.php","#RevalForm","#RevalShowMsg","",".body_overlay","UpdateRevalForm")' style="width:100%;"/>
            </div>
        </div>
	<?}?>
        <div class="form-group col-md-1">
            <div style="margin-top:25px;">
                <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick='BackButton();' value='Back'>
            </div>
        </div>
    </div>
</div>

<input type="hidden" name="sel_faculty" id="sel_faculty" value="<?echo $E;?>" />
<input type="hidden" name="sel_course" id="sel_course" value="<?echo $F;?>" />
<input type="hidden" name="sel_branch" id="sel_branch" value="<?echo $H;?>" />