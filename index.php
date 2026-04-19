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
    $age =floor(($dateActuel - $age ) / (3600 * 24 * 365))  ;
    // echo $age ;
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

// echo "<pre>" ;
// print_r($etudiants) ;
// echo "</pre>" ;
echo "<style>/* 1. Main container to keep everything centered and clean */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f7f6;
    padding: 20px;
}

/* 2. Container for each student card */
.student-card {
    background: white;
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

/* 3. Table styling */
table {
    width: 100%;
    border-collapse: collapse; /* This removes the gaps between borders */
    margin-top: 10px;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #ddd;
    text-align: left;
}

thead th {
    background-color: #2c3e50; /* Dark blue header */
    color: white;
    text-transform: uppercase;
    font-size: 0.85rem;
}

/* 4. Zebra striping for readability */
tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* 5. Highlight for special rows */
.highlight-row {
    background-color: #e8f4fd !important;
    font-weight: bold;
}</style>";
echo "<h2>Système de Gestion Étudiant</h2>" ;
foreach ($etudiants as  $etudiant) {
    echo "<div class='student-card'>";
    echo "<table>
    <thead>
    <th>Nom</th>
    <th>Prenom</th>
    <th>date de naissance</th>
    <th>age</th>
    </thead>
    <tbody>
    <tr>
    <td>{$etudiant['nom']}</td>
    <td>{$etudiant['prenom']}</td>
    <td>{$etudiant['date_naissance']}</td>
    <td>{$etudiant['age']}</td>
    </tr>";
    foreach($etudiant["notes"] as $module){
    echo "<tr>
    <td colspan='2' rowspan='2'>{$module['nom']}</td>
    <td>coefficient</td>
    <td>{$module['coefficient']}</td>
    </tr>
    <tr>

    <td>note</td>
    <td>{$module['note']}</td>
    </tr>" ;
    }

    echo "
    <tr>
    <td colspan='3'>Moyenne</td>
    <td>{$etudiant['moyenne']}</td>
    </tr>
    <tr>
    <td colspan='3'>Mension</td>
    <td>{$etudiant['mention']}</td>
    </tr>
    <tbody>" ;

    
    
    echo "</table></div>";
}


