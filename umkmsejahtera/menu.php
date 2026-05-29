<?php
if(isset($_GET['menu'])){
    $menu=$_GET['menu'];
}
else{
    $menu="";
}
if($menu=="produk"){
    include"produk/produk.php";
}
else if($menu=="staf"){
    include"staf/staf.php";
}
else if($menu=="edit_produk"){
    include"produk/edit_produk.php";
}
else{
    include"home.php";
}
?>