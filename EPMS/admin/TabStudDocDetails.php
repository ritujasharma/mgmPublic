<?

    $SpclValue="TabStudDocDetails";
    require("TabStudPrevNext.php");
    require("TabStudSetForm.php");
    $ApprovMode=$_SESSION['ApprovMode'];
?>
<style>
    #StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<!-- Panel Start -->
<div class="panel-group submitresume" id="PanelDocDets" style="display:none;">
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb20">
            <h4 class="panel-title pull-left">
                <a>Document Upload</a>
            </h4>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudDocumentDetailsF" name="StudDocumentDetailsF" method="post" enctype="multipart/form-data"> -->
                <div class="panel-body">
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-12 table-responsive" id="DivDocTbl">
                            <? require("TabStudDocDetailsTbl.php"); ?>
                        </div>
                        <div class="col-md-12">
                            <strong style="color: red;">*
                            <?php 
                            if(PARAM_CONFIG_MODE == 'RS') 
                            {
                                ?>
                                Note: Caste Certificate, Caste Validity Certificate documents are necessary for those who are applying for category other than 'OPEN'.
                                <br>
                                Declaration to be signed by the candidate: I hereby declare that,<br> 
                                <ul>
                                    <li>The information given in my application form is true to the best of my knowledge and belief.</li>
                                    <li>I have not been debarred from appearing at any examination held by any government constituted or statutory examination authority of India.</li>
                                    <li>I hereby agree to conform to any rules, acts and laws enforced by the College. I will do nothing inside or outside the College which may result in disciplinary action against me under the rules, acts and laws.</li>
                                    <li>I fully understand that the Principal of the College will have full liberty to expel/rusticate me from the College for any infringement of the rules of conduct and discipline prescribed by College/University and undertaking given above.</li>
                                    <li>I do agree that I will not get involved directly or in-directly in "RAGGING" inside or outside the College which may result in disciplinary action against me under the rules, act & Law.</li>
                                    <li>This application form be considered as Student Registration Form for "Yuva Raksha" - Group insurance Scheme for students under University of Mumbai.</li>
                                </ul>
                                <?
                            }
                            elseif(PARAM_CONFIG_MODE == 'SSUHS') 
                            {
                                ?> 
                                Note: Please upload only PNG, JPEG, JPG or PDF file. <br>
                                After Final Submit Profile Pay Fees, Click On Transaction -> Pay Fee Online link
                                <?php
                            }
                            else 
                            {
                                ?> Note: Please upload only PNG, JPEG, JPG or PDF file. <?php
                            }
                            ?>
                            </strong>
                        </div>
                    </div>
                    <div class="row" style="padding-top:6px; padding-bottom:6px;">
                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnPrevious" id="BtnPrevious" onclick="return NavigateTab('<? echo $PreviousValue; ?>');" value="Previous" style="width:100%; margin-top:25px;" <? echo $PrevDisable; ?> />
                        </div>
                        
                        <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnDocDetails" name="BtnDocDetsSave" id="BtnDocDetsSave" onclick='return SaveDocument(0);' value="Save Document Details" style="width:100%; margin-top:25px;" />
                        </div>

                        <div class="col-md-2 col-sm-12">
                            <input type="button" class="ApprovDisable btn btn-primary btn-sm BtnDocDetails" name="BtnDocDetsSaveC" id="BtnDocDetsSaveC" onclick='return SaveDocument(1);' value="Save & Continue" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div>
                        
                        <!-- <div class="col-md-2 col-sm-12 col-md-offset-2">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnNext" id="BtnNext" onclick="return NavigateTab('<? echo $NextValue; ?>');" value="Next" style="width:100%; margin-top:25px;" <? echo $NextDisable; ?> />
                        </div> -->
                    </div>    
                </div>
            <!-- </form> -->
        </div>
    </div>
<?//if($Mode=="DirectEnroll"){	$AppDisplay='display:none;';}
if(PARAM_CONFIG_MODE=="SSUHS"){ $EntryRemarkDisabled='';}?>
    <div class="row">
        <div class="col-md-12" style="margin-top:25px;<? echo $AppDisplay; ?>">
            <label style="padding-left:0;" class="control-label" for="textinput">Remarks</label>
            <textarea class="form-control input-sm" row="5" style="resize: none;" id="EntryRemark" name="EntryRemark" onkeyup="<? echo $EntryRemarkOnkeyup; ?>" <? echo $EntryRemarkDisabled; ?>><? echo $EntryRemark; ?></textarea>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12" style="margin-top:25px;<? echo $DisplayBlock; ?>">
            <Input type="checkbox" name="AcceptChkBox" id="AcceptChkBox" value="1" onclick="EnableDisable();">
            <u>I hereby confirm that I have read all instructions carefully</u>. (<u>Please tick the checkbox if you want to proceed</u>)
        </div>

        <?
        $DisplayAlert="display:none;";
        if(($SubmitMessage!='' or $RejectMessage!='') and $Mode!="DirectEnroll")
        {
            $DisplayAlert="";
        }
        ?>
        <div id="DivAlert" class="col-md-12" style="margin-top:25px;<? echo $DisplayAlert; ?>">
            <div id="DivSubAlert" class="alert alert-info" style="margin-bottom:0px;">
                <span id="SpanAlert1" style="<?echo $Display1;?>"> <? echo $SubmitMessage; ?> </span>
                <span id="SpanAlert2" style="<?echo $Display2;?>"> <? echo $RejectMessage; ?> </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="text-center col-md-2" style="margin-top:25px;<?echo $DisplayBlock;?>">
            <input type="button" class="btn btn-success btn-sm" name="BtnSubmitProf" id="BtnSubmitProf" onclick='ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SubmitProfile");' value="<? echo $SubmitButtonValue; ?>" style="width:100%;margin-bottom:20px;" />
        </div>
        <?
        if($_SESSION['uniq_id']=='')
        {
            ?>
            <div class="text-center col-md-2" style="margin-top:25px;<?echo $Display;?>">
                <input type="button" class="btn btn-warning btn-sm" name="BtnRejectProf" id="BtnRejectProf" onclick='ajax_combo3("TabStudDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","RejectProfile");' value="Reject Profile" style="width:100%;margin-bottom:20px;" />
            </div>
            <?
        }
        
        ?>
        <div class="text-center col-md-2">
            <a href="<? echo $WrkFlwBackUrl; ?>"><input class="btn btn-danger btn-sm" type="button" name="BtnBack" value="Back" style="width:100%;margin-top:25px;margin-bottom:20px;" /></a>
        </div>
        <?php
        if (PARAM_CONFIG_MODE == "SSUHS")
        { 
            ?>
            <div class="text-center col-md-2 PrintApp" style="margin-top: 25px;">
            <a class="btn btn-success btn-sm" style="text-decoration:none;border-radius: 0;width:100%" href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormPdf" target="_blank">Print</a>
            </div> 
            <div class="text-center col-md-2 PrintApp" style="margin-top: 25px;">
            <a class="btn btn-success btn-sm" style="text-decoration:none;border-radius: 0;width:100%" href="PayAdmFeeOnline.php" id="PayFees">Pay Fees</a>
            <?php
        }
        
        //if(PARAM_CONFIG_MODE=='HBSU' AND $_SESSION['uniq_id']!='' AND $StuAdmMode=='2' AND $StuWrkFlwMode=='3')
        //if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3' AND ($StuAdmMode=='2' OR $StuAdmMode=='3'))
        if($_SESSION['uniq_id']!='' AND $StuWrkFlwMode=='3')
        {
            $StuProfFilledStat = get_val("select EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","EntryStat");
    
            //if($StuProfFilledStat=="12")
            {
                ?>
                    <div class="text-center col-md-2">
                        <a href="<? echo $ProceedUrl; ?>"  class="btn btn-warning btn-sm" type="button" name="BtnProceed" id="BtnProceed" value="Proceed" style="width:100%;margin-top:25px;margin-bottom:20px;" disabled />Proceed</a>
                    </div>
                <?
            }
            
        }
        
    ?>
    </div>


    <input type="hidden" name="StuDocId" id="StuDocId" />
    <input type="hidden" name="NextTabDocDets" id="NextTabDocDets" value="<? echo $NextValue; ?>" />

    <div id="ModalView" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:140% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                    <div id="LoadDoc"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function SaveDocument(SaveContinue)
        {
            $.ajax({
                url: "TabStudDocDetailsSave.php?spcl_value=SaveDocDetails&del_id="+SaveContinue,
                type: "POST",
                data:  new FormData($('#FormTabMenu')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('#DivResponse').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }

        //To Check Whether Image Is Selected On Click Of Browse Button...
        function CheckUploaded(objFileInput, LabelId)
        {
            // 12-9-2020
            const file = objFileInput.files[0];
            const  fileType = file['type'];
            const validImageTypes = ['image/jpg', 'image/jpeg', 'image/png', 'application/pdf'];
            if (!validImageTypes.includes(fileType))
            {
                alert('Please Upload Only JPG, JPEG, PNG File..!');
                $("#"+LabelId).css("color", "red");
            }
            else
            {
                if(objFileInput.files[0])
                {
                    $("#"+LabelId).css("color", "green");
                }
                else
                {
                    return false;
                }
            }
            
            
        }

        function EnableDisable()
        {
            if($("#AcceptChkBox").prop("checked") == true)
            {
                $("#BtnSubmitProf").prop("disabled",false);
            }
            else
            {
                $("#BtnSubmitProf").prop("disabled",true);
            }
        }

        $(document).on("click", ".ModalDocumentViewer", function () {
            var path = $(this).data('id');
            var GetFileType = path.substring(path.length-3)
            var DocumentName = $(this).data('prod-id');
            if (GetFileType == 'PDF' || GetFileType == 'pdf')
            {
                $("#Show").hide();
                $('#LoadDoc').show();
                var object = "<object data='"+path+"' type='application/pdf' width='100%' height='100%'></object>";
                jQuery('#LoadDoc').html(object);
            }
            else
            {
                $('#LoadDoc').hide();
                $("#Show").show();
                jQuery('embed#Show').attr('src', path);
            }

            $('p#Title').text(DocumentName);

        });

        function ClearRemark(DocId)
        {
            if(DocId!=0)
            {
                $("#RmkTxt"+DocId).val("");
            }
            $("#AcceptChkBox").prop("checked",false);
            $("#AcceptChkBox").prop("disabled",false);
            $("#BtnSubmitProf").prop("disabled",true);
            $("#BtnRejectProf").prop("disabled",true);
            var HtmlElement=document.FormTabMenu.elements["ArrStuFileDocIdUploaded[]"];
            var Length=HtmlElement.length;
            for (var i=0;i<Length;i++)
            {
                var Id=HtmlElement[i].value;
				if(Id!='BLANK')
				{
					var RmkTxt=document.getElementsByName("RmkTxt"+Id)[0].value;
				
					if(RmkTxt!='')
					{
						$("#AcceptChkBox").prop("checked",false);
						$("#AcceptChkBox").prop("disabled",true);
						$("#BtnSubmitProf").prop("disabled",true);
						$("#BtnRejectProf").prop("disabled",false);
					}
				}
                if(i==(Length-1))
                {
                    var RmkValue=$("#EntryRemark").val();
                    if(RmkValue!='')
                    {
                        $("#AcceptChkBox").prop("checked",false);
                        $("#AcceptChkBox").prop("disabled",true);
                        $("#BtnSubmitProf").prop("disabled",true);
                        $("#BtnRejectProf").prop("disabled",false);
                    }
                }
            }
        }

        function IsRemark(RmkValue)
        {
            $("#AcceptChkBox").prop("checked",false);
            $("#AcceptChkBox").prop("disabled",false);
            $("#BtnSubmitProf").prop("disabled",true);
            $("#BtnRejectProf").prop("disabled",true);
            if(RmkValue!='')
            {
                $("#AcceptChkBox").prop("checked",false);
                $("#AcceptChkBox").prop("disabled",true);
                $("#BtnSubmitProf").prop("disabled",true);
                $("#BtnRejectProf").prop("disabled",false);
            }
            ClearRemark(0);
        }
    </script>
</div>

<script>
    $("#BtnSubmitProf").prop("disabled", true);
    $("#BtnRejectProf").prop("disabled", true);
</script>
<?
    if($_SESSION['uniq_id']!='')
    {
?>
    <script>
        $("#EntryRemark").prop("disabled", true);
    </script>  
<?
    }
    elseif($_SESSION['uniq_id']=='')
    {
        // if($LogInWrkFlwPid>$RejectStat)
        // {
        // ?>
        <!-- //     <script>
        //         var HtmlElement=document.FormTabMenu.elements["ArrStuFileDocIdUploaded[]"];
        //         var Length=HtmlElement.length;
        //         for (var i=0;i<Length;i++)
        //         {
        //             var Id=HtmlElement[i].value;
        //             document.getElementsByName("RmkTxt"+Id)[0].value="";
        //         }
        //     </script> -->
            <?
        // }
        // elseif($LogInWrkFlwPid==$EntryStat)
        // {
            ?> <!-- <script> // ClearRemark(0); </script> --> <?
        // }

        $WrkOrdRole=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$LogInWrkFlwPid' limit 1","WrkFlwOrder");
        $CWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$EntryStat' limit 1","WrkFlwOrder");
        $RWrkOrdPid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwPId='$RejectStat' limit 1","WrkFlwOrder");

        if($WrkOrdRole>$RWrkOrdPid)
        {
        ?>
            <script>
                var HtmlElement=document.FormTabMenu.elements["ArrStuFileDocIdUploaded[]"];
                var Length=HtmlElement.length;
                for (var i=0;i<Length;i++)
                {
                    var Id=HtmlElement[i].value;
                    document.getElementsByName("RmkTxt"+Id)[0].value="";
                }
            </script>
        <?
        }
        elseif($WrkOrdRole==$CWrkOrdPid)
        {
            ?> <script> ClearRemark(0); </script> <?
        }
    }
    // mamta
    if ($RejectStat == 'D') { ?>
    <script>$("#AcceptChkBox").prop("disabled", true);</script>
    <?php } ?>
<!-- Panel End -->
