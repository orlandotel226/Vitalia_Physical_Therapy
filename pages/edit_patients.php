<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cita | Vitalia Fisio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <meta name="description" content="Agenda tu cita de fisioterapia en Vitalia Fisio. Atención personalizada en Ciudad Guzmán, Jalisco.">
</head>
<body>
    <?php
        session_start();

        if(!isset($_SESSION['user'])){
            header("Location: Login.html");
            exit();
        }
        
        require_once('../php/connection.php');

        if(!$conn){
            exit("Connection error");
        }
    ?>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="../index.html"><img class="logo_vitalia" src="../img/vitalia_logo.png" alt="Vitalia Fisio"></a>

                <button class="navbar-toggler"
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#menu"
                        aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="../pages/dashboard.php">Bienvenida</a></li>
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Ver citas</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/view_contacts.php">Contactos mandados</a></li>
                        <li class="nav-item"><a class="nav-link" href="../pages/logout.php">Cerrar sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <?php

        $id_patient = (int)$_GET['id'];

        $sql="SELECT Name_of_patient, Phone_number, Patient_appointment_date, Patient_appointment_time
            FROM Schedule_patients WHERE Id_patient=?";

        $stmt = $conn->prepare($sql);

        if(!$stmt){
            error_log($conn->error);
            exit("An internal error occurred");
        }

        $stmt->bind_param("i", $id_patient);

        $stmt->execute();

        $result = $stmt->get_result();
    ?>

    <div class="container py-5">
        <div class="mt-5">
            <div class="card shadow p-4">
                <h2 class="text-center mb-4">Editar cita</h2>
                <form id="schedule" action="../php/update_patients.php" method="POST">
                    <?php if($result->num_rows > 0): ?>

                        <?php while($row = $result->fetch_assoc()): ?>
                    <!--Patient's name-->
                    
                    <div class="mb-3">
                        <label for="patients_id" class="form-label">ID del paciente</label>
                        <input id="patients_id" type="text" name="patients_id" class="form-control" placeholder="ID del paciente" value="<?= $id_patient ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="patients_name" class="form-label">Nombre del paciente</label>
                        <input id="patients_name" type="text" name="patients_name" class="form-control" placeholder="Nombre completo" value="<?= htmlspecialchars($row['Name_of_patient']) ?>" required>
                    </div>

                    <!--Patient's phone number-->
                    <div class="mb-3">
                        <label for="phone_number" class="form-label">Teléfono</label>
                        <input id="phone_number" type="tel" pattern="[0-9]{10}" maxlength="10" name="phone_number" class="form-control" placeholder="Teléfono" value="<?= htmlspecialchars($row['Phone_number']) ?>" required>
                    </div>

                    <!--Patient's appointment date-->
                    <div class="mb-3">
                        <label for="patients_appointment_date" class="form-label">Fecha:</label>
                        <input id="patients_appointment_date" type="date" name="patients_appointment_date" class="form-control" value="<?= htmlspecialchars($row['Patient_appointment_date']) ?>" required>
                    </div>

                    <!--Patient's appointment hour-->
                    <div class="mb-3">
                        <label for="patients_appointment_hour" class="form-label">Hora:</label>
                        <input id="patients_appointment_hour" type="time" name="patients_appointment_hour" class="form-control" value="<?= htmlspecialchars($row['Patient_appointment_time']) ?>" required>
                    </div>
                            <?php endwhile; ?>
                    <?php endif; ?>
                    <!--Button-->
                    <button type="submit" class="btn btn-success w-100 schedule_appointment">
                        Actualizar cita
                    </button>
                </form>
            </div>
        </div>

        <?php
        $stmt->close();
        $conn->close();
        ?>

        <div class="ratio ratio-4x3 mt-4">
            <iframe class="rounded shadow" 
            title="Calendario de citas"
            src="https://calendar.google.com/calendar/embed?src=orlcibrrey12345%40gmail.com&ctz=America%2FMexico_City">
            </iframe>
        </div>
    </div>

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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/scripts.js"></script>
</body>
</html>