
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>


    <script type="module">
    import { supabase } from './js/supabase.js';
    import { requireLogin, logout } from './js/auth.js';

    const user = await requireLogin();

    // Your remaining account code
</script>
</head>
<body>

    <h2>Create Account</h2>

    <form id="signup-form">
        <input type="email" id="email" placeholder="Email" required>
        <br><br>

        <input type="password" id="password" placeholder="Password" required minlength="8">
        <br><br>

        <button type="submit">Sign Up</button>
    </form>

    <p id="message"></p>

    <script type="module">
        import { createClient } from
        'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

        const supabase = createClient(
            'YOUR_SUPABASE_PROJECT_URL',
            'YOUR_SUPABASE_PUBLISHABLE_KEY'
        );

        document.getElementById('signup-form').addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const message = document.getElementById('message');

            const { data, error } = await supabase.auth.signUp({
                email,
                password,
                options: {
                    emailRedirectTo: window.location.origin + '/index.php'
                }
            });

            if (error) {
                message.textContent = error.message;
            } else {
                message.textContent = 'Check your email to verify your account!';
            }
        });
    </script>

</body>
</html>
