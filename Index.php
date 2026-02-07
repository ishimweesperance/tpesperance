<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

$conn = new mysqli("localhost","root","","travail esperance");

if($conn->connect_error){
    die("Connexion échouée");
}

# AJOUTER PRODUIT
if(isset($_POST['ajouter'])){

    $nom = $_POST['nom'];
    $qte = $_POST['qte'];
    $pu = $_POST['pu'];
    $pt = $qte * $pu;

    $conn->query("INSERT INTO `achat produit` (Nom,Qte,PU,PT)
                  VALUES('$nom','$qte','$pu','$pt')");
}

# SUPPRIMER
if(isset($_GET['delete'])){
$id = $_GET['delete'];
$conn->query("DELETE FROM `achat produit` WHERE id=$id");
}

# MODIFIER
if(isset($_POST['update'])){

$id = $_POST['id'];
$nom = $_POST['nom'];
$qte = $_POST['qte'];
$pu = $_POST['pu'];
$pt = $qte * $pu;

$conn->query("UPDATE `achat produit`
SET Nom='$nom', Qte='$qte', PU='$pu', PT='$pt'
WHERE id=$id");
}

# RECUPERATION POUR EDIT
$edit=false;

if(isset($_GET['edit'])){

$id = $_GET['edit'];

$result = $conn->query("SELECT * FROM `achat produit` WHERE id=$id");

$row = $result->fetch_assoc();

$nom = $row['Nom'];
$qte = $row['Qte'];
$pu = $row['PU'];

$edit=true;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Gestion Achat Produit</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
padding:40px;
}

form{
background:white;
padding:20px;
width:300px;
margin-bottom:30px;
}

input{
width:100%;
padding:8px;
margin:5px 0;
}

button{
padding:10px;
background:green;
color:white;
border:none;
cursor:pointer;
}

table{
background:white;
border-collapse: collapse;
width:600px;
}

table,th,td{
border:1px solid gray;
padding:10px;
text-align:center;
}

a{
text-decoration:none;
color:red;
}

</style>

</head>

<body>

<h2>Gestion Achat Produit</h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $id ?? ''; ?>">

<input type="text" name="nom" placeholder="Nom Produit"
value="<?php echo $nom ?? ''; ?>" required>

<input type="number" name="qte" placeholder="Quantité"
value="<?php echo $qte ?? ''; ?>" required>

<input type="number" name="pu" placeholder="Prix Unitaire"
value="<?php echo $pu ?? ''; ?>" required>

<?php if($edit): ?>

<button name="update">Modifier</button>

<?php else: ?>

<button name="ajouter">Ajouter</button>

<?php endif; ?>

</form>


<h3>Liste des Produits</h3>

<table>

<tr>
<th>ID</th>
<th>Nom</th>
<th>Quantité</th>
<th>PU</th>
<th>PT</th>
<th>Action</th>
</tr>

<?php

$result = $conn->query("SELECT * FROM `achat produit`");

while($row = $result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['Nom']; ?></td>

<td><?php echo $row['Qte']; ?></td>

<td><?php echo $row['PU']; ?></td>

<td><?php echo $row['PT']; ?></td>

<td>

<a href="?edit=<?php echo $row['id']; ?>">Modifier</a> |

<a href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Supprimer ?')">Supprimer</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>

</body>
</html>