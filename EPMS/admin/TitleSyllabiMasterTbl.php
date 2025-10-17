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
</style>
<div class="col-md-12" id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="10%" style="text-align:center">Sr No</th>
                <th width="20%" >Title / Syllabus Name</th>
                <th width="10%" style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
        $SqlGroupMaster="select EsTitleId, EsTitleName from ExamSubTitle where EsEmId='$EmId' and EsId='$sel_subject' and EsTitleStat='1'";
        $ResGroupMaster=fexecute($SqlGroupMaster);
        while($DataGroupMaster=farray_fetch($ResGroupMaster))
        {
            extract($DataGroupMaster);
            ?>
            <tr>
                <td width="10%" style="text-align:center"><? echo ++$count1;?></td>
                <td width="80%" ><? echo $EsTitleName;?></td>
                <td width="10%" style="text-align:center">
                
                <a href="#" onclick='return ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#Calcualtion","",".body_overlay","EditTitle","<? echo $EsTitleId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                <b>|</b>
                <a href="#" onclick='ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","DeleteTitle","<? echo $EsTitleId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
            </tr>
            <?
        }
        ?>
        </tbody>
    </table>
</div>