import { supabase } from './supabase.js';

export function monitorSession(callback) {
    supabase.auth.onAuthStateChange((event, session) => {
        callback(event, session?.user ?? null);
    });
}