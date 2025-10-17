
<div class="row" id="abc">
    <?//$role_id=$_SESSION['UsrRoleId'];?>
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center"  >Sr No</th>
                    <th>Evaluator Name</th>
                    <th>Students Name</th>
                    <th>Course</th>
                    <th>Branch</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            
            $TeacherId=get_val("select TeacherId from ".TABLE_TPROFILE." where  LoginId='$login_id' ","TeacherId");
			?><script>$(".abc").show();</script><?
           
			
            if($sel_evaltype=="35"){$sel_evaltype='I';}if($sel_evaltype=="36"){$sel_evaltype='E';}
			$SqlStatus="select distinct (TeacherId),ThesisId,RgNo,EmId from ".TABLE_THESIS_DETAILS." where TechType='$sel_evaltype' and Assign_Stat NOT IN ('N','R') and EntryStat='1'" ;
			$ResTH=fexecute($SqlStatus);
            $count=$Complete=$Pending=0;
            while($DataTH=farray_fetch($ResTH))
            {
                extract($DataTH);
                    $TeacherIdArray[]=$TeacherId;
					 $ThesisIdArray[]=$ThesisId;
                    
					 $CheckTeacher= get_val("select TeacherId AS NewTId from ".TABLE_THESIS_RESULTS." where  TeacherId='$TeacherId' and ThesisId='$ThesisId' and  EntryStat='1'","NewTId");
					 $TeacherName=get_val("select CONCAT(FullName,' ',MiddleName,' ',LastName) as tname from ".TABLE_TPROFILE." where TeacherId='$TeacherId'","tname");
					 $StudName=get_val("select CONCAT(Name) as sname from ".TABLE_ICRREGN." where RgNo='$RgNo'","sname");
                     $CfCoId=get_val("select CfCoId from ".TABLE_ICRREGN." where RgNo='$RgNo'","CfCoId");
                     $CoName=GetMasterName(Courses,$CfCoId);
                     $CfBrId=GetMasterId(branch,$EmId);
                     $BrName=GetMasterName(branch,$CfBrId);
					 if($CheckTeacher == 0)
					 {?>
                <tr>
                <tr>
                    <td style="text-align:center"><? echo ++$count; ?></td>
                    <td ><? echo $TeacherName; ?></td>
                    <td ><? echo $StudName; ?></td>
                    <td ><? echo $CoName; ?></td>
                    <td ><? echo $BrName; ?></td>
                    <td class="text-center" valign="top">
                    <? $url="AssignEval.php?StuId=";
                        $name="ReAssign Evaluator";?>
                    <a  href="THAssignEval.php?A=<?echo base64_encode($ThesisId);?>&TechType=<?echo base64_encode($sel_evaltype);?>&CheckTeacher=<?echo base64_encode($TeacherId);?> " style="background-color:<? echo $style_btn_color;?>"   name="view_lc_cert" ><?echo $name; ?></a>
                    </td>
				</tr>
                   <input type="hidden" name="CfBrId[]" value="<? echo $CfBrId;?>">
            <?
                     }
            }
            ?>
            	<?if($count==0)
				{?>
					<tr>
						<td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
				   </tr>
				<?}?>
            </tbody>
        </table>
    </div>
   
    <div class="col-md-12">
    <table id="myTable" class="table table-hover">
        <tr>
            <th >Total No. Of Candidates: <? echo $count; ?></th>
        </tr>
    </table>
    </div>
    <br><br>
</div>
