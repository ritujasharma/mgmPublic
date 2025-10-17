<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center;">Assigned Thesis/Dissertation</th>
                    <th style="text-align:center;">Evaluated Thesis/Dissertation</th>
                    <th style="text-align:center;">Flat Rate</th>
                    <th style="text-align:center;">Per Thesis Rate</th>
                    <th style="text-align:center;">Total</th>
                    <th style="text-align:center;">Payment Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            
			?><script>$(".abc").show();</script><?
            //echo $SqlTH="select distinct(TeacherId) from ".TABLE_THESIS_DETAILS." where TeacherId='$sel_eval' and  ThesisId IN (select StuId from ".TABLE_THESIS." where CfCoId='$sel_course' and CfBrId='$sel_branch')";
            $SqlTH="select distinct(TeacherId) from ".TABLE_THESIS_DETAILS." where TeacherId='$sel_eval' ";
			
            $ResTH=fexecute($SqlTH);
            $count=$Complete=$Pending=0;
            $count_sql=fnum_rows($ResTH);
            while($DataTH=farray_fetch($ResTH))
            {
                extract($DataTH);
                $cnt=get_val("select count(TeacherId) as cnt from ".TABLE_THESIS_DETAILS." where TeacherId='$TeacherId' and Assign_Stat!='N'","cnt");
                $cnteval=get_val("select count(TeacherId) as cnteval from ".TABLE_THESIS_DETAILS." where TeacherId='$TeacherId'  and Assign_Stat='R'","cnteval");
                
                $sql_sum="SELECT SUM(tr_ans_count) AS ans_count_tr FROM ".TABLE_THESIS_RemuTran." where tr_session='$sel_session' and tr_teacher_name='$sel_eval' and tr_course_id='$sel_course' and 	tr_branch_code='$sel_branch' and tr_status!=''";
                $res_sum=fexecute($sql_sum);
                $data_sum=farray_fetch($res_sum);
                $ans_sum=$data_sum['ans_count_tr'];
                if ($ans_sum!="") 
                {
                    
                    if ($cnteval>$ans_sum) 
                    {
                        $cnteval=$cnteval-$ans_sum;
                    }
                }
                
                $co_level=get_val("select CfLevelId from Courses where CfCoId='$sel_course'","CfLevelId");
            ?>
                <tr>
                    <td  style="text-align:center;"><?echo $cnt;?></td>
                    <td  style="text-align:center;"><?echo $cnteval;?></td>		
                    <?if ($cnteval!='0') 
						{
							$get_rate="select * from  ".TABLE_THESIS_Remu." where CfLevelId='$co_level' and IsDelete='0' and SnNo <= '$sel_session' and CfCoId='$sel_course' "; 
						}

						 $result_rate=fexecute($get_rate);
						 while($rec=farray_fetch($result_rate))
						 {
						    extract($rec);
						    
							?>
							
							<td  style="text-align:center;"><?echo $FlatRate;?></td>
							<td  style="text-align:center;"><?echo $PerThesisRate;?></td>
							<?
							if ($cnteval<=$NoOfThesis) 
							{
								$total_rate=$FlatRate;
							}elseif($cnteval>$NoOfThesis){
							 	$total_rate=$PerThesisRate*$cnteval;
							}

							?>
							<?//$total_rate=$FlatRate*$cnteval;?>
							<td  style="text-align:center;"><?echo $total_rate;?></td>
							
							
							<td  style="text-align:center;">
							<?
								//echo $cb_query="select count(*) as num  from ct_remu_transaction where tr_session='$m_sel_session' and tr_teacher_name='$get_teacher_name' and tr_course_id='$m_sel_course' and tr_sub_code='$sel_subject_mast' and tr_ans_count='$cnteval'";
								//$cb_result=fexecute($cb_query);
								//echo$count_t=get_val($cb_query,"num");
					
								 //if($count_t>'0')
								 //if($cnt==$ans_sum)
								 //if($cnteval==$ans_sum)
									 /* echo "eval".$cnteval;
									 echo "ans".$ans_sum; */
									 $cntevals=get_val("select count(TeacherId) as cntevals from ".TABLE_THESIS_DETAILS." where TeacherId='$TeacherId'  and Assign_Stat='R'","cntevals");
								 if($cntevals==$ans_sum)
								 {
									?>
										<label for="session"><font color="red">Paid </label>
									<?
								 }
								 else
								 {
									 ?>
										<input type="checkbox" name="chk_<?echo $sel_branch;?>" value="yes">
							</td>
						    <?}												
							}?>
                            	<input type="hidden" name="get_esid[]" value="<?echo $sel_branch;?>">
						 	<input type="hidden" name="total_<?echo $sel_branch;?>" value="<?echo $total_rate;?>">
							<input type="hidden" name="rate_<?echo $sel_branch;?>" value="<?echo $PerThesisRate;?>">
							<input type="hidden" name="ans_count_<?echo $sel_branch;?>" value="<?echo $cnteval;?>">
							<!--<input type="hidden" name="min_count_<?echo $sel_subject_mast;?>" value="<?echo $NoOfThesis;?>">-->
                </tr>
            <?
            }
            $disabled="";
					if($count_t!=0)
					{$disabled="disabled";}
				/* elseif($cnt!=$cnteval)
				{
					$disabled="disabled";
				} */
					if($count_sql==0){
						$disabled="disabled";
					 ?><td colspan="7" align="center"><p style="font-size:12px;color:red;">No Record Found..!</p></td><?}?>
            
            </tbody>
        </table>
        </center>
    </div>
    <div class="form-group col-md-12"  >
        <label >Remark &nbsp;&nbsp;<font style="color:red;font-size:20px;">*</font> </label>
        <input type="textarea"  rows="10" name="status" required="required"></textarea>
        
        
            <input  type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-success btn-sm" <? echo $disabled; ?> onclick='ajax_combo3("THRemuSessionSave.php","#THRemuSession","#State_display","",".body_overlay","SaveTHRemuSession");'  />
    
        <? if ($sel_session!="" and $sel_eval!="") 
        {?>
            <a href="THRemuPaidPayPdf.php?teacher=<?echo $sel_eval;?>" target="_blank" class="btn btn-primary btn-sm <? echo $disabled; ?>" >Payment PDF</a>
        <?} ?>
        <!--<?if($cnt!=$cnteval){?>
        <span style="color:red;margin-left: 60px;font-size: 15px;">Evaluation is Not Completed..!<span>
        <?}?>-->
    </div>



    
					
    <div class="form-group col-md-12" style="padding-top:10px;">
							<label>Paid Teacher Remuneration Details List</label>
							<table id="myTable"  class="table table-hover">
							 <thead>
								<tr>
									<th id="size">Sr No</th>
									<th id="size">Date</th>
									<th id="size">Course Name</th>
									<th id="size">Branch Name</th>
									<th id="size">Thesis Count</th>
									<th id="size">Per Thesis Rate</th>
									<th id="size">Total</th>
									<th id="size">Status</th>
									<th id="size">Single Pdf</th>
								</tr>
							 </thead>
							<?
								if ($m_sel_branch!='') 
								{
									$Subcond=" and 	tr_branch_code='$sel_branch'";
								}
								if ($sel_ppr!='') 
								{
									$PaperCond=" and tr_paper='$sel_ppr'";
								}
								if ($sel_section!='') 
								{
									$SectionCond=" and tr_section='$sel_section'";
								}
								$fetch_query="select * from ".TABLE_THESIS_RemuTran." where tr_session='$sel_session' and tr_teacher_name='$sel_eval' and tr_course_id='$sel_course' ";// $Subcond $PaperCond $SectionCond die();
								$count=0;
								$fetch_result=fexecute($fetch_query);										
								while($fecth=farray_fetch($fetch_result))
								{
									$count++;
									$f_date=$fecth['tr_date'];
									$tr_id=$fecth['tr_id'];
									$f_session=$fecth['tr_session'];
									$f_teacher=$fecth['tr_teacher_name'];
									$f_course=$fecth['tr_course_id'];
									//$f_subject=$fecth['tr_sub_code'];
									$f_branch=$fecth['tr_branch_code'];
									$sel_ppr=$data['tr_paper'];
									$sel_section=$data['tr_section'];
									$f_ans_cnt=$fecth['tr_ans_count'];
									$f_applicable_rate=$fecth['tr_applicable_rate'];
									$f_total=$fecth['tr_total'];
									$f_status=$fecth['tr_status'];
									$f_date=date("d-m-Y");
									$External_autoid=get_val("select EsId from ExamSub where EsType='E' and EsParent='$sel_subject_mast' and EsEmId='$EmId' and EsThPr='EX' limit 1","EsId");
							
									$HeadAutoId=get_val("select EsId from ExamSub where EsType='H' and EsParent='$External_autoid' and EsEmId='$EmId' and EsThPr='TH' limit 1","EsId");

									$PaperId=get_val("select EsId from ExamSub where EsType='P' and EsParent='$HeadAutoId' and EsThPr='$sel_ppr' limit 1","EsId");
									$PaperName=get_val("select EsName from ExamSub where EsType='P' and EsParent='$HeadAutoId' and EsThPr='$sel_ppr' limit 1","EsName");
							
									$SectionId=get_val("select EsId from ExamSub where EsType='Sx' and EsParent='$PaperId' and EsThPr='$sel_section' limit 1","EsId");
									$SectionName=get_val("select EsName from ExamSub where EsType='Sx' and EsParent='$PaperId' and EsThPr='$sel_section' limit 1","EsName");
								?>
								<tr>
									<td style="font-size: 12px;"><?echo $count;?></td>
									<td style="font-size: 12px;"><?echo $f_date;?></td>
									
									<td style="font-size: 12px;">
										<?
											$course_name=get_val("select CoName from Courses where CfCoId='$f_course'","CoName");
											echo $course_name;
										?>
									</td>
									<td style="font-size: 12px;">
										<?
											$branch_name=get_val("select branch_name from branch where CfBrId='$f_branch'","branch_name");	
											
											echo $branch_name;echo "<br>";
											echo $PaperName;echo "<br>";
											echo $SectionName;echo "<br>";
										?>
									</td>
									<td style="font-size: 12px;"><?echo $f_ans_cnt;?></td>
									<td style="font-size: 12px;"><?echo $f_applicable_rate;?></td>
									<td style="font-size: 12px;"><?echo $f_total;?></td>
									<td style="font-size: 12px;"><?echo $f_status;?></td>
									<td style="font-size: 12px;"><a href="THRemuPaidPayPdf.php?tr_id=<?echo $tr_id;?>" target="_blank" class="btn btn-primary btn-xs" >Payment PDF</a></td>
								</tr>
								<?
								}if($count==0){
							?><tr>
							<td colspan="9" align="center"><p style="font-size:12px;color:red;">No Record Found..!</p></td><?}?>
							</tr>
            </tbody>
        </table>   
    </div>
