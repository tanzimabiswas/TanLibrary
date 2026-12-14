
<!DOCTYPE html>
<html>
<head>
    <title>Members Area</title>

    <script type="module">
    import { supabase } from './js/supabase.js';
    import { requireLogin, logout } from './js/auth.js';

    const user = await requireLogin();

    // Your remaining account code
</script>
</head>
<body>

    <h1>Members Area</h1>
    <p id="status">Verifying your account...</p>

    <script type="module">
        import { createClient } from
        'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/+esm';

        const supabase = createClient(
            'YOUR_SUPABASE_PROJECT_URL',
            'YOUR_SUPABASE_PUBLISHABLE_KEY'
        );

        const { data: { session } } =
            await supabase.auth.getSession();

        if (!session) {
            window.location.href = 'login.php';
        } else {
            const response = await fetch('protected-content.php', {
                headers: {
                    'Authorization': 'Bearer ' + session.access_token
                }
            });

            if (response.ok) {
                const result = await response.json();
                document.getElementById('status').textContent =
                    result.message + ' Logged in as ' + result.email;
            } else {
                window.location.href = 'login.php';
            }
        }
    </script>

</body>
</html>
