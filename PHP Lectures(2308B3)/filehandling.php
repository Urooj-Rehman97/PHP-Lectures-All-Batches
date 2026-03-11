<?php

// echo readfile("read1.txt");

// $file = "oldfile.txt";

// if(file_exists($file)){
//     echo readfile("oldfile.txt");
// }
// else{
//     echo "File doesnot exist";
// }

// copy("read.txt","newfile.txt");
// unlink("newfile.txt");
// rename("read.txt","oldfile.txt");
// mkdir("newFolder");
// rmdir("newFolder");


// fread("oldfile.txt");

$file = fopen("oldfile.txt","w");
fwrite($file, "Hi ");
fwrite($file, "Sample file");
fclose($file);

echo readfile("oldfile.txt");
echo "<br> Your file size is: ";
echo filesize("oldfile.txt");
echo "<br> Your file type is: ";
echo filetype("oldfile.txt");
echo "<br> Your file path info is: <br>";
echo "<pre>";
print_r(pathinfo("oldfile.txt"));
echo "</pre>";
echo realpath("oldfile.txt");


?>