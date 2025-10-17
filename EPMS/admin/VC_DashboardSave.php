<?php
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if ($_REQUEST['spcl_value']=='ShowAdmStudent') 
{
    // $SqlCtDefExam="select ExmFullName,SnNo,ExmId from CtDefExam where ExmStat='1' and ExmId='$del_id' limit 1";
    // $ResCtDefExam=fexecute($SqlCtDefExam);
    // $DataDefExm=farray_fetch($ResCtDefExam);
    // extract($DataDefExm);
    $SnNo=$del_id;
    $SqlFaculty="SELECT CfFacId,FcDesc FROM `Faculty` where EntryStat='1'";
    $ResFaculty=fexecute($SqlFaculty);
	$counts = 0;
    while($DataFaculty=farray_fetch($ResFaculty))
    {
        extract($DataFaculty); ?>
		<div class="panel-group" id="accordion">
			<div class="panel panel-default">
			 <? $SnCount = ++$counts;?>
			  <a data-toggle="collapse" data-parent="#accordion" href="#collapse<? echo $SnCount; ?>">
				  <div class="panel-heading">
					<i class="fa fa-arrow-down" style="float:right;" aria-hidden="true"></i>
					<h5 class="panel-title"><? echo $FcDesc; ?></h5>
				  </div>
			  </a>
			  <div id="collapse<? echo $SnCount; ?>" class="panel-collapse collapse">
				<div class="panel-body">
					<table id="" class="table table-hover table-bordered" style='font-size:13px;'>
					<thead>
						<tr>
						<th style='text-align:center' width="5%">Sr No</th>
						<th style="text-align: left">Course Name</th>
						<th style="text-align: right" width="10%"> </th>
						<th style='text-align:center' width="10%">Intake</th>
						<th style='text-align:center' width="10%"># Students</th>
						<th style='text-align:center' width="10%">Show</th>
						</tr>
					</thead>
					<tbody><?
						$SqlCourses="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in (select CfCoId from cocolleges where SnNo='$SnNo' and EntryStat='1') and IsExamDept='1' and CoStat='1' and EntryStat='1' and CfFcId='$CfFacId'";
						
						$ResCourses=fexecute($SqlCourses);
						while($DataCourses=farray_fetch($ResCourses))
						{
							extract($DataCourses);
							$Intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$SnNo' and  CfCoId='$CfCoId'","Intake");
							
							$AdmitedCount=get_val("select count(distinct a.RgNo) as Count from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo and a.CfCoId=b.CfCoId where a.SnNo='$SnNo' and a.CfCoId='$CfCoId' and EntryFlag='E'","Count");
							?>
							<tr>
								<td align="center"><? echo ++$Count; ?></td>
								<td><? echo $CoName; ?></td>
								<td align="left"><meter id="disk_d" value="<?echo $AdmitedCount/$Intake; ?>" style="width:100%"></meter></td>
								<td align="center"><? echo $Intake; ?></td>
								<td align="center"><? echo $AdmitedCount; ?></td> 
								<td align="center"><a href='#' onclick='ShowReport("<?echo base64_encode($CfCoId);?>");'>Report</a></td>
								<input type="hidden" name="HidCfCoId[]" id="HidCfCoId" value="<? echo $CfCoId; ?>">
								<input type="hidden" name="HidInake[]" id="HidInake" value="<? echo $Intake; ?>">
								<input type="hidden" name="HidStuCou[]" id="HidStuCou" value="<? echo $AdmitedCount; ?>">
							</tr><?
						}?>
					</tbody>
				</table>
				</div>
			  </div>
			</div>
		</div>
        <?
    }?>
    <input type="hidden" name="HidSnNo" id="HidSnNo" value="<? echo $SnNo; ?>"><?
}

elseif ($_REQUEST['spcl_value']=='ShowStuCasteRpt') 
{

    $SqlCategoy="select * from CtCatMaster where IsActive='1'";
    $ResCategoy=fexecute($SqlCategoy);
    unset($ArrCatId); unset($ArrCatCode);
    while($GetCategoy=farray_fetch($ResCategoy))
    {
        extract($GetCategoy);
        $ArrCatId[]=$CatId;
        $ArrCatCode[]=$CatName." ( ".$CatCode." ) ";
    }
    $SqlCollege= "select CgId, CgName From Colleges where CgId in (select CfCgId from cocolleges where CfCoId='$del_id' and SnNo='$SnNo' and EntryStat='1') and EntryStat='1'";
    $ResCollege=fexecute($SqlCollege);
    while($GetCollege=farray_fetch($ResCollege))
    {
        extract($GetCollege);
        $SqlJoinAdmIcr="select b.Caste,group_concat(sex) as Sex from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo and a.CfCoId=b.CfCoId and a.CgId=b.CgId where a.SnNo='$SnNo' and a.CfCoId='$del_id' and EntryFlag='E' and a.CgId='$CgId' group by caste";
        $ResJoinAdmIcr=fexecute($SqlJoinAdmIcr);
        unset($ArrOfCaste); unset($ArrOfSex);
		$SnCount =0;
        while($GetJoinAdmIcr=farray_fetch($ResJoinAdmIcr))
        {
            extract($GetJoinAdmIcr);
            $ArrOfCaste[]=$Caste;
            $ArrOfSex[]=explode(',',$Sex);
        }
        ?>
        <div class='col-md-12 '>
			<div class="panel-group" id="accordion">
				<div class="panel panel-default">
				 <? $SnCount = ++$counts;?>
				  <a data-toggle="collapse" data-parent="#accordion" href="#collapse<? echo $SnCount; ?>">
					  <div class="panel-heading">
						<i class="fa fa-arrow-down" style="float:right;" aria-hidden="true"></i>
						<h5 class="panel-title">College : <? echo $CgName; ?></h5>
					  </div>
				  </a>
				  <div id="collapse<? echo $SnCount; ?>" class="panel-collapse collapse">
					<div class="panel-body">
					<table id="myTable"class="table mytable table-hover table-bordered" style="font-size:13px;">
						<thead>
							<tr>
								<th style="text-align:center" width="5%">Sr.No</th>
								<th>Category</th>
								<th style="text-align:center">Girls</th>
								<th style="text-align:center">Boys</th>
							</tr>
						</thead>
						<tbody><?$C=1;
							foreach($ArrCatId as $Index=>$SingleCate)
							{
								$Category=$ArrCatCode[$Index];
								if(in_array($SingleCate,$ArrOfCaste))
								{
									$CasteWiseSexArr=$ArrOfSex[array_search($SingleCate,$ArrOfCaste)];
								}
								else {
									$CasteWiseSexArr='';
								}
								$ArrCountMF=array_count_values($CasteWiseSexArr);?>
								<tr>
									<td align="Center"><?echo $C++;?></td>
									<td><?echo $Category;?></td>
									<td align="Center">
										<?if(empty($ArrCountMF['F'])){ echo "0";}else{echo $ArrCountMF['F'];}?>
									</td>
									<td align="Center">
										<?if(empty($ArrCountMF['M'])){ echo "0";}else{echo $ArrCountMF['M'];}?>
									</td>
								</tr><?
							}?>
						</tbody>
					</table>
					</div>
				  </div>
				</div>
			</div>
        </div><?
    }      
}

elseif ($_REQUEST['spcl_value']=='ClgWiseSemDiff') 
{

    $SqlExams="SELECT EmName,EmId FROM `Exams` where CfCoId='$del_id' and EntryStat='1' and CfBrId in (SELECT CfBrId FROM `branch` where CfCoId ='$del_id' and IsActive='1' and EntryStat='1') order by EmSrNo asc";
    $ResExams=fexecute($SqlExams);
    unset($ArrEmName); unset($ArrEmId);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrEmName[]=$EmName;
        $ArrEmId[]=$EmId;
    }
   ?>
    <div class='col-md-12 '>
        <table id="myTable"class="table mytable table-hover table-bordered" style="font-size:13px;">
            <thead>
                <tr>
                    <th style="text-align:center" rowspan="2">Sr.No</th>
                    <th rowspan="2">College Name</th>
                    <th style="text-align:center" colspan="<? echo count($ArrEmName);?>"> # Admissions Count </th>
                </tr>
                <tr>
                    <?
                    foreach($ArrEmName as $EmName)
                    {
                        ?><th style="text-align:center" ><?echo $EmName;?></th><?
                    }?>
                </tr>
            </thead>
            <tbody><?
                $SqlCollege= "select CgId, CgName From Colleges where CgId in (select CfCgId from cocolleges where CfCoId='$del_id' and SnNo='$SnNo' and EntryStat='1') and EntryStat='1'";
                $ResCollege=fexecute($SqlCollege);$C=1;
                while($GetCollege=farray_fetch($ResCollege))
                {
                    extract($GetCollege);?>
                    <tr>
                        <td align="center"><? echo $C++; ?></td>
                        <td><? echo $CgName; ?></td>
                        <?
                        foreach($ArrEmId as $Index => $EmId)
                        {
                            $AdmStud=get_val("select count(AfId) as AfIdCnt from CtAdmsnForm  where SnNo='$SnNo' and CfCoId='$del_id' and EntryFlag='E' and CgId='$CgId' and EmId='$EmId'","AfIdCnt"); ?>
                            <td align="center"><? echo $AdmStud;?></td><?
                        }?>
                    </tr> <?
                }?>
            </tbody>
        </table>
    </div><?
}

elseif ($_REQUEST['spcl_value']=='ClgWiseResStat') 
{?>
	<div class='col-md-12 '>
		<h3>Result Statistics</h3>

	<table id="myTable"class="table mytable table-hover table-bordered" style="font-size:13px;">
	
		<tbody>
		<?
		$sql_branch="select CfBrId, concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name from " . TABLE_BRANCH . " where  CfCoId!='' and  CfCoId='$del_id' and EntryStat='1'";
		$Ressql_branch=fexecute($sql_branch);
		while($DataResbranch=farray_fetch($Ressql_branch))
		{
			extract($DataResbranch);
			$ArrCfBrId[]=$CfBrId;
			$ArrBrName[]=$branch_name;
		}

		$SqlCtDefExam="select ExmFullName,SnNo,ExmId from CtDefExam where ExmStat='1' and SnNo='$SnNo'";
		$ResCtDefExam=fexecute($SqlCtDefExam);
		while($DataDefExm=farray_fetch($ResCtDefExam))
		{
			extract($DataDefExm);
			?>
			
			<tr>
				<th><? echo $ExmFullName;?></th>
			</tr>
			<?
			foreach($ArrBrName as $KeyBr =>$BrName)
			{
				$BrId=$ArrCfBrId[$KeyBr];
				$TdId="#div".$ExmId.$BrId;
				$PassParam="|".$ExmId."|".$BrId."|".$del_id."|";?>
				<tr>
	
					<td>
						<a onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","<? echo $TdId;?>","",".body_overlay","ShowResStatColg","<? echo $PassParam; ?>")' ><b><? echo $BrName;?></b> </a>
					</td>
				</tr>
				
				<tr><td  id="<? echo "div".$ExmId.$BrId;?>"> </td></tr><?
			}
		}?>
		</tbody>
		</tabe>
		</div><?
}

elseif ($_REQUEST['spcl_value']=='ShowResStatColg') 
{
	
	$ArrPara=explode('|',$del_id);
	$ExmId=$ArrPara[1];
	$BrId=$ArrPara[2];
	$CoId=$ArrPara[3];
	$ExmSrNo=GetExmSrNo($ExmId);
	?><script> $('<? echo "#".$BrId;?>').show();</script><?
	$SqlExams="SELECT EmName,EmId FROM `Exams` where CfCoId='$CoId' and EntryStat='1' and CfBrId='$BrId' order by EmSrNo asc";
    $ResExams=fexecute($SqlExams);
	unset($ArrEmName); unset($ArrEmId);
	$ExamWiseCondiValue=array();
	$ExamWiseCondiOperator=array();
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrEmName[]=$EmName;
		$ArrEmId[]=$EmId;
	}
	?>
        <table id="myTable"class="table mytable table-hover table-bordered" style="font-size:13px;">
            <thead>
                <tr>
                    <th style="text-align:center" rowspan="2" width="5%">Sr.No</th>
                    <th rowspan="2">College Name</th>
					<?
                    foreach($ArrEmName as $EmName)
                    {
                        ?><th style="text-align:center" colspan="3"><?echo $EmName;?></th><?
                    }?>
                </tr>
               
				<tr>
				<?
                    foreach($ArrEmName as $EmName)
                    {?>
					<th style="text-align:center">Pass</th>
					<th style="text-align:center">Fail</th>
					<th style="text-align:center">ATKT</th>
					<?
					}?>
				</tr>
            </thead>
            <tbody><?
			
                $SqlCollege= "select CgId, CgName From Colleges where CgId in (select CfCgId from cocolleges where CfCoId='$CoId' and SnNo='$SnNo' and EntryStat='1') and EntryStat='1'";
                $ResCollege=fexecute($SqlCollege);$C=1;
                while($GetCollege=farray_fetch($ResCollege))
                {
					extract($GetCollege);
					
					$ClgPara=base64_encode("|".$ExmId."|".$BrId."|".$CoId."|".$CgId."|");
					
					?>
                    <tr>
                        <td align="center"><? echo $C++; ?></td>
                        <td><a href="#" onclick='ToRedirect("<?echo $ClgPara;?>");'><? echo $CgName; ?></a></td>
                        <?
                        foreach($ArrEmId as $Index => $EmId)
                        {
							
            				$WhereCondi="SnNo='$SnNo' and ExmId='$ExmId' and EfStrId='$BrId' and EfEmId='$EmId' and EfCgId='$CgId' and EntryFlag='E' and EfPayStat='E' ";
        
							$TotalStudents=get_val("SELECT count(EfId) as Tot FROM `ExamForms` where $WhereCondi ","Tot");
							//echo "SELECT count(EfId) as ResPass FROM `ExamForms` where $WhereCondi and ResProStat='1'  and EfResult='P'";
							$PassResultStudents=get_val("SELECT count(EfId) as ResPass FROM `ExamForms` where $WhereCondi and ResProStat='1'  and EfResult='P'","ResPass");
							
							$FailATKT=get_val("SELECT count(EfId) as ATKT FROM `ExamForms` where SnNo='$SnNo' and ExmId='$ExmId' and EfStrId='$BrId' and EfEmId='$EmId' and EfCgId='$CgId' and EntryFlag='E' and EfPayStat='E'  and EfResult!='P' and ResProStat='1' and EfRemark='0' and EfPress='ATKT' ","ATKT");

							$FailResultStudents=$TotalStudents-($FailATKT+$PassResultStudents+$ABStudents);
                           ?>
                            <td align="center"><? echo $PassResultStudents;?></td>
                            <td align="center"><? echo $FailResultStudents;?></td>
                            <td align="center"><? echo $FailATKT;?></td>
							<?
						}?>
						<div id="qqq"></div>
                    </tr> <?
                }?>
            </tbody>
        </table>
    </div><?

}
elseif ($_REQUEST['spcl_value']=='ShowMarksDash') 
{
	$ArrPara=explode('|',$del_id);
	$ExmId=$ArrPara[1];
	$sel_branch=$ArrPara[2];
	$sel_course=$ArrPara[3];
	$SqlCourse="SELECT CfFcId as sel_faculty,CfLevelId as GetCoLvl FROM `Courses` where CfCoId='$sel_course' and CoStat='1' and EntryStat='1'limit 1";
	$ResCourse=fexecute($SqlCourse);
	$GetCourse=farray_fetch($ResCourse);
	extract($GetCourse);
	$sel_college=$ArrPara[4];
	$sel_session=$ArrPara[5];
	$EmId=$ArrPara[6];
	 include 'MarksDashBoardNCommon.php';
}