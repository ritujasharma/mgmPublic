<?
    $Status=CheckStatus($WrkFlwId,$UsrRoleAutoId,$EntryStat);
    $Status1=CheckStatus_1($WrkFlwId,$UsrRoleAutoId,$EntryStat,$RejectStat);
    $Status2=CheckStatus_2($WrkFlwId,$UsrRoleAutoId,$EntryStat,$RejectStat);
    $Display="";
    if($Status=="1" or $ApprovMode!='Approval')
    {
        $Display="display:none;";
        $SubmitButtonValue="Submit Profile";
    }
    else
    {
        $Display="display:block;";
        $SubmitButtonValue="Approve Profile";
        if($_SESSION['uniq_id']!='')
        {
            $SubmitButtonValue="Submit Profile";
        }
    }

    if($Status1=="1")
    {
        $Display1="display:block;";
        $SubmitMessage="** Approval / Submission Is Pending At Lower Level Entity.";
        if($_SESSION['uniq_id']!='')
        {
            $Display1="display:none;";
        }
    }
    elseif($Status1=="2")
    {
        $Display1="display:block;";
        $SubmitMessage="** You Have Verified This Profile Successfully.";
        if($_SESSION['uniq_id']!='')
        {
            $SubmitMessage="** You Have Submitted Your Profile Successfully.";
        }  
    }
    elseif($Status1=="3")
    {
        $Display1="display:none;";
		$SubmitMessageA="** You Have Verified This Profile Successfully.";
        if($_SESSION['uniq_id']!='')
        {
            $SubmitMessageA="** You Have Submitted Your Profile Successfully.";
        }
    }
    elseif($Status1=="4")
    {
        $Display1="display:block;";
        $SubmitMessage="** You Have Verified This Profile Successfully.";
        $SubmitMessageA="** You Have Verified This Profile Successfully.";
        if($_SESSION['uniq_id']!='')
        {
            if($RejectStat=='N' or $EntryStat>$FirstWrkFlwPid)
            {
                $SubmitMessage="** You Have Submitted Your Profile Successfully.";
                $SubmitMessageA="** You Have Submitted Your Profile Successfully.";
            }
            elseif($RejectStat!='N')
            {
                $SubmitMessage="";
				$SubmitMessageA="** You Have Submitted Your Profile Successfully.";
            }
            
        }
    }

    if($Status2=="1")
    {
        $Display2="display:block;";
        $RejectMessage="** You Have Rejected This Profile Successfully.";
		$RejectMessageA="** You Have Rejected This Profile Successfully.";
        if($_SESSION['uniq_id']!='')
        {
            $Display2="display:none;";
        }
    }
    elseif($Status2=="2")
    {
        $Display2="display:block;";
        $RejectMessage="** Higher Level Entity Have Rejected This Profile.";
        if($_SESSION['uniq_id']!='')
        {
            $RejectMessage="** Higher Level Entity Have Rejected This Profile.";
        }
    }
    elseif($Status2=="3")
    {
        $Display2="display:none;";
		$RejectMessageA="** You Have Rejected This Profile Successfully.";
    }

    $EntryRemarkDisabled="";
    if($LogInWrkFlwPid>$RejectStat)
	{
		$EntryRemark='';
	}
	$EntryRemarkDisabled="disabled";
	$EntryRemarkOnkeyup="";
	if($LogInWrkFlwPid==$EntryStat)
	{
		$EntryRemarkDisabled="";
		$EntryRemarkOnkeyup="return IsRemark(this.value);";
	}
?>