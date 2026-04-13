<?php
session_start();
if(!isset($_SESSION["name"])){
    header("location: login.php");
    exit;
}
$host = "localhost";
$user = "root";
$passw = "";
$db = "produit";

// Connexion
$conn = mysqli_connect($host, $user, $passw, $db);
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
$edit = false;
$cat=$nome = $refe = $pe = $te = $qe = "";
$rr = null;

// Recherche
if (isset($_POST["rechercher"])) {
    $search = mysqli_real_escape_string($conn, $_POST['se']);
    $rr = mysqli_query($conn, "SELECT * FROM produit WHERE id = '$search' OR nomp = '$search'");
}

// Suppression
if (isset($_POST["delete"])) {
    $idde = (int)$_POST['idde'];
    mysqli_query($conn, "DELETE FROM produit WHERE id = $idde");
}

// Préparer update
if (isset($_POST["update"])) {
    $idup = (int)$_POST['idup'];
    $res = mysqli_query($conn, "SELECT * FROM produit WHERE id = $idup");
    if ($rowr = mysqli_fetch_assoc($res)) {
        $edit = true;
        $nome = $rowr['nomp'];
        $refe = $rowr['refp'];
        $pe = $rowr['prixp'];
        $te = (int)$rowr['tvap'];
        $qe = $rowr['qp'];
        $cat = (int)$rowr['idc'];
    }
}
$sh=false;
// Insertion
if (isset($_POST["donner"])) {
    $nom = $_POST["nom"];
    $ref = $_POST["ref"];
    $p = $_POST["Prix"];
    $t = $_POST["TVA"];
    $q = $_POST["q"];
    $cat = (int) $_POST["name_catégorie"];
    $ht = $p * $q;
    $htc = $ht * (1 + ($t / 100));
    $check = mysqli_query($conn, "SELECT * FROM produit WHERE refp = '$ref'");
    if (mysqli_num_rows($check) == 0) {
        $ins = "INSERT INTO produit (nomp, refp, prixp, tvap, qp, htp, htcp, idc) VALUES ('$nom', '$ref', $p, $t, $q, $ht, $htc, $cat)";
        if (mysqli_query($conn, $ins)) {
            $sh=true;
        } else {
            echo "<p style='color:red; text-align:center;'>Erreur : " . mysqli_error($conn) . "</p>";
        }
    }
}

// Update
if (isset($_POST["upfi"])) {
    $idToUpdate = (int)$_POST['idToUpdate'];
    $nom = mysqli_real_escape_string($conn, trim($_POST["nom"]));
    $ref = mysqli_real_escape_string($conn, trim($_POST["ref"]));
    $p = floatval($_POST["Prix"]);
    $t = intval($_POST["TVA"]);
    $q = intval($_POST["q"]);
    $cat = intval($_POST["name_catégorie"]);

    if (empty($nom) || empty($ref) || $p <= 0 || $q <= 0) {
        die("<p style='color:red; text-align:center;'>Champs invalides.</p>");
    }
    if($cat===-1){
        die("<p>Il n'existe aucune catégorie pour ce produit.</p>");
    }
    $ht = $p * $q;
    $htc = $ht * (1 + ($t / 100));

    $upd = "UPDATE produit SET nomp='$nom', refp='$ref', prixp=$p, tvap=$t, qp=$q, htp=$ht, htcp=$htc, idc=$cat WHERE id=$idToUpdate";
    if (mysqli_query($conn, $upd)) {
        $edit = false;
        $cat=$nome = $refe = $pe = $te = $qe = "";
    } else {
        echo "<p style='color:red; text-align:center;'>Erreur : " . mysqli_error($conn) . "</p>";
    }
}

// Récupération des catégories
$recherchecat = "SELECT * FROM catégorie";
$rechcat = mysqli_query($conn, $recherchecat);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Formulaire Produit</title>
    <link rel="stylesheet" href="formulaire.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="layout" id="ajbox">
    <div class="messaj">
        <i class="bi bi-check-circle-fill icon-check"></i>
        <h2>Produit ajouté avec succès !</h2>
        <p>Le produit a été enregistré.</p>
        <button onclick="document.getElementById('ajbox').style.display='none'">Fermer</button>
    </div>
</div>
<div class="layout" id="alertBox">
    <div class="mess">
        <h3>Erreur de validation</h3>
        <p id="conter"></p>
        <button onclick="document.getElementById('alertBox').style.display='none'">Fermer</button>
    </div>
</div>
<header class="d-flex flex-column flex-md-row justify-content-between align-items-center px-3 px-md-5">
    <h1>Gestion des Produits</h1>
    <nav>
        <a href="formulaire.php">Produits</a>
        <a href="catégorie.php">Catégories</a>
        <a href="logout.php">logout</a>
    </nav>
</header>

<section>
    <form method="post">
        <table>
            <tr><td>Nom :</td><td><input type="text" name="nom" value="<?= htmlspecialchars($nome) ?>"></td></tr>
            <tr><td>Référence :</td><td><input type="text" name="ref" value="<?= htmlspecialchars($refe) ?>" ></td></tr>
            <tr><td>Prix :</td><td><input type="number" name="Prix" step="0.01" min="0" value="<?= htmlspecialchars($pe) ?>"></td></tr>
            <tr>
                <td>TVA :</td>
                <td>
                    <select name="TVA" >
                        <option value="0" <?= $te === 0 ? "selected" : "" ?>>0%</option>
                        <option value="7" <?= $te == 7 ? "selected" : "" ?>>7%</option>
                        <option value="19" <?= $te == 19 ? "selected" : "" ?>>19%</option>
                    </select>
                </td>
            </tr>
            <tr><td>Quantité :</td><td><input type="number" name="q" min="0" value="<?= htmlspecialchars($qe) ?>"></td></tr>
            <tr>
                <td>Nom du catégorie :</td>
                <td>
                    <select name="name_catégorie">
                        <?php
                        if(mysqli_num_rows($rechcat) === 0){
                            echo "<option value='-1'>Aucune catégorie</option>";
                        } else {
                            mysqli_data_seek($rechcat, 0);
                            while($rowcat = mysqli_fetch_array($rechcat)){
                                $selected = ($cat == $rowcat['id']) ? "selected" : "";
                                echo "<option value='{$rowcat['id']}' $selected>".$rowcat['nomc']."</option>";
                            }
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr><td colspan="2" style="text-align:center;">
                <?php if ($edit): ?>
                    <input type="hidden" name="idToUpdate" value="<?= (int)$_POST['idup'] ?>">
                    <input type="submit" name="upfi" value="Enregistrer Modif">
                <?php else: ?>
                    <input type="submit" name="donner" value="Ajouter Produit">
                <?php endif; ?>
            </td></tr>
        </table>
    </form>
</section>

<section>
    <form method="post">
        <input type="search" name="se" placeholder="ID ou Nom produit">
        <input type="submit" name="rechercher" value="Rechercher">
        <input type="submit" name="rechercherr" value="Voir tout">
    </form>
</section>

<center>
    <table border="1" id="tabsele">
        <tr>
            <th>ID</th><th>Nom</th><th>Référence</th><th>Prix</th><th>TVA</th>
            <th>Quantité</th><th>HT</th><th>TTC</th><th>ID Catégorie</th><th>Nom Catégorie</th><th>Actions</th>
        </tr>

        <?php
        if (isset($_POST["rechercherr"])) {
            $res = mysqli_query($conn, "SELECT * FROM produit");
        } elseif (isset($_POST["voircat"])) {
            $idvo = (int)$_POST["idvo"];
            $res = mysqli_query($conn, "SELECT * FROM produit WHERE idc = $idvo");
        } elseif (isset($_POST["rechercher"])) {
            $search = mysqli_real_escape_string($conn, $_POST['se']);
            $res = mysqli_query($conn, "SELECT * FROM produit WHERE id = '$search' OR nomp = '$search'");
        } else {
            $res = mysqli_query($conn, "SELECT * FROM produit");
        }
        if ($res &&  mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rechhh = "SELECT * FROM catégorie WHERE id=" . $row['idc'];
                $qrechh = mysqli_query($conn, $rechhh);
                $rowqrechh = mysqli_fetch_array($qrechh);

                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>" . htmlspecialchars($row['nomp']) . "</td>";
                echo "<td>" . htmlspecialchars($row['refp']) . "</td>";
                echo "<td>" . number_format($row['prixp'], 2) . " €</td>";
                echo "<td>{$row['tvap']}%</td>";
                echo "<td>{$row['qp']}</td>";
                echo "<td>" . number_format($row['htp'], 2) . " €</td>";
                echo "<td>" . number_format($row['htcp'], 2) . " €</td>";
                echo "<td>{$row['idc']}</td>";
                echo "<td>{$rowqrechh['nomc']}</td>";
                echo "<td>
                    <form method='post' style='display:inline;'>
                        <input type='hidden' name='idde' value='{$row['id']}'>
                        <input type='submit' name='delete' value='Supprimer' class='btn btn-sm btn-outline-danger btn-action'>
                    </form>
                    <form method='post' style='display:inline;'>
                        <input type='hidden' name='idup' value='{$row['id']}'>
                        <input type='submit' name='update' value='Modifier' class='btn btn-outline-secondary'>
                    </form>
                </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11' style='text-align:center;'>Aucun produit trouvé.</td></tr>";
        }
        ?>
    </table>
</center>
<script>
    let form = document.querySelector("section form");
    form.addEventListener("submit", function(e){
        const nom = form.querySelector("input[name='nom']").value.trim();
        const ref = form.querySelector("input[name='ref']").value.trim();
        const prix = form.querySelector("input[name='Prix']").value;
        const qte = form.querySelector("input[name='q']").value;
        const cat = form.querySelector("select[name='name_catégorie']").value;

        let errors = [];

        if(nom === "") errors.push("Le champ du nom est obligatoire !");
        if(ref === "") errors.push("Le champ de la référence est obligatoire !");
        if(prix === "" || parseFloat(prix) <= 0) errors.push("Le champ Prix est vide ou invalide !");
        if(qte === "" || parseInt(qte) <= 0) errors.push("Le champ quantité est vide ou invalide !");
        if(parseInt(cat) === -1) errors.push("Il n'existe aucune catégorie pour ce produit !");

        if(errors.length > 0){
            e.preventDefault();
            let eu = document.getElementById("conter");
            eu.innerHTML = "<ul style='list-style-type:none;'>" + errors.map(e => `<li>${e}</li>`).join('') + "</ul>";
            document.getElementById("alertBox").style.display = "flex";
        }
    });
    let h = <?= $sh ? 'true' : 'false' ?>;
    if(h){
        document.getElementById("ajbox").style.display = "flex";
    }
</script>

<?php 
mysqli_close($conn);

?>
</body>
</html>