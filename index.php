
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>


    <script type="module">
    import { supabase } from './js/supabase.js';
    import { requireLogin, logout } from './js/auth.js';

    const user = await requireLogin();

    import { monitorSession } from './js/session.js';

monitorSession((event, user) => {
    console.log('Auth event:', event);

    if (user) {
        console.log('Logged in:', user.email);
    } else {
        console.log('Not logged in');
    }
});
</script>
</head>
<body>
    <a href="login.php">Login</a>
<a href="signup.php">Sign Up</a>
<a href="account.php">My Account</a>
    <h1>Welcome</h1>

    <div id="auth-status">Checking login...</div>

    <button id="login-btn" style="display:none;">Login</button>
    <button id="logout-btn" style="display:none;">Logout</button>

    <script type="module">
        import { createClient } from 
        'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

        const supabase = createClient(
            'YOUR_SUPABASE_PROJECT_URL',
            'YOUR_SUPABASE_PUBLISHABLE_KEY'
        );

        const status = document.getElementById('auth-status');
        const loginBtn = document.getElementById('login-btn');
        const logoutBtn = document.getElementById('logout-btn');

        async function checkUser() {
            const { data: { user }, error } =
                await supabase.auth.getUser();

            if (error) {
                status.textContent = 'Unable to check login.';
                return;
            }

            if (user) {
                status.textContent = 'Welcome, ' + user.email;
                logoutBtn.style.display = 'inline-block';
            } else {
                status.textContent = 'You are not logged in.';
                loginBtn.style.display = 'inline-block';
            }
        }

        loginBtn.onclick = () => {
            window.location.href = 'login.php';
        };

        logoutBtn.onclick = async () => {
            await supabase.auth.signOut();
            window.location.reload();
        };

        checkUser();
    </script>

</body>
</html>
