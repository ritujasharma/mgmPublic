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
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">No.</th>
                    <!--<th width="10%">Session</th>
                    <th width="15%">Examination</th>-->
                    <th width="10%">Faculty</th>
                    <th width="20%">Course</th>
                    <th width="10%">Branch</th>
                    <th width="20%">Exam</th>
                    <th width="25%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?
                $SqlSchdl="select ShId, ShSnNo, ShExmId, ShEmId, ShStatus from Schedules where ShSnNo='$sel_session' and ShExmId='$ExmId'";
                $ResSchdl=fexecute($SqlSchdl);
                while($DataSchdl=farray_fetch($ResSchdl))
                {
                    extract($DataSchdl);
                    $CfBrId=GetMasterId('branch',$ShEmId);
                    $CfCoId=GetMasterId('Courses',$CfBrId);
                    $CfFacId=GetMasterId('Faculty',$CfCoId);
                    
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
                    <!--<td width="10%"><? //echo GetSnName($ShSnNo); ?></td>
                    <td width="15%"><? //echo GetExmName($ShExmId); ?></td>-->
                    <td><? echo GetMasterName('Faculty',$CfFacId); ?></td>
                    <td><? echo GetMasterName('Courses',$CfCoId); ?></td>
                    <td><? echo GetMasterName('branch',$CfBrId); ?></td>
                    <td><? echo GetMasterName('Exams',$ShEmId); ?></td>
                    <td><? echo GetSchdlName($ShStatus); ?></td>
                </tr>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>