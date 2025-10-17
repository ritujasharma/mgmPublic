<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                <th style="text-align:center">Sr No</th>
					<th >Session</th>
					<th >Faculty</th>
					<th >Course Level</th>
					<th >Course</th>
					<th >No Of Thesis</th>
					<th >Flat Rate</th>
					<th >Per Thesis Rate</th>
					<th  style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            
			$SqlTH="select * From ".TABLE_THESIS_Remu." where CfLevelId='$CfLevelId' and CfCoId='$sel_course' and IsDelete='0' and SnNo <= '$sel_session' ";
			$ResTH=fexecute($SqlTH);
            $count=$Complete=$Pending=0;
            while($DataTH=farray_fetch($ResTH))
            {
                extract($DataTH);
                $SnName=GetSnName($SnNo);
                $snname=get_val("select SnNo, Concat(SnName,' - ',SnYear) as SnName from " . TABLE_SESSION . " where SnNo='$SnNo'","SnName");
                $course_level=get_val("select LevelDesc from CtCourseLevel where LevelId='$CfLevelId'","LevelDesc");
                $course_name=get_val("select concat(CoCode,' - ',CoName) as CoName from Courses where CfCoId='$sel_course'","CoName");
            ?>
                <tr>
                    <td  style="text-align:center"><? echo ++$count;?></td>
                    <td  ><? echo $snname;?></td>
                    <td  ><? echo $sel_faculty;?></td>
                    <td ><? echo $course_level;?></td>
                    <td ><? echo $course_name;?></td>
                    <td ><? echo $NoOfThesis;?></td>
                    <td ><? echo $FlatRate;?></td>
                    <td ><? echo $PerThesisRate;?></td>
                    <td style="text-align:center">
                        <a href="#" onclick='return ajax_combo3("THAddRemuSave.php","#THAddRemu","#State_display","",".body_overlay","edit_state","<? echo $Id; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                        <a href="#" onclick="return DelBosFacMem(<?echo $Id;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
                    </td>
                </tr>
            <?
            }
            if($count==0)
				{?>
					<tr>
						<td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
					   
					</tr>
				<?}?>
            
            </tbody>
        </table>
    </div>
   