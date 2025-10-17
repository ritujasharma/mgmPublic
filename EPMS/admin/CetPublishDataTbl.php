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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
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
</script>
<div class="container-fluid">
<?
if($StuPubStatS=='1')
{
    $SqlStudents="select StuId from CtCetStuRequest where SnNo='$sel_session' and StuPrefLocation='$District'";
    $ResStudents=fexecute($SqlStudents);
    while($GetStudents=farray_fetch($ResStudents))
    {
        extract($GetStudents);
        $ArrOfDbStuId[]=$StuId;
    }
}
elseif($StuPubStatS=='2' or $StuPubStatS=='3')
{
    $SqlStudents="select StuId from CtCetStuMarksMaster where SnNo='$sel_session' and StuId In (select StuId from CtCetStuRequest where SnNo='$sel_session' and StuPrefLocation='$District')";
    $ResStudents=fexecute($SqlStudents);
    while($GetStudents=farray_fetch($ResStudents))
    {
        extract($GetStudents);
        $ArrOfDbStuId[]=$StuId;
    }
}
elseif($StuPubStatS=='4')
{
    $SqlStudents="select StuId from CtCetStuMarksMaster where SnNo='$sel_session' and StuId In (select StuId from CtCetStuRequest where SnNo='$sel_session' and StuPrefLocation='$District') and StuId In (select StuId from CtCetAllotMaster where AllotStat='A')";
    $ResStudents=fexecute($SqlStudents);
    while($GetStudents=farray_fetch($ResStudents))
    {
        extract($GetStudents);
        $ArrOfDbStuId[]=$StuId;
    }
}
$SqlPublish="select * from TabStuPersonal where (StuAdmMode='3' or StuAdmMode='7') and StuStat='1' and StuSnNo='$sel_session' and StuId IN ( '" . implode($ArrOfDbStuId, "', '") . "' )";
$ResPublish=fexecute($SqlPublish);
?>
<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Student Name</th>
            <th style="text-align:left;">Mother Name</th>
            <th style="text-align:center;">Gender</th>
            <th style="text-align:center;">Date of Birth</th>
            <th style="text-align:center;">View Profile</th>
            <th width="10%" style="text-align:center"><input type="button" style="width:100px;" id="toggle1" value="Select All" class="btn btn-primary btn-xs" onClick="ApprovalFunction()" /></th>
        </tr>
    </thead>
    <tbody>
        <?
        while($GetPublish=farray_fetch($ResPublish))
        {
            extract($GetPublish);
            $ArrOfDbPubStat=array_filter(explode("|",$StuPubStat));
            $CheckedStat="";
            if(in_array($StuPubStatS,$ArrOfDbPubStat)){ $CheckedStat="checked"; }
            ?>
            <tr>
            <td style="text-align:center;"><? echo ++$SrCounter; ?></td>
            <td style="text-align:left;"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng; ?></td>
            <td style="text-align:left;"><? echo $StuMothNameEng; ?></td>
            <td style="text-align:center;"><? echo $StuGender; ?></td>
            <td style="text-align:center;"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
            <td style="text-align:center;"><a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a></td>
            <td style="text-align:center;"><input type="checkbox" name="ArrStuId[]" id="StuIdApproval" class="StuIdApproval" value="<? echo $StuId; ?>" <? echo $CheckedStat; ?>></td>
            </tr>
            <input type="hidden" name="ArrOfStuId[]" id="ArrOfStuId[]" value="<? echo $StuId; ?>">
            <input type="hidden" name="ArrOfStuPubStat[]" id="ArrOfStuPubStat[]" value="<? echo $StuPubStat; ?>">
            <?
        }
        ?>
    </tbody>
</table>
</div>
