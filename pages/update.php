<?php
include("query.php");
if(isset($_GET['sid'])){
    $id = $_GET['sid'];
    $query = $pdo->prepare('select * from details where Id = :pid');
    $query->bindParam("pid",$id);
    $query->execute();
    
$row = $query->fetch(PDO::FETCH_ASSOC);
// var_dump($row);
// die();
}
?>
<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <div class="container">
            <h1 class="mx-auto text-capitalize"> Update form</h1>
            <form action="" method="post" enctype="multipart/form-data">
                <input type="hidden" name="Sid" value="<?php echo $row['Id']?>">
            <div class="mb-3">
                <label for="" class="form-label">name</label>
                <input
                    type="text"
                    class="form-control"
                    name="Name"
                    id=""
                    value="<?php echo $row['Name']?>"
                    aria-describedby="emailHelpId"
                    placeholder=""
                />
                <small id="emailHelpId" class="form-text text-muted"
                    >Help text</small
                >
            </div>
             <div class="mb-3">
                <label for="" class="form-label">email</label>
                <input
                    type="email"
                    class="form-control"
                    name="Email"
                    id=""
                    value="<?php echo $row['Email']?>"
                    aria-describedby="emailHelpId"
                    placeholder=""
                />
                <small id="emailHelpId" class="form-text text-muted"
                    >Help text</small
                >
            </div>
             <div class="mb-3">
                <label for="" class="form-label">password</label>
                <input
                    type="password"
                    class="form-control"
                    name="Password"
                    id=""
                    value="<?php echo $row['Password']?>"
                    aria-describedby="emailHelpId"
                    placeholder=""
                />
                <small id="emailHelpId" class="form-text text-muted"
                    >Help text</small
                >
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Departments</label>
                <select
                    class="form-select form-select-lg"
                    name="Department"
                    id=""
                >
                    <option selected>Select one</option>
                    <?php
                    $queryold = $pdo->query("select * from departments");
                    $data=$queryold->fetchAll(PDO::FETCH_ASSOC);
    foreach($data as $departments){
        ?>
          <option value="<?php echo $departments['D_Id']?>" <?=$row['Did']==$departments['D_Id']? 'selected':"" ?>><?php echo $departments['D_Name']?></option>
        <?php
    }
                    ?>
                  
                    
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Choose file</label>
                <input
                    type="file"
                    class="form-control"
                    name="Image"
                    id=""
                    placeholder=""
                    aria-describedby="fileHelpId"
                />
                <img src="../images/<?php echo $row['Image']?>" width="100" alt="">
                <div id="fileHelpId" class="form-text">Help text</div>
            </div>
            
            <button
                type="submit"
                class="btn btn-outline-primary"
                name="UpdateRecord"
            >
             Click
            </button>
            
            </form>
        </div>
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>