<?php
	require_once("../shared/shared_files.php");
	extract($_POST);
	require_once("../shared/pagination.class.php");

		
	$SqlPreAdmCapConfig="SELECT `CapConfigRndName`,`CapConfigRndSrNo` FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$sel_session' and `CapConfigAdmModeType`='$AdmModeType' and `CapConfigAdmModeId` like '%|$AdmModeId|%' and `CapConfigStat` ='1'";
	$ResPreAdmCapConfig = fexecute($SqlPreAdmCapConfig);
	$CapConfig=farray_fetch($ResPreAdmCapConfig);
	extract($CapConfig);
	?>
	<input type="hidden" name ="CapConfigRndName" value="<? echo $CapConfigRndName;?>">
	<input type="hidden" name ="CapConfigRndSrNo" value="<? echo $CapConfigRndSrNo;?>">

<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px!important;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:11px !important;
		padding:2px !important;
		padding-left:05px !important;
	}
    </style>
<div class="container-fluid" id="abc">
<div class="row">
<table class="table table-bordered table-hover" >
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">UniqId</th>
            <th style="text-align:center">Mobile</th>
            <th style="text-align:left">Email</th>
            <th style="text-align:center">View</th>
        </tr>
    </thead>
    <tbody><?
		$perPage = new PerPage("10");
		$paginationlink = "PreAdmPrefListTbl.php?page=";
		$formid='#PrefList';
		$responseid='#ShowList';
		$loaderclass='.body_overlay';
		$page = 1;
		if(!empty($_REQUEST["page"]))
		{
			$page = $_REQUEST["page"];
		}
		$start = ($page-1)*$perPage->perpage;
		if($start < 0) { $start = 0; }

		$PagiCondi=" limit " . $start . "," . $perPage->perpage; 
		$SqlPreAdmStudRequest1="SELECT StudReqStuId,Pe.StuUniqId,concat(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) as FullName,StuMobNo ,StuEmailId FROM `PreAdmStudRequest` as Pr join  `TabStuPersonal` Pe join TabStuAddress as Ad on Pe.StuId=Ad.StuId and StudReqStuId=Pe.StuId where Pe.StuStat='1' and Ad.StuStat='1' and StudReqSnNo='$sel_session' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStat='1' and StudReqStuId in (SELECT StudPreStudId FROM `PreAdmStudPref` where StudPrefSnNo='$sel_session' and  StudPrefAdmModeId='$AdmModeId' and StudPrefStat='1' and StudPrefCapId='$StudPrefCapId')";
		$SqlPreAdmStudRequest=$SqlPreAdmStudRequest1.$PagiCondi;
		
		$ResPreAdmStudRequest = fexecute($SqlPreAdmStudRequest);
		$PrefReqCount = mysqli_num_rows($ResPreAdmStudRequest);
		$m_count=1;
		while($PrefReqData=farray_fetch($ResPreAdmStudRequest))
		{
			extract($PrefReqData);
		
			?>
			<tr>
				<td align="center"> <? echo $m_count++;?> </td>
				<td style="padding-left:15px;"><? echo $FullName;?></td>
				<td align="center"><? echo $StuUniqId;?></td>
				<td align="center"><? echo $StuMobNo;?></td>
				<td align="left"><? echo $StuEmailId;?></td>
				<td align="center">
					<a href="#" class="PrefModalView" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#PrefModalView<? echo $StudReqStuId; ?>" data-prod-id="ShowTblView<? echo $StudReqStuId; ?>" data-id="<? echo $StudReqStuId; ?>" title="View Details">
                	<i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i>
                	</a>
				</td>
				
			</tr>
			<div id="PrefModalView<? echo $StudReqStuId; ?>" class="modal fade" role="dialog">
            <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close btn" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><p id="TitleEdu<? echo $StudReqStuId; ?>" style="margin-bottom:0px;"> Preference Details </p></h4>
                    </div>
                    <div class="modal-body" id="ShowTblView<? echo $StudReqStuId; ?>"></div>
                </div>
            </div>
        	</div>  <?
		}	
		$Result=fexecute($SqlPreAdmStudRequest1);
		$rowcount=mysqli_num_rows($Result);
		$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
		?>
		<script>
			$("#rowcount").val('<? echo $rowcount; ?>');
		</script>
	</tbody>
</table>
<div id="pagination"><? echo $perpageresult; ?></div>
