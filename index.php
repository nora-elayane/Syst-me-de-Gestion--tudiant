<?php 

$etudiants = [
    ["nom" => "Elayane" , "prenom" => "Nora" , "date_naissance" => "14-05-2004" , "notes" => [["nom" => "Algorithm" , "coefficient" => 2 , "note" => 19],["nom" => "JavaScript" , "coefficient" => 2 , "note" => 18],["nom" => "PHP" , "coefficient" => 1 , "note" => 20],["nom" => "Base de donné" , "coefficient" => 1 , "note" => 17],["nom" => "Séqurité informatique" , "coefficient" => 1 , "note" => 20]]],
    ["nom" => "Elayane" , "prenom" => "Ziad" , "date_naissance" => "14-05-2017" , "notes" => [["nom" => "Algorithm" , "coefficient" => 2 , "note" => 16],["nom" => "JavaScript" , "coefficient" => 2 , "note" => 11],["nom" => "PHP" , "coefficient" => 1 , "note" => 11],["nom" => "Base de donné" , "coefficient" => 1 , "note" => 13],["nom" => "Séqurité informatique" , "coefficient" => 1 , "note" => 16]]],
    ["nom" => "Elayane" , "prenom" => "Adam" , "date_naissance" => "14-05-2011" , "notes" => [["nom" => "Algorithm" , "coefficient" => 2 , "note" => 14],["nom" => "JavaScript" , "coefficient" => 2 , "note" => 16],["nom" => "PHP" , "coefficient" => 1 , "note" => 12],["nom" => "Base de donné" , "coefficient" => 1 , "note" => 12],["nom" => "Séqurité informatique" , "coefficient" => 1 , "note" => 15]]],
    ["nom" => "Elayane" , "prenom" => "Hamza" , "date_naissance" => "14-05-1998" , "notes" => [["nom" => "Algorithm" , "coefficient" => 2 , "note" => 15],["nom" => "JavaScript" , "coefficient" => 2 , "note" => 19],["nom" => "PHP" , "coefficient" => 1 , "note" => 13],["nom" => "Base de donné" , "coefficient" => 1 , "note" => 11],["nom" => "Séqurité informatique" , "coefficient" => 1 , "note" => 18]]],
] ;
foreach ($etudiants as  &$value) {
    $age = strtotime($value["date_naissance"])  ;
    $dateActuel = strtotime(date("d-m-Y")) ;
    $age =floor(($dateActuel - $age ) / (3600 * 24 * 365)) . "<br>" ;
    echo $age ;
    $value["age"] = $age ; 
    $somme = 0; 
    $coef = 0 ; 
    $moyenne = 0 ; 
    $mention = "" ; 
    foreach($value["notes"] as $v ){
            $somme +=  ($v["note"] * $v["coefficient"]);
            $coef +=  $v["coefficient"];
    }
    $moyenne = round(($somme/ $coef),2) ;
    $value["moyenne"] = $moyenne ; 
    if ($moyenne >= 16) {
        $mention = "Très Bien";
    } elseif ($moyenne >= 14) {
        $mention = "Bien";
    } elseif ($moyenne >= 12) {
        $mention = "Passable";
    } elseif ($moyenne >= 10) {
        $mention = "Passable";
    } else {
        $mention = "Ajourné";
    }
    $value["mention"] = $mention ;
}

echo "<pre>" ;
print_r($etudiants) ;
echo "</pre>" ;


