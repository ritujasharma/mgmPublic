<style>
table thead tr {
    background-color: #d8d6d4;
}

table thead th {
    font-size: 12px;
    padding: 3px !important;
    padding-left: 05px !important;
}

table tbody td {
    font-size: 12px;
    padding: 2px !important;
    padding-left: 05px !important;
}

.body_overlay {
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 999;
    position: fixed;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    display: none;
}

.body_overlay div {
    position: absolute;
    left: 50%;
    top: 50%;
    margin-top: -32px;
    margin-left: -32px;
}
</style>
<?php
if($_SESSION['CgId']!='')
{
	$ClgId = $_SESSION['CgId'];
	$ExpldCgId = array_filter(explode("|",$ClgId));
	$ImplodeClgId="'".implode("','",$ExpldCgId)."'";
	$ColgCondi = " and CgId IN ($ImplodeClgId) ";
}
elseif($sel_college!="")
{
	$ExpldCgId = array_filter(explode("|",$sel_college));
	$ImplodeClgId="'".implode("','",$ExpldCgId)."'";
	$ColgCondi = " and CgId IN ($ImplodeClgId) ";
}
if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
         $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
         $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
     $SqlClg="select  CgId, CgName, CgCode  from  ". TABLE_COLLEGE . " "  . $condition . $ColgCondi ." and EntryStat='1'";
    $Result=fexecute($SqlClg);
    while($GetClg=farray_fetch($Result))
    {
        extract($GetClg);
        $ArrCgId[]=$CgId;
        $ArrCgName[]=$CgName;
        $ArrCgCode[]=$CgCode;
    }
   //echo $ImplodeClgId="'".implode("','",$ArrCgId)."'"; 

$SqlCodes="select CdCode, CdDesc from codes where CdType='EHIH' order by CdSeq";
$ResCodes=fexecute($SqlCodes);
while($GetCodes=farray_fetch($ResCodes))
{
	extract($GetCodes);
	$ArrOfHeadCode[]=$CdCode;
	$ArrOfHeadName[]=$CdDesc;
}

$SqlSubHeadMaster="select EsThPr from ExamSub where EsEmId='$EmId' and EsType='H' and EntryStat='1'";
$ResSubHeadMaster=fexecute($SqlSubHeadMaster);
while($GetSubHeadMaster=farray_fetch($ResSubHeadMaster))
{
	extract($GetSubHeadMaster);
	$ArrOfSubMastHeadCode[]=$EsThPr;
}

foreach($ArrOfHeadCode as $MyIndex2 => $SingleMasterHeadCode)
{
	if(in_array($SingleMasterHeadCode,$ArrOfSubMastHeadCode))
	{
		$FinalDisplayHeadCode[]=$SingleMasterHeadCode;
		$FinalDisplayHeadName[]=$ArrOfHeadName[$MyIndex2];
	}
}

 $ColSpan=sizeof(array_unique($ArrOfSubMastHeadCode));

$SqlSubMaster="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
$ResSubMaster=fexecute($SqlSubMaster);
while($GetSubMaster=farray_fetch($ResSubMaster))
{
	extract($GetSubMaster);
	$ArrofEsId[]=$EsId;
	$ArrOfEsName[]=$EsName;
}
//print_r($ArrOfEsName);
foreach($ArrCgId as $key=> $Cgval)
{
	$sel_college = $Cgval;
	$CollegeName = $ArrCgName[$key];
	$CollegeCode = $ArrCgCode[$key];

	?>
	<p><b>College Name :<?echo $CollegeCode." - " . $CollegeName; ?></b></p>
	<table id="myTable" class="table table-hover" border="1">
	    <thead>
	        <tr>
	            <th style="text-align: left; vertical-align:middle;">Subjects</th>
	            <th style="text-align: left; vertical-align:middle;">No. of Students</th>
	            <th style="text-align: left; vertical-align:middle;">Present Students</th>
	            <th style="text-align: left; vertical-align:middle;">Absent Students</th>
	            <th style="text-align: center; vertical-align:middle;" colspan="<?echo $ColSpan;?>">Internal</th>
	            <th style="text-align: center; vertical-align:middle;" colspan="<?echo $ColSpan;?>">External</th>
	        </tr>
	        <tr>
	            <th style="text-align: left; vertical-align:middle;"></th>
	            <th style="text-align: left; vertical-align:middle;"></th>
	            <th style="text-align: left; vertical-align:middle;"></th>
	            <th style="text-align: left; vertical-align:middle;"></th>
	            <?php
					//Internal loop
					foreach($FinalDisplayHeadName as $SingleDisplayHeadName)
					{
						?>
	            		<th style="text-align: center; vertical-align:middle;">
	            			<?php echo $SingleDisplayHeadName; ?></th>
	            		<?php
					}
					
					//External loop
					foreach($FinalDisplayHeadName as $SingleDisplayHeadName)
					{
						?>
	            		<th style="text-align: center; vertical-align:middle;"><?php echo $SingleDisplayHeadName; ?></th>
	            		<?php
					}
				?>
	        </tr>
	    </thead>
	    <tbody>
	        <?php
				foreach($ArrOfEsName as $MyIndex1 => $SingleEsName)
				{
					//echo $ArrofEsId[$MyIndex1];
					$GetNoOfStudent=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and CgId='$sel_college' and  Extra1 LIKE '%|$ArrofEsId[$MyIndex1]|%' and ElgStat='1' limit 1","studcnt");

					$GetAbsentStudent=get_val("select count(distinct (RgNo)) as absent from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId like '%|$ArrofEsId[$MyIndex1]|%' and ObtMarks like '%-11%' limit 1","absent");
					
					$GetPresentStud=$GetNoOfStudent-$GetAbsentStudent;
					?>
			        <tr>
			            <td style="text-align: left; vertical-align:middle;"><?php echo $SingleEsName; ?></td>
			            <td style="text-align: center; vertical-align:middle;"><?php echo $GetNoOfStudent;?></td>
			            <td style="text-align: center; vertical-align:middle;"><?php echo $GetPresentStud;?></td>
			            <td style="text-align: center; vertical-align:middle;"><?php echo $GetAbsentStudent;?></td>
			            <?php
							//Internal loop
							foreach($FinalDisplayHeadName as $MyIndex4 => $SingleDisplayHeadName)
							{
								
								$HeadEsId=get_val("select EsId from ExamSub where EsPSubId='$ArrofEsId[$MyIndex1]' and EsType='H' and EsThPr='$FinalDisplayHeadCode[$MyIndex4]' and EsParent IN (select EsId from ExamSub where EsType='E' and EsThPr='IN' and EsParent='$ArrofEsId[$MyIndex1]' and EsPSubId='$ArrofEsId[$MyIndex1]' and EntryStat='1') and EntryStat='1' limit 1","EsId");
								if($HeadEsId=='')
								{
									$Count="NA";
								}
								else
								{
									$ChildEsId=GetChildEsId($HeadEsId);
									$Count=get_val("select count(distinct(RgNo)) as TotMarksEntry from CtStuMarksMaster where ExmId='$ExmId' and CgId='$sel_college' and EmId='$EmId' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId='$ChildEsId' and EntryFlag='E' and  ObtMarks>=0 ","TotMarksEntry");
								}
								
								?><td style="text-align: center; vertical-align:middle;"><?php echo $Count; ?></td>
			    				<?
							}

							//External loop
							foreach($FinalDisplayHeadName as $MyIndex4 => $SingleDisplayHeadName)
							{
								$HeadEsId=get_val("select EsId from ExamSub where EsPSubId='$ArrofEsId[$MyIndex1]' and EsType='H' and EsThPr='$FinalDisplayHeadCode[$MyIndex4]' and EsParent IN (select EsId from ExamSub where EsType='E' and EsThPr='EX' and EsParent='$ArrofEsId[$MyIndex1]' and EsPSubId='$ArrofEsId[$MyIndex1]' and EntryStat='1') and EntryStat='1' limit 1","EsId");
								if($HeadEsId=='')
								{
									$Count="NA";
								}
								else
								{
									$ChildEsId=GetChildEsId($HeadEsId);
									$Count=get_val("select count(distinct(RgNo)) as TotMarksEntry from CtStuMarksMaster where ExmId='$ExmId' and CgId='$sel_college' and EmId='$EmId' and EsId='$ArrofEsId[$MyIndex1]' and ChildEsId='$ChildEsId' and EntryFlag='E' and  ObtMarks>=0 ","TotMarksEntry");
								}
								
								?>
			    				<td style="text-align: center; vertical-align:middle;"><?php  echo $Count; ?></td>
			    				<?
							}
						?>
			        </tr>
	        		<?php
				}
			?>
	    </tbody>
	</table>
	<?php 
} 
?>