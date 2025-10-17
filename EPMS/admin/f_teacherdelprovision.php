<?
	if($_SESSION['froleid']!='')
	{
		$ArrProfileStat=['H','F'];
	}
	elseif($_SESSION['hroleid']!='')
	{
		$ArrProfileStat=['H'];
	}
	elseif($_SESSION['CgId']!='')
	{
		$ArrProfileStat=['H','F','C'];
	}
	elseif($_SESSION['troleid']!='')
	{
		$ArrProfileStat=['H','F','C','T'];
	}
	$ProfileStat=get_val("select ProfileStat from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","ProfileStat");

	$ProfileVerified='False';
	if(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['troleid']!='')
	{
		$ProfileVerified='True';
	}
	elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['froleid']!='')
	{
		$ProfileVerified='True';
	}
	elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['hroleid']!='')
	{
		$ProfileVerified='True';
	}
	elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['CgId']!='')
	{
		$ProfileVerified='True';
	}
?>