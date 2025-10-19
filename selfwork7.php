<?php



/* $password = readline("inserisci la password: "); */




  



function checklengt($string){

    if (strlen($string) >= 8) {
        return true;
    } else {
        
        
    }

    echo "la password deve contenere almeno otto carateri \n";
    return false;

};

/* $maxiUno = checklengt($password); */



function checkupper($string){

    for ($i=0; $i < strlen($string) ; $i++) { 

    if (ctype_upper($string[$i])) {
        return true;

    }

}
echo "manca una lettera maiuscola\n";
return false;

}


/* $maxiDue = checkupper($password); */



function checknumber($string){
    for ($i=0; $i < strlen($string) ; $i++) { 
        
        if (is_numeric($string[$i])) {
            return true;
            
        }
        
    }
    echo "la password deve contenere almeno un valore numerico \n";
    return false;
    
}
/* 
$maxiTre = checknumber($password); */








function checkCaracters($string){
    $specialChars = [',', '+', '?', '=', '#',];
    for ($i=0; $i < strlen($string) ; $i++) { 

    if (in_array($string[$i], $specialChars)) {
        return true;

    }

}
echo "la password deve contenere almeno un carattere speciale \n";

return false;

}

/* $maxiQuattro = checkCaracters($password); */
function finalResult ($string){

    $maxiUno = checklengt($string);
    $maxiDue = checkupper($string);
    $maxiTre = checknumber($string);
    $maxiQuattro = checkCaracters($string);


    if( $maxiUno && $maxiDue && $maxiTre && $maxiQuattro){
    echo "la password e valida \n";
}
    
 return $maxiUno && $maxiDue && $maxiTre && $maxiQuattro;
echo "la password non e valida \n";


    
};



/* var_dump (finalResult($password)); */


do {
    $password = readline("scrivi la tua password\n");
    
} while (! finalResult($password));






























?>