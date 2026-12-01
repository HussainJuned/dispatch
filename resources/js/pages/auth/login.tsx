import { ui } from '@/components/admin/ui';
import AuthLayout from '@/layouts/auth-layout';
import { Head, Link, useForm } from '@inertiajs/react';
import { Eye, EyeOff } from 'lucide-react';
import { FormEventHandler, useState } from 'react';

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
    /** The public demo login, when the demo is on (config/dispatch.php). The form starts filled in. */
    demo?: { email: string; password: string } | null;
}

export default function Login({ status, canResetPassword, demo }: LoginProps) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: demo?.email ?? '',
        password: demo?.password ?? '',
        remember: false,
    });
    const [showPassword, setShowPassword] = useState(false);

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('login'), { onFinish: () => (demo ? undefined : reset('password')) });
    };

    return (
        <AuthLayout title="Sign in to the newsroom" description="Write, schedule and publish articles.">
            <Head title="Sign in" />

            {demo && (
                <div className="mb-5 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                    <p className="font-semibold">Try it: the demo login is filled in.</p>
                    <p className="mt-1">Press Sign in. What you write is visible to other visitors and is reset every night.</p>
                </div>
            )}
            {status && <p className="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{status}</p>}

            <form onSubmit={submit} className="space-y-4">
                <div>
                    <label htmlFor="email" className={ui.label}>
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        className={ui.input}
                        value={data.email}
                        onChange={(e) => setData('email', e.target.value)}
                        autoComplete="username"
                        autoFocus={!demo}
                        required
                    />
                    {errors.email && <p className={ui.error}>{errors.email}</p>}
                </div>
                <div>
                    <div className="flex items-baseline justify-between">
                        <label htmlFor="password" className={ui.label}>
                            Password
                        </label>
                        {canResetPassword && !demo && (
                            <Link href={route('password.request')} className="text-xs font-medium text-stone-500 hover:text-stone-900">
                                Forgot it?
                            </Link>
                        )}
                    </div>
                    <div className="relative">
                        <input
                            id="password"
                            type={showPassword ? 'text' : 'password'}
                            className={`${ui.input} pr-10`}
                            value={data.password}
                            onChange={(e) => setData('password', e.target.value)}
                            autoComplete="current-password"
                            required
                        />
                        <button
                            type="button"
                            onClick={() => setShowPassword(!showPassword)}
                            className="absolute inset-y-0 right-0 px-3 text-stone-400 hover:text-stone-700"
                            aria-label={showPassword ? 'Hide password' : 'Show password'}
                        >
                            {showPassword ? <EyeOff className="h-4 w-4" /> : <Eye className="h-4 w-4" />}
                        </button>
                    </div>
                    {errors.password && <p className={ui.error}>{errors.password}</p>}
                </div>
                {!demo && (
                    <label className="flex items-center gap-2 text-sm text-stone-700">
                        <input
                            type="checkbox"
                            checked={data.remember}
                            onChange={(e) => setData('remember', e.target.checked)}
                            className="h-4 w-4 rounded"
                        />
                        Keep me signed in
                    </label>
                )}
                <button type="submit" className={`${ui.btnPrimary} w-full py-2.5`} disabled={processing}>
                    {processing ? 'Signing in…' : 'Sign in'}
                </button>
            </form>
        </AuthLayout>
    );
}
