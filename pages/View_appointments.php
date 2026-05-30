<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver citas | Vitalia Fisio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap5@6.1.15/index.global.min.js"></script>
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
</head>
<body>
    <?php

    session_start();

    if(!isset($_SESSION['user'])){
        header("Location: ../pages/Login.html");
        exit();
    }
        require_once('../php/connection.php');

        if($conn->connect_error){
            exit("Connection error");
        }
    ?>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php"><img class="logo_vitalia" src="../img/vitalia_logo.png" alt="Vitalia Fisio"></a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                 aria-controls="menu"
                 aria-expanded="false"
                 aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Bienvenida</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Ver citas</a></li>
                        <li class="nav-item"><a class="nav-link" href="view_contacts.php">Contactos recibidos</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <?php
        $sql = "SELECT Id_patient, Name_of_patient, Phone_number, Patient_appointment_date, 
        Patient_appointment_time FROM Schedule_patients 
        ORDER BY Patient_appointment_date ASC, Patient_appointment_time ASC";

        $result = $conn->query($sql);

        if(!$result){
            error_log($conn->error);
            exit("An internal error occurred");
        }
        
    ?>
    <div class="container py-4">
        <h2 class="mb-3">Citas registradas</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora</th>
                        <th scope="col">Edición</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if($result->num_rows > 0): ?>

                        <?php while($row = $result->fetch_assoc()): ?>
                    
                            <tr>
                                <td><?= htmlspecialchars($row['Name_of_patient']) ?></td>
                                <td><?= htmlspecialchars($row['Phone_number']) ?></td>
                                <td><?= htmlspecialchars($row['Patient_appointment_date']) ?></td>
                                <td><?= htmlspecialchars($row['Patient_appointment_time']) ?></td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a class="btn btn-warning btn-sm"
                                           href="edit_patients.php?id=<?= (int)$row['Id_patient']?>">
                                            Editar cita
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <form class="mb-0"
                                            method="POST"
                                            action="../php/delete_patients.php"
                                            onsubmit="return confirm('¿Deseas eliminar esta cita?')">

                                            <input type="hidden"
                                                name="id_patient"
                                                value="<?= (int)$row['Id_patient'] ?>">

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">No hay citas registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card shadow p-5 mt-5">
            <div id="calendar"></div>
        </div>
    </div>

    <?php
        $conn->close();
    ?>
    <footer class="bg-success text-white pt-4">
        <div class="container">
            <div class="row">

                <div class="col-md-4">
                    <h5>Vitalia Fisio</h5>
                    <p>Especialistas en rehabilitación física y terapias naturales.</p>
                </div>

                <div class="col-md-4">
                    <h5>Horarios</h5>
                    <p>Lunes a Sábado: 9am-8pm</p>
                    <p>Domingo: 9am-3pm</p>
                </div>

                <div class="col-md-4">
                    <h5>Contacto</h5>
                    <p>WhatsApp: 341 430 9182</p>
                    <p>Ciudad Guzmán, Jalisco, México</p>
                </div>
            </div>
        </div>


        <div class="text-center p-3 bg-dark">
            © 2026 Vitalia Fisio
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/calendar.js"></script>
</body>
</html>