<?php
include('query.php');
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
        <h1>records</h1>
        <div
            class="table-responsive"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Department</th>
                        <th scope="col">Image</th>
                        <th scope="col" colspan="2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = $pdo->query("SELECT `details`.*, `departments`.`D_Name`
                    FROM `details` 
                        inner JOIN `departments` ON `details`.`Did` = `departments`.`D_Id`;");
                    $result = $query->fetchAll(PDO::FETCH_ASSOC);
                    foreach($result as $detail){
                        ?>
                        <tr class="">
                        <td scope="row"><?php echo $detail['Id']?></td>
                        <td scope="row"><?php echo $detail['Name']?></td>
                        <td scope="row"><?php echo $detail['Email']?></td>
                        <td scope="row"><?php echo $detail['D_Name']?></td>
                        <td scope="row"><img src="../images/<?php echo $detail['Image']?>" width="100" alt=""></td>
                        <td><a href="update.php?sid=<?php echo $detail['Id']?>" class="btn btn-success">Edit</a></td>
                        <td><a href="" class="btn btn-danger">Delete</a></td>

                    </tr>

                    <?php
                    }
                    ?>
                  
                   
                </tbody>
            </table>
        </div>
        
     </div>
    </body>
</html>
