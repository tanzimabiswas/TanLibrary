
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TanLibrary</title>

    <style>
        .auth-buttons {
            display: flex;
            gap: 12px;
            margin: 20px 0;
        }

        .auth-buttons a {
            padding: 10px 22px;
            background: #222;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .auth-buttons a:hover {
            background: #555;
        }
    </style>
</head>

<body>

    <h1>TanLibrary</h1>
    <p>Online Book Borrowing Platform</p>

    <div class="auth-buttons" id="auth-buttons">
        <a href="login.php">Login</a>
        <a href="signup.php">Sign Up</a>
    </div>

    <div id="auth-status">Checking account...</div>

    <button id="logout-btn" style="display:none;">Logout</button>

    <script type="module">
        import { supabase } from './js/supabase.js';
        import { monitorSession } from './js/session.js';

        const status = document.getElementById('auth-status');
        const buttons = document.getElementById('auth-buttons');
        const logoutBtn = document.getElementById('logout-btn');

        async function checkUser() {
            const { data: { user }, error } =
                await supabase.auth.getUser();

            if (error) {
                status.textContent = 'Unable to check account.';
                return;
            }

            if (user) {
                status.textContent = 'Welcome, ' + user.email;
                buttons.style.display = 'none';
                logoutBtn.style.display = 'inline-block';
            } else {
                status.textContent = 'You are not logged in.';
                buttons.style.display = 'flex';
            }
        }

        logoutBtn.onclick = async () => {
            await supabase.auth.signOut();
            window.location.reload();
        };

        monitorSession(() => checkUser());

        checkUser();
    </script>

</body>
</html>
