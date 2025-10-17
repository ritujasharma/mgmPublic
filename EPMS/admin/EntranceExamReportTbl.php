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
<script>
function ApprovalFunction()
{
	var button = document.getElementById('toggle1');
	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".StuIdApproval").prop("checked", true);
	}
	else{
		button.value = 'Select All';
		$(".StuIdApproval").prop("checked", false);
	}
}

function CentAllocFunction()
{
	var button = document.getElementById('toggle2');
	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".StuIdCentAsgn").prop("checked", true);
	}
	else{
		button.value = 'Select All';
		$(".StuIdCentAsgn").prop("checked", false);
	}
}

function SeatNoFunction()
{
	var button = document.getElementById('toggle3');
	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		$(".StuIdSeatNumb").prop("checked", true);
	}
	else{
		button.value = 'Select All';
		$(".StuIdSeatNumb").prop("checked", false);
	}
}
</script>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">No.</th>
                    <th width="30%" style="text-align:left">Student Name</th>
                    <th width="20%" style="text-align:left">Preferred Location</th>
                    <th width="10%" style="text-align:left">Payment Status</th>
                    <th width="10%" style="text-align:center">Approve Status<br><input type="button" style="width:100px;" id="toggle1" value="Select All" class="btn btn-primary btn-xs" onClick="ApprovalFunction()" /></th>
                    <th width="10%" style="text-align:center">Allocate Centers<br><input type="button" style="width:100px;" id="toggle2" value="Select All" class="btn btn-primary btn-xs" onClick="CentAllocFunction()" /></th>
                    <th width="10%" style="text-align:center">Generate Seat No.<br><input type="button" style="width:100px;" id="toggle3" value="Select All" class="btn btn-primary btn-xs" onClick="SeatNoFunction()" /></th>
                </tr>
            </thead>
            <tbody>
                <?
                $SqlStudentList="select a.StuId, a.StuRollNo, a.StuCetId, a.StuPrefLocation, a.StuExmCent, a.StuPayStat, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId order by a.StuPrefLocation";
                $ResStudentList=fexecute($SqlStudentList);
                $Count=0;
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $CheckedStat1="";
                    $CheckedStat2="style='display:none;'";
                    $CheckedStat3="style='display:none;'";
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $EntranceExamLoc=get_val("select DsName from Districts where CfDsId='$StuPrefLocation' limit 1","DsName");
                    if($StuPayStat=='N'){ $PaymentStatus='<font color="red">Pending</font>'; }
                    elseif($StuPayStat=='S'){ $PaymentStatus='<font color="green">Paid</font>'; }
                    elseif($StuPayStat=='E'){ $PaymentStatus='<font color="green">Paid & Approved</font>'; $CheckedStat1="checked"; $CheckedStat2="style='display:inline;'"; $CheckedStat3="style='display:inline;'";}
                    
                    if($StuExmCent=='0'){ $CheckedStat2=''; $CheckedStat3="style='display:none;'";}
                    elseif($StuExmCent!='0'){ $CheckedStat2='checked'; $CheckedStat3="style='display:inline;'";}

                    if($StuRollNo=='0'){ $CheckedStat3='';}
                    elseif($StuRollNo!='0'){ $CheckedStat3='checked';}
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
                    <td style="text-align:left"><? echo $StudentName; ?></td>
                    <td style="text-align:left"><? echo $EntranceExamLoc; ?></td>
                    <td style="text-align:left"><? echo $PaymentStatus; ?></td>
                    <td style="text-align:center"><input type="checkbox" name="ArrStuId1[]" id="StuIdApproval" class="StuIdApproval" value="<? echo $StuCetId; ?>" <? echo $CheckedStat1; ?> ></td>
                    <td style="text-align:center"><input type="checkbox" name="ArrStuId2[]" id="StuIdCentAsgn" class="StuIdCentAsgn" value="<? echo $StuCetId; ?>" <? echo $CheckedStat2; ?> ></td>
                    <td style="text-align:center"><input type="checkbox" name="ArrStuId3[]" id="StuIdSeatNumb" class="StuIdSeatNumb" value="<? echo $StuCetId; ?>" <? echo $CheckedStat3; ?> ></td>
                </tr>
                <?
                }
                if($Count==0)
                {
                ?>
                    <tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="7">No Records Found...!</td>
                    </tr>
                    <script>$("#Entpdf").prop("disabled", true);</script>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>