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
    <div class="col-md-5">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">Sr No</th>
                    <th width="40%" >Subject</th>
                    <th width="20%" >Part</th>
                    <th width="20%" >Head</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?  
                $SqlHeadMaster="select CdCode, CdDesc from codes where CdType='EHIH' or CdType='part'";
                $ResHeadMaster=fexecute($SqlHeadMaster);
                while($DataHeadMaster=farray_fetch($ResHeadMaster))
                {
                    extract($DataHeadMaster);
                    $HeadCodeArr[]=$CdCode;
                    $HeadNameArr[]=$CdDesc;
                }

                $SqlSub="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EntryStat='1'";
                $ResSub=fexecute($SqlSub);
                while($DataSub=farray_fetch($ResSub))
                {
                    extract($DataSub);
                    $SubIdArray[]=$EsId;
                    $SubNameArray[]=$EsName;
                }

                foreach($SubIdArray as $PartIndex => $SingleSub)
                {
                    $PartSql="select EsThPr, EsId from ExamSub where EsParent='$SingleSub' and EntryStat='1'";
                    $ResPart=fexecute($PartSql);
                    while($DataPart=farray_fetch($ResPart))
                    {
                        extract($DataPart);
                        $PartSubIdArray[]=$SingleSub;
                        $PartSubNameArray[]=$SubNameArray[$PartIndex];
                        $PartEsThPrArray[]=$EsThPr;
                        $PartIdArray[]=$EsId;
                    }
                }

                foreach($PartIdArray as $HeadIndex => $SinglePart)
                {
                    $SqlHead="select EsThPr, EsId from ExamSub where EsParent='$SinglePart' and EntryStat='1'";
                    $ResHead=fexecute($SqlHead);
                    while($DataHead=farray_fetch($ResHead))
                    {
                        extract($DataHead);
                        $HeadSubIdArray[]=$PartSubIdArray[$HeadIndex];
                        $HeadSubNameArray[]=$PartSubNameArray[$HeadIndex];
                        $HeadPartEsThPrArr[]= $PartEsThPrArray[$HeadIndex];
                        $HeadEsThPrArray[]=$EsThPr;
                        $HeadIdArray[]=$EsId;
                    }
                }

                foreach($HeadSubIdArray as $Index => $SingleGroupEle)
                { 
                    
                    $PartTypeIndex=array_search($HeadPartEsThPrArr[$Index],$HeadCodeArr);
                    $PartName=$HeadNameArr[$PartTypeIndex];

                    $HeadIndex=array_search($HeadEsThPrArray[$Index],$HeadCodeArr);
                    $HeadName=$HeadNameArr[$HeadIndex];
                    ?><tr>
                        <td width="10%" style="text-align:center"><? echo ++$count; ?></td>
                        <td width="40%" ><? echo $HeadSubNameArray[$Index]; ?></td>
                        <td width="20%" ><? echo $PartName; ?></td>
                        <td width="20%" ><? echo $HeadName; ?></td>
                        <td width="10%" style="text-align:center"><input type="checkbox" name="HeadId[]" id="HeadId[]" value="<? echo $HeadIdArray[$Index]; ?>" onclick='ajax_combo3("GroupMasterSave.php","#GroupMaster","#Calcualtion","",".body_overlay","CalculateMarks")'></td>
                    </tr><?
                }
            ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-7">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">Sr No</th>
                    <th width="15%" >Group Name</th>
                    <th width="35%" >Group Details</th>
                    <th width="10%" style="text-align:center;">Passing Marks</th>
                    <th width="10%" style="text-align:center;">Total Marks</th>
                    <th width="10%" style="text-align:center;">Credit</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
            $SqlGroupMaster="select Id, GrpCode, GrpName, EsMinMarks, EsMaxMarks, EsCredit from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and GrpLvl='M' and EntryStat='1'";
            $ResGroupMaster=fexecute($SqlGroupMaster);
            while($DataGroupMaster=farray_fetch($ResGroupMaster))
            {
                extract($DataGroupMaster);
                $SqlGrpDet="select HeadId from CtGroupDetails where GroupId='$Id' and EntryStat='1'";
                $ResGrpDet=fexecute($SqlGrpDet);
                unset($GroupDetails);
                while($DataGrpDet=farray_fetch($ResGrpDet))
                {
                    extract($DataGrpDet);

                    $GetPartId=get_val("select EsParent from ExamSub where EsId='$HeadId' limit 1","EsParent");
                    $GetPartCode=get_val("select EsThPr from ExamSub where EsId='$GetPartId' limit 1","EsThPr");
                    $GetHeadCode=get_val("select EsThPr from ExamSub where EsId='$HeadId' limit 1","EsThPr");
                    $GetSubName=get_val("select EsName from ExamSub where EsCode IN (select EsPSubCode from ExamSub where EsId='$HeadId') and EsType='S' limit 1","EsName");
                    
                    $PartTypeIndex=array_search($GetPartCode,$HeadCodeArr);
                    $PartName=$HeadNameArr[$PartTypeIndex];

                    $HeadIndex=array_search($GetHeadCode,$HeadCodeArr);
                    $HeadName=$HeadNameArr[$HeadIndex];
                    
                    $GroupDetails[]=$GetSubName." ".$PartName." ".$HeadName;
                }
                ?>
                <tr>
                    <td width="10%" style="text-align:center"><? echo ++$count1;?></td>
                    <td width="15%" ><? echo $GrpName;?></td>
                    <td width="35%" ><? foreach($GroupDetails as $SingleElement){ echo $SingleElement."<br>"; }?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsMinMarks;?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsMaxMarks;?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsCredit;?></td>
                    <td width="10%" style="text-align:center"><a href="#" onclick='ajax_combo3("SubGroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","DeleteGroup","<? echo $Id; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a></td>
                </tr>
                <?
            }
            ?>
            </tbody>
        </table>
    </div>
</div>