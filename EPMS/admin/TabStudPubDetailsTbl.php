<style type="text/css">
    #StudPubDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudPubDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudPubDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>

<table id="StudPubDetailsTbl" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Title of Paper / Book </th>
            <th>Name of Journal / Publisher</th>
            <th>Place of Publication </th>
            <th style="text-align:center;">Year of Publication</th>
            <th style="text-align:center;">Soft Copy of Publication</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $ArrStuPubDetailsFields=['StudPubId','StuPubTitle', 'StuPubJournal', 'StuPubPlace', 'StuPubYear', 'StuPubFile'];
        $SqlTabStuPubDetails="SELECT `" . implode($ArrStuPubDetailsFields, "`, `") . "` FROM `TabStuPubDetails` WHERE `StuUniqId`='$StuUniqId' AND `StuPubStat`='1' AND `EntryStat`='E' and StuId='$HidStuId'";
        $ResTabStuPub=fexecute($SqlTabStuPubDetails);
        $Count=0;
        while($RowTabStuPub=farray_fetch($ResTabStuPub))
        {
            extract($RowTabStuPub);
            $time=strtotime($StuPubYear);
            $month=date("F",$time);
            $year=date("Y",$time);
    ?>
        <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td><? echo $StuPubTitle; ?></td>
            <td><? echo $StuPubJournal; ?></td>
            <td><? echo $StuPubPlace; ?></td>
            <td style="text-align:center;"><? echo $year; ?></td>
            <td style="text-align:center;">
            	<a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewPub_<?echo $StudPubId; ?>" data-prod-id="<? echo $StuPubTitle; ?>" data-id="../uploads/<? echo $StuUniqId.'/'.$StuPubFile; ?>" title="View Document">
                            View
                </a>
            </td>
            <td style="text-align:center;">
                
                <b><? //echo "|"; ?></b>
                <a href="#" onclick='return ajax_combo3("TabStudPubDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelPub","<? echo $StudPubId; ?>");' style="color:red; text-decoration:none;">
                    Delete
                </a>
            </td>
        </tr> 

        <div id="ModalViewPub_<?echo $StudPubId; ?>" class="modal fade" role="dialog">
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