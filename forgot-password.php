

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>

    <script type="module">
    import { supabase } from './js/supabase.js';
    import { requireLogin, logout } from './js/auth.js';

    const user = await requireLogin();

    // Your remaining account code
</script>
</head>
<body>

    <h2>Reset Password</h2>

    <form id="reset-form">
        <input type="email" id="email" placeholder="Your email" required>
        <button type="submit">Send Reset Link</button>
    </form>

    <p id="message"></p>

    <script type="module">
        import { createClient } from
        'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

        const supabase = createClient(
            'YOUR_SUPABASE_PROJECT_URL',
            'YOUR_SUPABASE_PUBLISHABLE_KEY'
        );

        document.getElementById('reset-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value;

            const { error } = await supabase.auth.resetPasswordForEmail(email, {
                redirectTo: window.location.origin + '/reset-password.php'
            });

            document.getElementById('message').textContent =
                error ? error.message : 'Check your email for the reset link.';
        });
    </script>

</body>
</html>
