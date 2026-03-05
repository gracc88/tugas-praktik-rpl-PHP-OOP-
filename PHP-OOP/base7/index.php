<?php   

function best_of_month(){
    echo "juni";

}

// parameter untuk tarik data dari luar fungsi
function best_of_moment($something){
    echo $something, " adalah istimewa";
}

?>
<html>
    <head>
        <title>Best of DEBES</title>
    </head>
    <body>
        <h1><?php best_of_month();?></h1>
        <h1><?php best_of_moment("menang lomba");?></h1>
    </body>
</html>