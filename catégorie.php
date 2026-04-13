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
    
    $message = "";
    if (isset($_POST["donnercat"])) {
        $nom = mysqli_real_escape_string($conn, $_POST["nomcat"]);
        $id = mysqli_real_escape_string($conn, $_POST["idcat"]);

        if (empty($nom) || empty($id)) {
            $message = "<p style='color:red; text-align:center;'>Champs invalides.</p>";
        } else {
            $check = mysqli_query($conn, "SELECT * FROM catégorie WHERE id = $id");
            if (mysqli_num_rows($check) == 0) {
                $ins = "INSERT INTO catégorie (id, nomc) VALUES ($id, '$nom')";
                if (mysqli_query($conn, $ins)) {
                    $message = "<p style='color:green; text-align:center;'></p>";
                } else {
                    $message = "<p style='color:red; text-align:center;'>Erreur : " . mysqli_error($conn) . "</p>";
                }
            } else {
                $message = "<p style='color:red; text-align:center;'>ID déjà existant.</p>";
            }
        }
    }
    if (isset($_POST["deletecat"])) {
        $iddecat = (int)$_POST['iddecat'];
        mysqli_query($conn, "DELETE FROM catégorie WHERE id = $iddecat");
    }
    $categoriere="SELECT * FROM catégorie";
    $rowcat=mysqli_query($conn,$categoriere);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestion des Catégories</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="cat.css">
</head>
<body>
    <header class="d-flex flex-column flex-md-row justify-content-between align-items-center px-3 px-md-5">
        <h1>Gestion des Catégories</h1>
        <nav aria-label="Menu de navigation principal">
            <a href="formulaire.php" class="nav-link d-inline-block p-0">Produits</a>
            <a href="catégorie.php" class="nav-link d-inline-block p-0">Catégories</a>
            <a href="logout.php" class="nav-link d-inline-block p-0">logout</a>
        </nav>
    </header>

    <main>
        <!-- Formulaire d'ajout de catégorie -->
        <h2 id="add-category-title" class="h4 mb-3">Ajouter une Nouvelle Catégorie</h2>
        <section aria-labelledby="add-category-title" class="mb-4 formulairecom" >
            <form id="categoryForm" class="row g-3 align-items-center" action="catégorie.php" method="post">
                <div class="col-sm-9">
                    <label for="categoryName" class="form-label visually-hidden">Nom de la catégorie</label>
                    <input type="text" id="categoryName" class="form-control" placeholder="Nom de la catégorie" required aria-required="true" name="nomcat"/>
                    <input type="text" class="form-control" placeholder="id de la catégorie" required aria-required="true" name="idcat"/>
                </div>
                <div class="col-sm-3 d-grid">
                    <button type="submit" id="buttondu" class="btn btn-primary" name="donnercat">Ajouter</button>
                </div>
            </form>
        </section>

        <!-- Liste des catégories -->
        <section aria-labelledby="category-list-title">
            <h2 id="category-list-title" class="h4 mb-3">Liste des Catégories</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 10%;">ID</th>
                            <th scope="col" style="width: 60%;">Nom</th>
                            <th scope="col" style="width: 30%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categoryTableBody">
                        <?php
                        while($rowscat=mysqli_fetch_array($rowcat)){
                            echo "<tr>";
                            echo "<td>".$rowscat[0]."</td>";
                            echo "<td>".$rowscat[1]."</td>";
                            echo "<td><div class='d-flex gap-2'>
                                <form action='catégorie.php' method='post'>
                                    <input type='submit' class='btn btn-sm btn-outline-danger btn-action' aria-label='Supprimer la catégorie' name='deletecat' value='Supprimer'>
                                    <input type='hidden' name='iddecat' value='$rowscat[0]' />
                                </form>
                                <form action='formulaire.php' method='post' style='display:inline;'>
                                    <input type='submit' class='btn btn-sm btn-outline-danger btn-action' aria-label='voir tous les produits dans cette catégorie' name='voircat' value='voir produits'>
                                    <input type='hidden' name='idvo' value='$rowscat[0]' />
                                    </form></div></td></tr>";
                        }
                        
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
<?php
mysqli_close($conn);
?>

</body>
</html>