import { execFileSync } from 'node:child_process';

export type UserRole = 'admin' | 'seller' | 'buyer';

export interface SeededAccount {
    email: string;
    password: string;
    name: string;
    role: UserRole;
}

const DEFAULT_PASSWORD = process.env.E2E_SEED_PASSWORD || 'password';

const accountCache: Partial<Record<UserRole, SeededAccount>> = {};

/**
 * Mengambil satu akun aktif dari database tokokita berdasarkan role.
 * Menggunakan execFileSync tanpa shell agar aman di Windows PowerShell/CMD.
 */
export function getSeededAccount(role: UserRole): SeededAccount {
    if (accountCache[role]) {
        return accountCache[role]!;
    }

    const whereStore = role === 'seller' ? "->whereHas('store')" : '';
    const phpCode = `require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make(Illuminate\\Contracts\\Console\\Kernel::class)->bootstrap(); $u = App\\Models\\User::where('role', '${role}')->where('is_active', true)${whereStore}->first(); echo json_encode($u ? ['email' => $u->email, 'name' => $u->name, 'role' => '${role}'] : null);`;

    try {
        const raw = execFileSync('php', ['-r', phpCode], {
            encoding: 'utf8',
            stdio: ['ignore', 'pipe', 'ignore'],
            timeout: 10000,
        }).trim();
        const lines = raw.split(/\r?\n/);
        const jsonLine = lines[lines.length - 1];
        const parsed = JSON.parse(jsonLine);

        if (parsed?.email) {
            const account: SeededAccount = {
                email: parsed.email,
                name: parsed.name,
                role,
                password: DEFAULT_PASSWORD,
            };
            accountCache[role] = account;
            return account;
        }
    } catch {
        // Fallback ke akun seeder resmi TokoKita jika CLI DB tidak tersedia
    }

    const fallbacks: Record<UserRole, SeededAccount> = {
        admin: {
            email: process.env.E2E_ADMIN_EMAIL || 'admin@tokokita.id',
            name: 'Admin TokoKita',
            role: 'admin',
            password: DEFAULT_PASSWORD,
        },
        seller: {
            email: process.env.E2E_SELLER_EMAIL || 'budi.kopi@tokokita.id',
            name: 'Budi Santoso',
            role: 'seller',
            password: DEFAULT_PASSWORD,
        },
        buyer: {
            email: process.env.E2E_BUYER_EMAIL || 'rina.kartika@mail.id',
            name: 'Rina Kartika',
            role: 'buyer',
            password: DEFAULT_PASSWORD,
        },
    };

    accountCache[role] = fallbacks[role];
    return fallbacks[role];
}
