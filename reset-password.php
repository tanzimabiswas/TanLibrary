
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Password</title>

    <script type="module">
    import { supabase } from './js/supabase.js';
    import { requireLogin, logout } from './js/auth.js';

    const user = await requireLogin();

    // Your remaining account code
</script>
</head>
<body>

    <h2>Create New Password</h2>

    <form id="password-form">
        <input type="password" id="password"
               placeholder="New password" minlength="8" required>

        <br><br>

        <button type="submit">Update Password</button>
    </form>

    <p id="message"></p>

    <script type="module">
        import { createClient } from
        'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

        const supabase = createClient(
            'YOUR_SUPABASE_PROJECT_URL',
            'YOUR_SUPABASE_PUBLISHABLE_KEY'
        );

        document.getElementById('password-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const password = document.getElementById('password').value;

            const { error } = await supabase.auth.updateUser({
                password: password
            });

            document.getElementById('message').textContent =
                error ? error.message : 'Password updated successfully!';

            if (!error) {
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            }
        });
    </script>

</body>
</html>
