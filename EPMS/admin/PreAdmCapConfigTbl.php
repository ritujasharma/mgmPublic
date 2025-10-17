<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>
<table id="myTable" border='1' class="table table-hover abc">
    <thead>
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="20%" style="text-align:left">Admission Mode Child Code</th>
            <th width="60%" style="text-align:left">Admission Mode Child Name</th>
            <th width="10%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlEntExamMaster="select * from AdmModeConfig where AdmModeLevel='$CapConfigAdmModeLevel' and AdmModeType='$CapConfigAdmModeType' and AdmModeStat='1' and EntryStat='E' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1')";
        $ResEntExamMaster=fexecute($SqlEntExamMaster);
        while($GetEntExamMaster=farray_fetch($ResEntExamMaster))
        {
            extract($GetEntExamMaster);
            $PreferenceMode=get_val("select CdDesc from codes where CdId='$AdmModePrefType' and CdType='CO_SEAT_TY' limit 1","CdDesc");
        ?>
        <tr>
            <td style="text-align:center"><? echo ++$SrCnt; ?></td>
            <td style="text-align:left"><? echo $AdmModeCode; ?></td>
            <td style="text-align:left"><? echo $AdmModeName; ?></td>
            <td style="text-align:center">
                <input type="checkbox" name="ArrOfAdmModeId[]" id="AdmModeId_<? echo $AdmModeId; ?>" value="<? echo $AdmModeId; ?>">
            </td>
        </tr>
        <?
        }
        ?>
    </tbody>
</table>