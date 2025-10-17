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
<?
if($sel_faculty==''){ exit(); }

?>
<div id="abc">
    <div class="col-md-12 col-md-offset-0">
        <div class='fluid-container'>
            <b>
            <div class='row' style='padding-bottom:10px;'>
                <div class='col-md-6'>List Of Advertise</div>
            </div>
            </b>
            <table id="myTable" class="table table-hover">
                <thead>
                <tr>
                    <th style="text-align:center">Advertise No</th>
                    <th style="text-align:left">Course Name</th>
                    <th style="text-align:left">Start Date</th>
                    <th style="text-align:left">End Date</th>
                    <th style="text-align:left">Last Updated</th>
                    <th style="text-align:left">Action</th>
                </tr>
                </thead>
                <tbody>
                    <?
                    $SqlCount="select distinct(AdvtNo) as CntAdvtNo,IsApprove from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1'";
                    $Res=fexecute($SqlCount);
                    $Counters=0;
                    while ($Data=farray_fetch($Res)) 
                    {
                        ++$Counters;
                        $AdvtNo=$Data['CntAdvtNo'];
                        $IsApprove=$Data['IsApprove'];
                        $AdvtType=get_val("select AdvtType from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' and AdvtNo='$AdvtNo' order by Id asc  limit 1","AdvtType");
                        $GetDesc=get_val("select CdDesc from codes where CdType='CET_ADVT' and CdId='$AdvtType' order by CdSeq limit 1","CdDesc");
                        $CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
                        $StartDate=get_val("select min(StartDate) as srtdate  from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' and AdvtNo='$AdvtNo' order by Id asc  limit 1","srtdate");
                        $EndDate=get_val("select max(EndDate) as Enddate  from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' and AdvtNo='$AdvtNo' order by Id asc  limit 1","Enddate");
                        $EntryDate=get_val("select EntryTime  from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' and AdvtNo='$AdvtNo' order by Id desc  limit 1","EntryTime");
                        $d=strtotime($EntryDate);
                        

                    ?>
                    <tr>
                        <td style="text-align:center"><? echo $AdvtNo; ?></td>
                        <td style="text-align:left"><? echo $CourseName; ?></td>
                        <td style="text-align:left"><? echo date("d-m-Y", strtotime($StartDate)); ?></td>
                        <td style="text-align:left"><? echo date("d-m-Y", strtotime($EndDate)); ?></td>
                        <td style="text-align:left"><? echo date("d-m-Y h:i:sa", $d); ?></td>
                        <td style="text-align:left">
                            
                            <select name="Approv_<? echo $AdvtNo; ?>" id="Approv_<? echo $AdvtNo; ?>">
                                <option value="">Select</option>
                                <option value="Y" <? if ($IsApprove=='Y') { echo"selected"; } ?> >Approve</option>
                            </select>
                            <!-- <option value="N">Reject</option> -->
                        </td>
                        </td>
                    </tr>
                    <input type="hidden" name="ArrOfAdvtNo[]" value="<? echo $AdvtNo;?>" id="ArrOfAdvtNo">
                    <?
                    }
                    if ($Counters==0) 
                    {   
                    ?>
                    <tr>
                        <td colspan="4" align="center"><span style="color: red;font-size: 12px;text-align: center;">No Records Found..!</span></td>
                    </tr>
                <? }?>
                </tbody>
            </table>
        </div>
    </div>
</div>

