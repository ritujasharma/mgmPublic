<? require_once("../shared/shared_files.php");?>
<style type="text/css">
    tr td{font-size: 13px !important;}
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <?  $CEnterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName"); 
            	$ExmName=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where SnNo='$sel_session' limit 1 ","ExmFullName");
            ?>
            <p><b>Name Of College  / Centre : </b><? echo $CEnterName; ?> </p>
        </div>
        <div class="col-md-6">
        	<? $Remuneration=get_val("SELECT CdDesc FROM `codes` WHERE CdType='BUDG' and CdId='$RenumTyp' limit 1","CdDesc"); ?>
            <p><b><? echo $Remuneration; ?> : </b> <? echo $ExmName; ?> </p>
        </div>
    </div>
</div>
<div class="tbl">
    <div class="table-responsive">
        <div class="col-md-6">
            <table id="myTable" class="table table-hover">
           <? $FetchQury="select NoOfBlock, CenterSession from CtAssiColgThEx where Centre_type='TH' and CgId='$sel_center' and SnNo='$sel_session' and ExmId='$ExmId' and EntryStat='1'";
            $ResQ=fexecute($FetchQury);
            $Data=farray_fetch($ResQ);
            extract($Data);
            $CenterSession=array_filter(explode("|", $CenterSession));
            $NoOfBlock=array_filter(explode("|", $NoOfBlock));
            if(EXM_TIME_TBL=='IS_EXM_LVL')
            {
                $sqlExm="select ExmDate from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' AND EmId='$EmId' and EntryFlag='E' "; 
                $ResExm=fexecute($sqlExm);
                while ($ExmData=farray_fetch($ResExm)) 
                {
                    $date_value[]=$ExmData['ExmDate'];
                } 
            }
            else
            {
                $MCount=get_val("select count(*) as MCount from CtTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EntryStat='1' and Exm_session='M' limit 1","MCount");
                $ECount=get_val("select count(*) as ECount from CtTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EntryStat='1' and Exm_session='E' limit 1","ECount");
                
                $query="select distinct(Date_sr_no) from ". TABLE_TIME_TABLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$m_sel_course' and BrId='$sel_branch' and EmId='$EmId' and Verified like '%FS%' and delete_stat!='delete' order by Sr_No";                
                $result = fexecute($query);unset($date_value);
                while($rows=farray_fetch($result))
                {   
                    $auto_id=$rows['id'];
                    $date_sr_no=$rows['Date_sr_no'];
                
                    $date_value[]=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$date_sr_no' and SnNo='$m_sel_session' and ExmId='$ExmId'","date_of_exam"); 
                }
            }
            ?>
                <input type="hidden" name="MCount" id="MCount" value="<? echo $MCount; ?>">
                <input type="hidden" name="ECount" id="ECount" value="<? echo $ECount; ?>">
                <tbody>
                    <tr>
                        <?
                            /*foreach ($CenterSession as $key => $value) 
                            {
                                $MCount=0;$MCount=0;
                                if ($value=='M') 
                                {
                                    $ArrMCount[]=$MCount++;
                                }elseif ($value=='E') 
                                {
                                    $ArrECount[]=$ECount++;
                                }
                            }*/
                            ?>
                        <td ><b>No.Session : </b><br><pre> a) Morning : <? echo $MCount; ?> <br> b) Evening : <? echo $ECount; ?></pre>
                            
                        </td>
                     </tr>
                     <tr>
                        <? 
                            $StuCount=get_val("select No_of_students from CtAssign_student_th where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CenterId='$sel_center' and ExmId='$ExmId' and EntryStat='1' limit 1","No_of_students");
                        ?>
                        <td ><b>No. Of Students : </b><pre> <? echo $StuCount; ?></pre></td>
                    </tr>
                    <tr>
                        <td><b>No. Of Blocks : </b><pre><? echo sizeof($NoOfBlock); ?></pre></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-md-6">
            <table id="myTable" class="table table-hover">
                <tbody>
                    <tr>
                        <?
                            $NoOfExamDays1=sizeof($date_value);
                        ?>
                        <input type="hidden" name="NoOfExamDays1" value="<? echo $NoOfExamDays1; ?>">
                    <td><b>No Of Exam Days : </b><pre><? echo $NoOfExamDays1 + 2; ?> (including one day prior to commencement of examination & one day after the examination.)</pre></td>
                    </tr>
                    <tr>
                        <?
                            $date_max=max($date_value);
                            $date_min=min($date_value);
                        ?>
                        <td><b>Exam Period : </b><pre>From : <? echo date("d/m/Y", strtotime($date_min)); ?> &nbsp; To : <? echo date("d/m/Y", strtotime($date_max)); ?></pre></td>
                        <td>
                                <?
                                if ($RenumTyp=='1'){ $CenterCond='TH'; } 
							    elseif ($RenumTyp=='2'){$CenterCond="PR";}
							    elseif ($RenumTyp=='3'){$CenterCond="CAP";}
                                $RoleDetails="select RoleId,TeId from CtAssignRole where SnNo='$sel_session' and ExmId='$ExmId' and Centre_type='$CenterCond' and CntId='$sel_center'";
                                $RoleSql=fexecute($RoleDetails);
                                $RoleCount=fnum_rows($RoleSql);unset($ArrRoleId);
                                while($RoleData=farray_fetch($RoleSql))
                                {
                                    extract($RoleData);
                                    $ArrRoleId[]=$RoleId;
                                    $role=get_val("select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$RoleId' ","role_description");
                                    $t_name=get_val("select FullName from " . TABLE_TPROFILE ." where TId='$TeId'","FullName");
                                    $MiddleName=get_val("select MiddleName from " . TABLE_TPROFILE ." where TId='$TeId'","MiddleName");
                                    $t_lname=get_val("select LastName from " . TABLE_TPROFILE ." where TId='$TeId'","LastName");
                                }
                                ?>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b><!-- Name Of : <? echo $role; ?> </b> &nbsp;&nbsp;<b> -->Role Assigned Count : </b>&nbsp;&nbsp;&nbsp; <? echo $RoleCount; ?>
                            
                            <p>    <?php //echo $t_name." ".$MiddleName." ".$t_lname; ?></p>
                            
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="table-responsive">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center;">Sr.No.</th>
                    <th style="">Expenditure</th>
                    <th style="text-align:center;">Amount(Rs.) </th>
                </tr>
            </thead>
            <tbody>
                <?
                	$SrNo=0;
                	foreach ($ArrRoleId as $Rkey => $Rvalue) 
                	{
                		$GetBAId=get_val("select BAId from BudgAlloc where SnNo='$sel_session' and BATyp='$RenumTyp' and role_id='$Rvalue' and EntryStat='1' order by BAId desc limit 1","BAId");
                		$role=get_val("select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$Rvalue' ","role_description");
                		$SqlQuerychild="SELECT * FROM `BudgAllocChild` where BAId='$GetBAId'";
            			$ResQueryChild=fexecute($SqlQuerychild);
            			
            			unset($EvalRes);
                		while ($ChildData=farray_fetch($ResQueryChild)) 
                		{
                			extract($ChildData);
                			$Exp;
					        //$NoOfSession = $MCount;
					        $NoOfExmDays=$NoOfExamDays1;
					        $BAChExmRate;
					        //$NoOfSession;
					        $BAChExDays;
					        $BAChNonExmRate;
					        
					        $EvalRes[] = eval('return '.$Exp.';');
                		}

                    
                ?>
                    <tr>   
                        <td align="center"><? echo ++$SrNo;?></td>
                        <td align=""><? echo $role;?></td>
                        <td align="center"><? echo  array_sum($EvalRes);?> Rs.</td>
                        
                    </tr>
                <? 	   
           		    }?>
            </tbody>
        </table>
    </div>
</div>