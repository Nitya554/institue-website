<?php

session_start();

if(!isset($_SESSION['user']))
{
echo "
<script>
alert('Please Login First');
window.location.href='login.html';
</script>
";

exit();
}
?>