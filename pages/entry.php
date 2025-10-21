<?php
include("query.php");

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
            <h1 class="mx-auto text-capitalize"> entry form</h1>
            <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="" class="form-label">name</label>
                <input
                    type="text"
                    class="form-control"
                    name="Name"
                    id=""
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
                    $query = $pdo->query("select * from departments");
                    $data=$query->fetchAll(PDO::FETCH_ASSOC);
    foreach($data as $departments){
        ?>
          <option value="<?php echo $departments['D_Id']?>"><?php echo $departments['D_Name']?></option>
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
                <div id="fileHelpId" class="form-text">Help text</div>
            </div>
            
            <button
                type="submit"
                class="btn btn-outline-primary"
                name="InsertRecord"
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