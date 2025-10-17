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
            <th width="05%" style="text-align:center">Sr No.</th>
            <th width="20%" style="text-align:left">Admission Mode Child Code</th>
            <th width="40%" style="text-align:left">Admission Mode Child Name</th>
            <th width="25%" style="text-align:left">Workflow Process Status</th>
            <th width="10%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlEntExamMaster="select * from AdmModeConfig where AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeStat='1' and EntryStat='E'";
        $ResEntExamMaster=fexecute($SqlEntExamMaster);
        while($GetEntExamMaster=farray_fetch($ResEntExamMaster))
        {
            extract($GetEntExamMaster);
            $WorkFlowStatusId=get_val("select CShStatus from CoSchedules where CShSnNo='$sel_session' and CShAdmModeId='$AdmModeId' limit 1","CShStatus");

            unset($PreAdmWrkFlwName);
            $SqlPreAdmWrkFlw="select PreAdmWrkFlwName from PreAdmWrkFlwMaster where PreAdmWrkFlwId='$WorkFlowStatusId' limit 1";
            $ResPreAdmWrkFlw=fexecute($SqlPreAdmWrkFlw);
            $GetPreAdmWrkFlw=farray_fetch($ResPreAdmWrkFlw);
            extract($GetPreAdmWrkFlw);
            ?>
            <tr>
                <td style="text-align:center"><? echo ++$SrCnt; ?></td>
                <td style="text-align:left"><? echo $AdmModeCode; ?></td>
                <td style="text-align:left"><? echo $AdmModeName; ?></td>
                <td style="text-align:left"><? echo $PreAdmWrkFlwName; ?></td>
                <td style="text-align:center"><input type='checkbox' id='ArrAdmModeId[]' name='ArrAdmModeId[]' value="<? echo $AdmModeId; ?>"></td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>