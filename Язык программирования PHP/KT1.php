<?php
$exitCount = 0;
$randomyear = rand(1930,1950);

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

while(true){
    $line = trim(readline(">"));

    if(str_ends_with($line, "!")){
        if($line === "ПОКА!"){
            $exitCount++;
            if($exitCount >= 3){
                echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
                break;
            }
        }
        echo "НЕТ, НИ РАЗУ С ". $randomyear. " ГОДА!\n";
    }else{
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        $exitCount=0;
    }
}
?>