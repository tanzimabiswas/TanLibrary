
import { supabase } from './supabase.js';

// Get current user
export async function getCurrentUser() {
    const { data, error } = await supabase.auth.getUser();

    if (error) return null;

    return data.user;
}

// Check login
export async function requireLogin() {
    const user = await getCurrentUser();

    if (!user) {
        window.location.href = 'login.php';
        return null;
    }

    return user;
}

// Logout
export async function logout() {
    const { error } = await supabase.auth.signOut();

    if (!error) {
        window.location.href = 'index.php';
    }
}
