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
<div class="container-fluid">
<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Course Name</th>
            <th style="text-align:left;">College Name</th>
            <th style="text-align:center;">Merit No</th>
            <th style="text-align:center;">Allotted Status</th>
            <th style="text-align:left;">Approval Status</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlFetchPref="select MeritPrefId,CfCOId, CfBrId, CgId,MeritNo,PrefApprStat from CtMeritPrefMaster where StuUniqId='$StuUniqId' and PrefStat='1'";
        $ResFetchPref=fexecute($SqlFetchPref);
        while($GetFetchPref=farray_fetch($ResFetchPref))
        {
            extract($GetFetchPref);
            $CourseNames=get_val("select CoName from Courses where CfCoId='$CfCOId' limit 1","CoName");
            $BranchNames=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
            $CollegNames=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
            $PrefApprStatdis=get_val("select CdDesc from codes where CdCode='$PrefApprStat' and CdType='MeritAppr' limit 1","CdDesc");
            ?>
            <tr>
            <td style="text-align:center;"><? echo ++$SrCounter; ?></td>
            <td style="text-align:left;"><? echo $CourseNames." ".$BranchNames; ?></td>
            <td style="text-align:left;"><? echo $CollegNames; ?></td>
            <td style="text-align:center;"><? echo $MeritNo; ?></td>
            <td style="text-align:center;"><?if($PrefApprStat!='N'){?><span class="glyphicon glyphicon-ok"></span><?}elseif($PrefApprStat=='N'){?><span class="glyphicon glyphicon-remove" style="color: red;"></span><?}?></td>
            <td style="text-align:left;"><? echo $PrefApprStatdis; ?></td>
            <td style="text-align:center;">
            	<? if ($MeritNo=='0') { ?><a href="#" onclick='ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#SaveMsg","",".body_overlay","DeleteRecord",<? echo $MeritPrefId; ?>);'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i>
            	</a><? } ?>
            </td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>
</div>
