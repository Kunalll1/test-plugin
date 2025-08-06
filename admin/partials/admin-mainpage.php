<?php
if (!defined('WPINC')) {
    die;
}


function test_main_page()
{ ?>

    <!-- Add HTML Here -->
    <h1>Login</h1>
    <form id="login-form-test">
        <input type="email" id="login-email-test" placeholder="Email" required />
        <input type="password" id="login-password-test" placeholder="Password" required />
        <button type="submit">Login</button>
    </form>

    <h1>Signup</h1>
    <form id="signup-form">
        <input type="email" id="signup-email" placeholder="Email" required />
        <input type="password" id="signup-password" placeholder="Password" required />
        <button type="submit">Signup</button>
    </form>

    <script>
        const url = "https://administered-faculty-whatever-conversion.trycloudflare.com/";
        // Login form submission
        document.getElementById('login-form-test').addEventListener('submit', async (event) => {
            event.preventDefault();

            const email = document.getElementById('login-email-test').value;
            const password = document.getElementById('login-password-test').value;

            // console.log(`login Email ${email} and ${password}`);


            const response = await fetch(`${url}/api/authenticate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email,
                    password,
                    action: 'login'
                }),
            });

            const data = await response.json();
            console.log(data);

            if (data.user) {
                console.log("user sucessful")
            } else {
                alert('Login failed: ' + data.error);
            }
        });


        // Signup form submission
        document.getElementById('signup-form').addEventListener('submit', async (event) => {
            event.preventDefault();

            const email = document.getElementById('signup-email').value;
            const password = document.getElementById('signup-password').value;

            const response = await fetch(`${url}/api/authenticate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                credentials: 'include',
                body: JSON.stringify({
                    email,
                    password,
                    action: 'signup'
                }),
            });

            const data = await response.json();
            console.log(data);

            if (data.user) {
                console.log("user sucessful");

                // ADD THIS DEBUG CODE:
                console.log("🔍 All cookies after login:", document.cookie);
                console.log("🔍 Response headers:", response.headers);

                // Check if auth_session cookie exists
                const authCookie = document.cookie
                    .split('; ')
                    .find(row => row.startsWith('auth_session='));
                console.log("🔍 Auth cookie found:", authCookie);
            } else {
                alert('Signup failed: ' + data.error);
            }
        });

        window.addEventListener('DOMContentLoaded', async () => {
            console.log("🔍 All cookies on page load:", document.cookie);

            try {
                const response = await fetch(`${url}/api/authenticate`, {
                    method: 'GET',
                    credentials: 'include',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                });

                console.log("🔍 Response headers:", response.headers);
                console.log("🔍 Cookies after GET request:", document.cookie);

                const data = await response.json();
                if (data.success && data.user) {
                    console.log("Logged in:", data.user);
                } else {
                    console.log("Not logged in");
                }
            } catch (error) {
                console.error("Error fetching session status:", error);
            }
        });
    </script>
<?php }; ?>