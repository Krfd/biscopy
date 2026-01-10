<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance</title>

    <?php include("layout/header.php") ?>
</head>

<body class="bg-primary-subtle">
    <div class="d-flex flex-column text-dark justify-content-md-center px-3 px-md-0 pt-5 pt-md-0 align-items-md-center min-vh-100">
        <img src="icons/maintenance 2.svg" alt="Maintenance" class="img-fluid mb-3" width="200px">
        <?php

        if (http_response_code(503)) {
            echo '<h1 class="fw-bold">SERVICE UNAVAILABLE</h1>
            <p>Our system is currently undergoing maintenance. Please try again later.</p>';
        } else {
            echo '<h1 class="fw-bold">SERVER UNDER MAINTENANCE</h1>
            <p>Sorry for the inconvenience but the server is temporarily under maintenance</p>';
        }

        ?>
        <h6 class="fw-semibold">Please come back later. Thank You!</h6>
    </div>
</body>

</html>