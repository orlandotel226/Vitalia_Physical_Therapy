<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo | Vitalia Fisio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
    <meta name="description" content="Panel administrativo de Vitalia Fisio para gestión de citas y contactos">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php"><img class="logo_vitalia" src="../img/vitalia_logo.png" alt="Vitalia Fisio"></a>

                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Bienvenida</a></li>
                        <li class="nav-item"><a class="nav-link" href="View_appointments.php">Ver citas</a></li>
                        <li class="nav-item"><a class="nav-link" href="view_contacts.php">Contactos recibidos</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container py-4">
       
        <div class="bg-light text-dark p-3 rounded shadow-sm">
            <h2>Bienvenida</h2>    
        </div>
        <div class="bg-primary text-white p-3 rounded mt-3">
            <img class="img-fluid rounded mb-3" src="../img/phisical_therapist.jpg" alt="Fisioterapeuta atendiendo a un paciente">
            <p class="paragraph">
                Bienvenido a la página de Vitalia Fisio. Aquí encontrarás las citas ya agendadas y reservadas, además
                de consultar el historial de citas, además podrás cancelar o reagendar las citas registradas. Como administrador
                podrás visualizar todos los contactos ya registrados.
                </p>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>