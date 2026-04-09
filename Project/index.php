<?php
	header('Location:../../');
	$home = base64_encode("Home");

	header('Location:Views/home.php?token='.$home);

?>
<!-- <center>
	<h1 style="color: red">Applicaiton Is Updating. Please Wait Some Time. <br>
		We Will Back Very Soon</h1>
</center> -->