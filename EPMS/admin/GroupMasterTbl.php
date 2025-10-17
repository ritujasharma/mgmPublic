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
                    <th width="35%" >Part Name</th>
                    <th width="35%" >Head Name</th>
                    <th width="20%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlPart="select EsId, EsThPr from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$sel_subject' and EsType='E' and EntryStat='1' limit 2";
                $ResPart=fexecute($SqlPart);
                while($DataPart=farray_fetch($ResPart))
                {
                    extract($DataPart);
                    $PartIdArray[]=$EsId;
                    $PartTpArray[]=$EsThPr;
                }

                $SqlHeadMaster="select CdCode, CdDesc from codes where CdType='EHIH' or CdType='part'";
                $ResHeadMaster=fexecute($SqlHeadMaster);
                while($DataHeadMaster=farray_fetch($ResHeadMaster))
                {
                    extract($DataHeadMaster);
                    $HeadCodeArr[]=$CdCode;
                    $HeadNameArr[]=$CdDesc;
                }
                
                $SqlHeads="select EsId, EsThPr, EsParent from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='H' and EsParent IN (select EsId from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$sel_subject' and EsType='E') and EntryStat='1' order by EsParent, EsThPr";
                $ResHeads=fexecute($SqlHeads);
                while($DataHeads=farray_fetch($ResHeads))
                {
                    extract($DataHeads);
                    $PartIndex=array_search($EsParent,$PartIdArray);
                    $PartTypeCode=$PartTpArray[$PartIndex];
                    $PartTypeIndex=array_search($PartTypeCode,$HeadCodeArr);
                    $PartName=$HeadNameArr[$PartTypeIndex];

                    $HeadIndex=array_search($EsThPr,$HeadCodeArr);
                    $HeadName=$HeadNameArr[$HeadIndex];
                    ?>
                    <tr>
                        <td width="10%" style="text-align:center"><? echo ++$count;?></td>
                        <td width="35%" ><? echo $PartName;?></td>
                        <td width="35%" ><? echo $HeadName;?></td>
                        <td width="20%" style="text-align:center"><input type="checkbox" name="HeadId[]" id="HeadId[]" value="<? echo $EsId; ?>" onclick='ajax_combo3("GroupMasterSave.php","#GroupMaster","#Calcualtion","",".body_overlay","CalculateMarks")'></td>
                    </tr>
                    <?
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
                    <th width="20%" >Group Name</th>
                    <th width="30%" >Group Details</th>
                    <th width="10%" style="text-align:center;">Passing Marks</th>
                    <th width="10%" style="text-align:center;">Total Marks</th>
                    <th width="10%" style="text-align:center;">Credits</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <script>$("#BtnSave").show();</script><?php
            $SqlElgMaster="select ElgId from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and ElgStat=1 and WrkFlwId=5 limit 1";
            $ResElgMaster=fexecute($SqlElgMaster);
            $GetElgMaster=farray_fetch($ResElgMaster);
            extract($GetElgMaster);
            if($ElgId){
                ?>
                <!-- <script>$("#BtnSave").hide();</script> -->
                <?php
                 new_alert('fa fa-check', 'WARNING', 'Group Add / Edit / Delete Is Blocked After Hallticket Generation...!', 'Red', 'close','','','','EsMinMarks');
            }

            $SqlGroupMaster="select Id, GrpCode, GrpName, EsMinMarks, EsMaxMarks, EsCredit from CtGroupMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and StrId='$sel_branch' and EsId='$sel_subject' and EntryStat='1' and GrpLvl='S'";
            $ResGroupMaster=fexecute($SqlGroupMaster);
            while($DataGroupMaster=farray_fetch($ResGroupMaster))
            {
                extract($DataGroupMaster);
                $SqlGrpDet="select HeadId from CtGroupDetails where GroupId='$Id'";
                $ResGrpDet=fexecute($SqlGrpDet);
                unset($GroupDetails);

                while($DataGrpDet=farray_fetch($ResGrpDet))
                {
                    extract($DataGrpDet);

                    $EsParent1=get_val("select EsParent from ExamSub where EsId='$HeadId' limit 1","EsParent");
                    $PartIndex1=array_search($EsParent1,$PartIdArray);
                    $PartTypeCode1=$PartTpArray[$PartIndex1];
                    $PartTypeIndex1=array_search($PartTypeCode1,$HeadCodeArr);
                    $PartName1=$HeadNameArr[$PartTypeIndex1];

                    $EsThPr1=get_val("select EsThPr from ExamSub where EsId='$HeadId' limit 1","EsThPr");
                    $HeadIndex1=array_search($EsThPr1,$HeadCodeArr);
                    $HeadName1=$HeadNameArr[$HeadIndex1];
                    $GroupDetails[]=$PartName1." ".$HeadName1;
                }
                ?>
                <tr>
                    <td width="10%" style="text-align:center"><? echo ++$count1;?></td>
                    <td width="20%" ><? echo $GrpName;?></td>
                    <td width="30%" ><? foreach($GroupDetails as $SingleElement){ echo $SingleElement."<br>"; }?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsMinMarks;?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsMaxMarks;?></td>
                    <td width="10%" style="text-align:center;"><? echo $EsCredit;?></td>
                    <td width="10%" style="text-align:center">
                    <?php if(!$ElgId){ ?>
                    <a href="#" onclick='ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","UpdateGroup","<? echo $Id; ?>");'><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:18px;"></i></a> | <a href="#" onclick='ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","DeleteGroup","<? echo $Id; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    <?php } else{ echo "<font color='red'>Locked</font>"; } ?>
                    </td>
                </tr>
                <?
            }
            ?>
            </tbody>
        </table>
    </div>
</div>