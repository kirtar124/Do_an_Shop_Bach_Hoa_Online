 <?php
echo "<script> 
         alert ('Bạn sẽ được đăng xuất.'); 
         setTimeout(function() {
            window.location.href = 'formdn.php?timeout=true';
        }, 1000);
     </script>";
session_start();
session_unset();
session_destroy();
header("Location: formdn.php");
exit();