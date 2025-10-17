<style type="text/css">
    #StudEduDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudEduDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudEduDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<?php 
    if(PARAM_CONFIG_MODE=="KKH"){ $HideDiv = "style='display:none;'"; }
?>
<table id="StudEduDetailsTbl" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Board / University</th><?
            if(SHOW_COLLEGE_NAME=='1')
            {
                ?><th>College / School</th><?
            }?>
            <th>Course</th>
            <th style="text-align:center;">Pass Year</th>
            <th style="text-align:center;">Obt Marks</th>
            <th style="text-align:center;">Tot Marks</th>
            <th style="text-align:center;">Percent</th>
            <th class="text-center" <?php echo $HideDiv; ?>>Document</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $PERSONAL_EntrySTAT=get_val("SELECT  EntryStat from TabStuPersonal where StuUniqId='$StuUniqId'  and StuId='$HidStuId' limit 1","EntryStat");
        $ArrLockForStudLogin=$_SESSION['ArrLockForStudLogin'];
        $LogInWrkFlwPid=$_SESSION['LogInWrkFlwPid'];
        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualMarksJsonData'];
        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E' and StuId='$HidStuId'";
        $ResTabStuQualification=fexecute($SqlTabStuQualification);
        $Count=0;
        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
        {
            extract($RowTabStuQualification);
            $StuQualLvlName=get_val("select LevelName from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelName");
            
            if(is_numeric($StuQualName))
            {
                if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
                {
                    $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
                    ?><input type="hidden" name="QualifiedCoId[]"  value="<? echo $StuQualName;?>"><?
                }
                else{
                    $StuQualCoName=get_val("select CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
                }
            }
            else
            {
                $StuQualCoName=$StuQualName;
            }
            if(is_numeric($StuQualUni))
            {
                $StuQualUniName=get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
            }
            else
            {
                $StuQualUniName=$StuQualUni;
            }
            if(is_numeric($StuQualClg))
            {
                $StuQualClg=get_val("select CgName from Colleges where CgId='$StuQualClg' limit 1","CgName");
            }
            else
            {
                $StuQualClg=$StuQualClg;
            }
            $EncodedStuQualMarksJsonData=base64_encode($StuQualMarksJsonData)
            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$Count; ?></td>
                
                <td><? echo $StuQualUniName; ?></td><?
                if(SHOW_COLLEGE_NAME=='1')
                {
                    ?><td><? echo $StuQualClg; ?></td><?
                }?>
                <td><? echo $StuQualCoName; ?></td>
                <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
                <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
                
                <td class="text-center" <?php echo $HideDiv; ?> ><?
                $DocFile="../uploads/".$StuUniqId."/".$StuQualDoc;
                
                if($StuQualDoc!='' and file_exists($DocFile))
                {?>
                  <a href="#" class="ModalDocumentViewerEdu" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewEdu<? echo $StuQualId; ?>" data-prod-id="<? echo $StuQualDoc; ?>" data-id="<? echo "../uploads/".$StuUniqId."/".$StuQualDoc; ?>" title="View Document">
                    View
                    </a><?
                }?></td>
                <td style="text-align:center;"> 
                    <?   $ParaForDataId='NOTINUSED|'.$EncodedStuQualMarksJsonData.'|ViewMode|'.$StuQualName.'|'.$StuQualId;?>
                    <a href="#" class="ModalDocumentViewerQuali" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewAllQualiDetails<? echo $StuQualId; ?>" data-prod-id="ShowTblView<? echo $StuQualId; ?>" data-id="<? echo $ParaForDataId; ?>" title="View Details">
                    <i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i>
                    </a> <?
                
                    if( ($LogInWrkFlwPid >=$PERSONAL_EntrySTAT or $PERSONAL_EntrySTAT=='N' ) and $_SESSION['ApprovMode']!='Approval')
                    { ?>
                        |
                        <a href="#" class="BtnEduDetails ApprovDisable" onclick='return ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","ViedwQual","<? echo $StuQualId; ?>");'> <i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;padding-right:2px;"></i></a>
                        | 

                        <a href="#" class="BtnEduDetails ApprovDisable" onclick='return ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","DelQual","<? echo $StuQualId; ?>");' >
                            <i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i>
                        </a><?
                    }?>
                </td>
                
            </tr> 
            <div id="ModalViewEdu<? echo $StuQualId; ?>" class="modal fade" role="dialog">
                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:140% !important; padding-top:0px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"><p id="TitleEdu" style="margin-bottom:0px;"></p></h4>
                        </div>
                        <div class="modal-body">
                            <embed scr="" id='ShowEdu' frameborder="0" width="100%" height="100%"/>
                        </div>
                    </div>
                </div>
            </div>   
            <div id="ModalViewAllQualiDetails<? echo $StuQualId; ?>" class="modal fade" role="dialog">
                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:1400% !important; padding-top:0px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close " data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"><p id="TitleEdu<? echo $StuQualId; ?>" style="margin-bottom:0px;"> Qualification Details </p></h4>
                        </div>
                        <div class="modal-body" id="ShowTblView<? echo $StuQualId; ?>"></div>
                    </div>
                </div>
            </div>  
            <div id="ModalYearWiseDoc<? echo $StuQualId; ?>" class="modal fade" role="dialog">
                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title"><p id="TitleEdu1" style="margin-bottom:0px;"></p></h4>
                        </div>
                        <div class="modal-body">
                            <embed scr="" id='ShowEdu1' frameborder="0" width="100%" height="100%"/>
                        </div>
                    </div>
                </div>
            </div>    
        <?
        }
        ?>
    </tbody>
</table>