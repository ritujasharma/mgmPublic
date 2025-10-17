<style type="text/css">
    #StudExpDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudExpDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudExpDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>

<table id="StudExpDetailsTbl" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Teaching Type</th>
            <th>Designation</th>
            <th >Organization / College Name</th>
            <th >From Date</th>
            <th >End Date</th>
            <th >Year and Month</th>
            <th >Subjects Taken</th>
            <th >Soft Copy of Publication</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $ArrStuExperienceFields=['StuExpId','StuExpType', 'StuExpOrgName', 'StuExpDesignation', 'StuExpFromDate', 'StuExpToDate','StuExpTot','StuExpSubject','StuExpFile'];
        $SqlTabStuExpDetails="SELECT `" . implode($ArrStuExperienceFields, "`, `") . "` FROM `TabStuExpDetails` WHERE `StuUniqId`='$StuUniqId' AND `StuExpStat`='1' AND `EntryStat`='1' and StudId='$HidStuId'";
        $ResTabStuExp=fexecute($SqlTabStuExpDetails);
        $Count=0;
        while($RowTabStuExp=farray_fetch($ResTabStuExp))
        {
            extract($RowTabStuExp);
            $time=strtotime($StuPubYear);
            $month=date("F",$time);
            $year=date("Y",$time);
            $StuExpType=get_val("select CdDesc from codes where CdType='EXP_TYPE' and CdId='$StuExpType' limit 1","CdDesc");
    ?>
        <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td><? echo $StuExpType; ?></td>
            <td><? echo $StuExpDesignation; ?></td>
            <td><? echo $StuExpOrgName; ?></td>
            <td><? if ($StuExpFromDate!='0000-00-00') {echo date("d/m/Y", strtotime($StuExpFromDate));} ?>    
            </td>
            <td><?if ($StuExpToDate!='0000-00-00'){ echo date("d/m/Y", strtotime($StuExpToDate)); }?></td>
            <td><? echo $StuExpTot; ?></td>
            <td><? echo $StuExpSubject; ?></td>
            <td style="text-align:center;">
            	<a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewPub_<?echo $StuExpId; ?>" data-prod-id="<? //echo $StuPubTitle; ?>" data-id="../uploads/<? echo $StuUniqId.'/'.$StuExpFile; ?>" title="View Document">
                            View
                </a>
            </td>
            <td style="text-align:center;">
                
                <b><? //echo "|"; ?></b>
                <a href="#" onclick='return ajax_combo3("TabStudExpDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelExp","<? echo $StuExpId; ?>");' style="color:red; text-decoration:none;">
                    Delete
                </a>
            </td>
        </tr> 

        <div id="ModalViewPub_<?echo $StuExpId; ?>" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                </div>
            </div>
        </div>
    </div>   
    <?
        }
    ?>
    </tbody>
</table>