<?php
$CurrentPg = basename($_SERVER['PHP_SELF']);
if (in_array($CurrentPg, $CondPhpArrr)) {
    $ExmSrNo = GetExmSrNo($ExmId);
    $Key = array_search($CurrentPg, $CondPhpArrr);
    $CondId = $CondIdsArrr[$Key];
    $WrkFlwId = CheckCondWrkFLwId($ExmSrNo, $EmId, $CondId);
}

if (SESSION_CALENDAR == "True") {
   DataEntryStat($ExmId, $EmId, "16", $CurrentDate, $ExtraParam, "0", "Postgraduate Approval Date Is Closed...!");
}

?>
<script>
function AssignRightsDoThis(group) {
    // Get the group-specific checkboxes based on the passed group ('ApprovStud' or 'ResearchCourse')
    var checkboxes = document.querySelectorAll('input[name^="' + group + '["]');
    var button = document.getElementById('toggle' + group);

    // Toggle between 'Select All' and 'Deselect All'
    if (button.value == 'Select All') {
        button.value = 'Deselect All';

        // Check all checkboxes in the specific group
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = true;
        });
    } else {
        button.value = 'Select All';

        // Uncheck all checkboxes in the specific group
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = false;
        });
    }
}
</script>

<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center;">Sr. No.</th>
                    <th width="20%" style="text-align:center;">PR No.</th>
                    <th width="45%">Student Name</th>
                    <!-- Poster/Podium Presentation or Research Paper -->
                    <th width="12.5%" style="text-align:center;">
                        <input type="button" style="width:100px;" id="toggleApprovStud" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis('ApprovStud')" />
                        <br>Poster/Podium Presentation or Research Paper
                    </th>
                    <!-- Research Course -->
                    <th width="12.5%" style="text-align:center;">
                        <input type="button" style="width:100px;" id="toggleResearchCourse" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis('ResearchCourse')" />
                        <br>Online Course in Research Methodology
                    </th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($_SESSION['CgId']) {
                $sel_college = $CgId;
            }
            // checking Afid is exist in CtStuWrkFlwElgMaster
            $ExmFrmGnAfIdSql = "select AfId from CtStuWrkFlwElgMaster where EmId='$EmId' and WrkFlwId='3' and CgId='$sel_college' and ElgStat='1' and ExmId='$ExmId'";
            $ExmFrmGnAfIdRes = fexecute($ExmFrmGnAfIdSql);
            while($ExmFrmGnAfIdData = farray_fetch($ExmFrmGnAfIdRes)){
                $afIdArray[] = $ExmFrmGnAfIdData['AfId'];
            }
            //
            $SqlCtStuWrkFlwElgMaster = "SELECT RgNo, AfId FROM CtStuWrkFlwElgMaster WHERE WrkFlwId='$WrkFlwId' AND ExmId='$ExmId' AND EmId='$EmId' AND CgId='$sel_college' AND AfId!=0 AND ElgStat='1'";
            $ResCtStuWrkFlwElgMaster = fexecute($SqlCtStuWrkFlwElgMaster);
            $count = 0;
            while ($DataCtStuWrkFlwElgMaster = farray_fetch($ResCtStuWrkFlwElgMaster)) {
                extract($DataCtStuWrkFlwElgMaster);
                $Queryicrregnforms = "SELECT CONCAT(Name, ' ', Father, ' ', CfLastName) AS FullName, CfIsProv 
                                      FROM icrregnforms 
                                      WHERE RgNo='$RgNo' 
                                      AND CfCoId='$sel_course' LIMIT 1";
                $ResQueryicrregnforms = fexecute($Queryicrregnforms);
                $DataQueryicrregnforms = farray_fetch($ResQueryicrregnforms);
                $StudName = $DataQueryicrregnforms['FullName'];
                $CfIsProv = $DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER = '';

                if (SHOW_PROV_PRN_IDENTIFIER == 'True' && $CfIsProv == 'Y') {
                    $PROV_PRN_IDENTIFIER = PROV_PRN_IDENTIFIER;
                }

                $PstGrdtStatJson = get_val("SELECT PstGrdtStat FROM CtAdmsnForm WHERE EmId='$EmId' AND RgNo='$RgNo' LIMIT 1", "PstGrdtStat");
                $PstGrdtStat = json_decode($PstGrdtStatJson, true);
            ?>
                <tr>
                    <td style="text-align:center;"><?php echo ++$count; ?></td>
                    <td style="text-align:center;"><?php echo $PROV_PRN_IDENTIFIER . $RgNo; ?></td>
                    <td><?php echo $StudName;
                    ?></td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="ApprovStud[<?php echo $AfId; ?>]" value="1" <?php echo (isset($PstGrdtStat['Presentation']) && $PstGrdtStat['Presentation'] == 1) ? 'checked' : ''; ?> 
                        <?php
                        $disable = in_array($AfId, $afIdArray) ? 'disabled' : '';
                        echo $disable; ?> />
                    </td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="ResearchCourse[<?php echo $AfId; ?>]" value="1" <?php echo (isset($PstGrdtStat['ResearchCourse']) && $PstGrdtStat['ResearchCourse'] == 1) ? 'checked' : ''; ?> 
                        <?php  $disable = in_array($AfId, $afIdArray) ? 'disabled' : ''; 
                        echo $disable; ?> />
                    </td>
                    <input type="hidden" name="AllStudData[]" value="<?php echo $AfId; ?>" />
                    <input type="hidden" name="AllStudRgId[]" value="<?php echo $RgNo; ?>" />
                    <input type="hidden" name="AllOldChkBx[]" value="<?php echo $PstGrdtStat; ?>" />
                </tr>
            <?php
            }

            if ($count == 0) {
            ?>
                <tr>
                    <td style="text-align:center; color:red" colspan="4">No Records Found...!</td>
                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
