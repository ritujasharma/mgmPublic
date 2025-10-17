<?
    session_start();
    $CgId=$_SESSION['CgId'];
    $CfFcId=$_SESSION['CfFcId'];
    $login_id=$_SESSION['login_id'];
    $RevalMode=$_POST['RevalMode'];
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('Y-m-d h:i:sa');
    $ShowPagination=1;
    require_once("../shared/shared_files.php");
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

    if($_SESSION['CgId']=="")
    {
        $CgId=$sel_college;
    }

    if($SelSubSection!='')
    {
        $EndOfSeq=$SelSubSection;
    }
    $ChildEsId=GetChildEsId($EndOfSeq);

    $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $DataExamSub=farray_fetch($ResExamSub);
    extract($DataExamSub);


    $condition="  where a.WrkFlwId='5' and a.SnNo='$sel_session' and b.EfEmId='$EmId' and a.ExmId=b.ExmId and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' and a.ElgStat='1' ";
    $sql="select a.AfId, a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by b.EfRollNo ASC";
    // echo "<br>".$sql;
    
    $perPage = new PerPage("30");
    $paginationlink = "StudMarksEntryLogTbl.php?page=";
    $formid='#StudMarksEntryLog';
    $responseid='#StudentMarksList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }
    $Query =  $sql . " limit " . $start . "," . $perPage->perpage; 
    if(empty($rowcount)) {
        $Result  = mysqli_query($conn,$sql);
        $rowcount=mysqli_num_rows($Result);
    }
    
    ?><script>
        $("#rowcount").val('<? echo $rowcount; ?>');
    </script><?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
?>
<div class="panel-group" id="accordion">
	<div class="panel panel-default">
        <div class="panel-heading" style="background: #1d3460;height: 35px;color: #fff;padding: 6px 0;font-weight: bold;">
        	<div class="col-md-2 text-center">Sr No.</div>
        	<div class="col-md-2 text-center">Rg No.</div>
        	<div class="col-md-2 text-center">Roll No.</div>
        	<div class="col-md-4 text-left">Student Name</div>
        	<div class="col-md-2 text-center">View</div>
        </div>
    </div>
    <?
        $res=fexecute($Query);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);
            $EfId=get_val("select EfId from ExamForms where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
            
            $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' order by EfRollNo ASC limit 1","EfRollNo");

            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
			$ResQueryicrregnforms=fexecute($Queryicrregnforms);
			$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
			$StudentName=$DataQueryicrregnforms['FullName'];
			$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
			$PROV_PRN_IDENTIFIER='';

            ++$count;
    		?>
    		<div class="panel panel-default">
	            <div class="panel-heading" style="height: 35px;padding: 0px;">
	            	<div class="col-md-2 text-center"><?echo $start+$count;?></div>
	            	<div class="col-md-2 text-center"><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></div>
	            	<div class="col-md-2 text-center"><?echo $EfRollNo;?></div>
	            	<div class="col-md-4 text-left"><?echo $StudentName;?></div>
	            	<div class="panel-title text-center">
	            		<a data-toggle="collapse" data-parent="#accordion" href="#<?php echo $RgNo; ?>" class="Link-Color btn btn-success btn-sm <?php echo $EfRollNo; ?>" 
	            				onclick='ShowLog("<?php echo $RgNo; ?>","<?php echo $EfRollNo; ?>")'>
	            			Show
	            		</a>
	            	</div>
	            </div>
            	<!-- Displaying Log Records -->
	            <div id="<?php echo $RgNo; ?>" class="panel-collapse collapse AllRecord">
	                <div class="panel-body">
	                  <table class="table table-hover" align="center" id="Tbl-log">
	                	<thead>
		                	<tr>
		            			<td class="text-center">SrNo</td>
		            			<td class="text-center">RgNo</td>
		            			<td class="text-center">TotalMarks</td>
		            			<td class="text-center">Obtained Marks</td>
		            			<td class="text-left">Entry By</td>
		            			<td class="text-center">Entry Time</td>
		            		</tr>
	            		</thead>
	            		<tbody>
	                	<?php 
	                		$SqlMarksLog = "SELECT RgNo,MaxMarks,ObtMarks,EntryUser,EntryTime FROM CtStuMarksMasterLog WHERE RgNo='$RgNo' AND SnNo='$sel_session' AND ExmId='$ExmId' AND EmId='$EmId' AND EsId='$sel_subject' AND CgId='$sel_college' AND ChildEsId LIKE '%$ChildEsId%'";
	                		$ResMarksLog=fexecute($SqlMarksLog);
	                		$I=1;
					        while($GetMarksLog=farray_fetch($ResMarksLog))
					        {
					            extract($GetMarksLog);
					            if($ObtMarks=="-11.11")
								{
									$Marks="AB";
				                }
								elseif($ObtMarks=="-12")
				                {
				                    $Marks="NA";
				                }
								elseif($ObtMarks=="-13")
				                {
				                    $Marks="UF";
				                }
				                else
				                {
				                	$Marks=$ObtMarks;
				                }
					            ?>
				                <tr>
									<td class="text-center"><?php echo $I++; ?></td>
									<td class="text-center"><?php echo $RgNo; ?></td>
									<td class="text-center"><?php echo $MaxMarks; ?></td>
									<td class="text-center"><?php echo $Marks; ?></td>
									<td><?php echo $EntryBy = get_val("SELECT uname FROM CtLogin WHERE login_id='$EntryUser'","uname"); ?></td>
									<td class="text-center"><?php echo $EntryTime;?></td>
				                </tr>

					            <?php
					        }
	                	?>
	                	</tbody>
	                </table>
	                </div>
	            </div>
            	<!-- Displaying Log Records -->
        	</div>
    <?
        }
    ?>
</div>

<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?
if(!empty($perpageresult))
{
    ?> 
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?>