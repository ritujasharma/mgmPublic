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
function avg(StuCetId)
{
	
	var name="#remarks_"+StuCetId;
	var Select="#StuAttendStat_"+StuCetId;
	var ID = document.getElementById('StuAttendStat_'+StuCetId).value;
	if (ID=='3') 
	{
		$('#remarks_'+StuCetId).prop("disabled",false);
	}
	else
	{
		$('#remarks_'+StuCetId).prop("disabled",true);
	}
}
</script>
<table id="myTable" class="table table-hover">
	 <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Seat No.</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Attendance</th>
            <th style="text-align:center">Remarks</th>
        </tr>
    </thead>
    <tbody>
    	<?
    	$SqlStudList="select a.StuCetId,a.StuId, a.StuRollNo, a.StuExmCent, a.StuUniqId,a.StuAttendStat,a.StuAttendRmk, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.StuExmCent='$sel_college' order by a.StuPrefLocation";
    	 $ResStudList=fexecute($SqlStudList);
    	 $Count=0;
    	 while($GetStudList=farray_fetch($ResStudList))
    	 {
    	 	$GetMarks="NA";
    	 	extract($GetStudList);

    	 	$StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
    	 	$GetMarks=get_val("select StuMarks from CtCetStuMarksMaster where SnNo='$sel_session' and EntId='$EntId' and StuId='$StuId' and StuRollNo='$StuRollNo' order by MarksId desc limit 1","StuMarks");
    	 	$StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
    	 	$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
                 if( $StuPhyHand==''){$StuPhyHand="NA";}
            $GetStudAtt=get_val("select CdDesc from codes where CdId='$StuAttendStat' and CdType='Exm_Atnd'","CdDesc");

    	 	$ArrStuCetId[]=$StuCetId;
    	 	$ArrStuAttendStat[]=$StuAttendStat;
    	 ?>
    	 <tr>
    	 	<td style="text-align:center"><?echo ++$Count;?></td>
    	 	<td style="text-align:left"><?echo $StudentName;?></td>
    	 	<td style="text-align:center"><?echo $StuRollNo;?></td>
    	 	 <td style="text-align:center"><? echo $StuGender; ?></td>
    	 	 <td style="text-align:center"><? echo $StuCaste; ?></td>
    	 	 <td style="text-align:center"><? echo $StuPhyHand; ?></td>
    	 	 <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
    	 	 <td style="text-align:center">
			 <?SelectCodes("","1","","StuAttendStat_$StuCetId",' avg("'. $StuCetId.'")',$compl,"","Exm_Atnd");?></td> 
			 <td style="text-align:center;">
				   <?
					if($StuAttendStat==3)
					{
						$disabled='';
					}
					else
					{
						$disabled='disabled';
					}?>
					<input type="text" name="remarks_<? echo $StuCetId; ?>" id="remarks_<? echo $StuCetId; ?>" value='<? echo $StuAttendRmk; ?>' <? echo $disabled;?> >
			 </td>
    	 </tr>
    	   <input type="hidden" name="ArrStuCetId[]" id="ArrStuCetId[]" value="<? echo $StuCetId; ?>">
    	 <?
    	
    	}
    	if($Count==0)
        {
	      ?><tr>
	         <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
	       </tr><?
        }
       
        foreach ($ArrStuCetId as $StudIndex => $SingleStudId)
        {
        	$StudAttStat=$ArrStuAttendStat[$StudIndex];
        	if($StudAttStat==''){ $StudAttStat='1';}
        	$Variable="StuAttendStat_".$SingleStudId;
        	?><script>$("#<? echo $Variable; ?>").val('<? echo $StudAttStat; ?>');</script><?
        }

    	?>
    </tbody>
</table>
<script type="text/javascript">
/* 	function Rmk(Id,StuCetId)
	{
		var name="#StuAttendStat_"+StuCetId;

		if (Id=='3') 
		{
			$(name).attr("disabled",false);
		}
        else
        {
            $(name).attr("disabled",true);
        }
	} */
</script>