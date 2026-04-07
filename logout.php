<?php
	include "header.php";
	
	session_destroy();
	?>
	
	<script type="text/javascript">
		alert("Vous avez été déconnecté.");
		window.location.href = "index.php";
	</script>
?>