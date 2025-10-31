<?php 

$win = false;

$Nsorteado = rand(1, 10);

$chance = 10;

while ($win == false ) {

    $chute = (int) readline("\nQual numero eu estou pensando? $chance\n");

    if($chute == $Nsorteado){

        print("Acertou\n");

        $win = true;

    } else {

        $chance--;

        if($chute > $Nsorteado){

            print("too much...\n");

        } else {

            print("too low...\n");


        }
    }

}