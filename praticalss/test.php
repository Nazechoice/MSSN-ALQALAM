<?php
include("config/db.php");

if($conn){
    echo "CONNECTED SUCCESSFULLY ✅";
} else {
    echo "FAILED ❌";
}
?>