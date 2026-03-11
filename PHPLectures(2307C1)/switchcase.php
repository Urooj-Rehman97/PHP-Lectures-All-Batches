<?php
$age =27;
echo "<h1> Switch Case</h1>";

switch($age){
    case($age<18):
        echo "No, You are not eligible";
        break;
    case($age>=18 && $age<=30):
        echo "Yes, You are Eligible";
        break;
    default:
     echo "sorry You are too old";
    }

    // switch($age){
    //     case 18:
    //         echo "No, You are not eligible";
    //         break;
    //     case 20:
    //         echo "Yes, You are Eligible";
    //         break;
    //     default:
    //      echo "sorry You are too old";
    //     }
?>