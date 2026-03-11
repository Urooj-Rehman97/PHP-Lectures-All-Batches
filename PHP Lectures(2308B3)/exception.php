<?php
    function myfunc($n){
        if($n<=0){
         throw new Exception("Denominator is Zero");
        }
        else{
        $div = 2/$n;
        echo "<br>".$div."<br>";
     }
    }
try{
    myfunc(4);
    // myfunc(0);

}
catch(Exception $e){
    echo $e->getFile();
}finally{
    echo "<br>Finally<br>";
}



?>