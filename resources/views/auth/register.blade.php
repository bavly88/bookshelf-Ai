<x-layout title="Registrati" :hide-title="true">
    <style>
        .auth-shell {
            min-height: calc(100vh - 120px);
            display: grid;
            place-items: center;
            padding: 2rem 1rem;
            background:
                radial-gradient(circle at 15% 15%, rgba(37, 99, 235, 0.06), transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(15, 23, 42, 0.05), transparent 45%);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 20px 40px -24px rgba(15, 23, 42, 0.25);
        }

        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #2563eb;
            margin-bottom: 0.75rem;
        }

        .auth-brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #2563eb;
        }

        .auth-title {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: #0f172a;
        }

        .auth-subtitle {
            margin: 0.35rem 0 0;
            font-size: 0.88rem;
            color: #64748b;
            line-height: 1.45;
        }

        .auth-form {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .auth-field {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .auth-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #1e293b;
        }

        .auth-hint {
            font-weight: 400;
            color: #64748b;
        }

        .auth-input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.68rem 0.85rem;
            font-size: 0.92rem;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .auth-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .auth-input.is-invalid {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .auth-error {
            font-size: 0.78rem;
            font-weight: 500;
            color: #dc2626;
        }

        .auth-submit {
            margin-top: 0.35rem;
            width: 100%;
            padding: 0.74rem 1rem;
            font-size: 0.92rem;
            font-weight: 600;
            color: #ffffff;
            background: #2563eb;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.05s ease;
        }

        .auth-submit:hover {
            background: #1d4ed8;
        }

        .auth-submit:active {
            transform: translateY(1px);
        }

        .auth-footer {
            margin: 1.25rem 0 0;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 0.84rem;
            color: #64748b;
        }

        .auth-footer a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-brand">
                <span class="auth-brand-dot"></span>
                <span>Bookshelf</span>
            </div>

            <h1 class="auth-title">Crea account</h1>
            <p class="auth-subtitle">Inizia a organizzare i tuoi libri su Bookshelf.</p>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <div class="auth-field">
                    <label for="reg-name" class="auth-label">Nome</label>
                    <input
                        id="reg-name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Il tuo nome"
                        class="auth-input @error('name') is-invalid @enderror"
                    >
                    @error('name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="reg-email" class="auth-label">Email</label>
                    <input
                        id="reg-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="nome@esempio.it"
                        class="auth-input @error('email') is-invalid @enderror"
                    >
                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="reg-password" class="auth-label">
                        Password <span class="auth-hint">(min. 8 caratteri)</span>
                    </label>
                    <input
                        id="reg-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="auth-input @error('password') is-invalid @enderror"
                    >
                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- La regola "confirmed" cerca un campo chiamato password_confirmation --}}
                <div class="auth-field">
                    <label for="reg-password-confirmation" class="auth-label">Conferma password</label>
                    <input
                        id="reg-password-confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                        class="auth-input"
                    >
                </div>

                <button type="submit" class="auth-submit">Registrati</button>
            </form>

            @if (Route::has('login'))
                <p class="auth-footer">
                    Hai già un account?
                    <a href="{{ route('login') }}">Accedi</a>
                </p>
            @endif
        </div>
    </div>
</x-layout>