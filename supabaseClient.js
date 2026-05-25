import { createClient } from '@supabase/supabase-js';

// Ganti bagian di dalam tanda petik dengan data dari dashboard tadi
const supabaseUrl = 'https://lvqzekxuypkitwbrtayv.supabase.co';
const supabaseKey = 'EYJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.XXXXX...'; // Isi dengan API Key anon public kamu

export const supabase = createClient(supabaseUrl, supabaseKey);