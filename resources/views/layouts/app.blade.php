<!DOCTYPE html>
<html>

<head>
    <title>Join Our Team</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        body {
            background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            margin-top: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        h2 {
            color: #333;
        }

        table.dataTable thead th {
            background-color: #f8f9fa;
            color: #333;
        }

        img {
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="overlay">
            @yield('content')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('applicationForm');

            if (form) {
                form.addEventListener('submit', function(e) {
                    const email = form.querySelector('input[name="email"]');
                    const phone = form.querySelector('input[name="phone"]');
                    const age = form.querySelector('input[name="age"]');

                    // Email validation
                    if (!email.value.endsWith('@gmail.com')) {
                        e.preventDefault();
                        alert('Please enter a valid Gmail address');
                        email.focus();
                        return;
                    }

                    // Phone validation (Indian mobile)
                    if (!/^[6-9]\d{9}$/.test(phone.value)) {
                        e.preventDefault();
                        alert('Please enter a valid 10-digit Indian mobile number');
                        phone.focus();
                        return;
                    }

                    // Age validation
                    const ageValue = parseInt(age.value);
                    if (isNaN(ageValue) || ageValue < 18 || ageValue > 60) {
                        e.preventDefault();
                        alert('Age must be between 18 and 60 years');
                        age.focus();
                        return;
                    }
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            @if(session('deleted'))
            localStorage.setItem('deletedApplication', JSON.stringify(@json(session('deleted'))));
            @endif

            $('#applicationTable').DataTable();
        });
    </script>
</body>
</html>