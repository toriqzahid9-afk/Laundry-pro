import { createClient } from '@supabase/supabase-js';

// Ganti dengan URL dan API Key dari dashboard Supabase kamu
const supabaseUrl = 'URL_SUPABASE_KAMU';
const supabaseKey = 'ANON_PUBLIC_KEY_KAMU';

export const supabase = createClient(supabaseUrl, supabaseKey);