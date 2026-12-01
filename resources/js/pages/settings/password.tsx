import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import SettingsTabs from '@/components/admin/SettingsTabs';
import { ui } from '@/components/admin/ui';
import { useForm, usePage } from '@inertiajs/react';
import { FormEventHandler } from 'react';

const FIELDS = [
    ['current_password', 'Current password', 'current-password'],
    ['password', 'New password', 'new-password'],
    ['password_confirmation', 'New password again', 'new-password'],
] as const;

export default function Password() {
    const { demo } = usePage<{ demo: boolean }>().props;
    const { data, setData, errors, put, reset, processing } = useForm({ current_password: '', password: '', password_confirmation: '' });

    const save: FormEventHandler = (e) => {
        e.preventDefault();
        put(route('password.update'), {
            preserveScroll: true,
            onSuccess: () => reset(),
            onError: () => reset('password', 'password_confirmation'),
        });
    };

    return (
        <AdminLayout title="Password">
            <PageHeader title="Settings" description="Use a long password you don’t use anywhere else." />
            <SettingsTabs>
                <form onSubmit={save} className="space-y-4">
                    <fieldset disabled={demo} className="space-y-4">
                        {FIELDS.map(([name, label, autoComplete]) => (
                            <div key={name}>
                                <label htmlFor={name} className={ui.label}>
                                    {label}
                                </label>
                                <input
                                    id={name}
                                    type="password"
                                    className={ui.input}
                                    value={data[name]}
                                    onChange={(e) => setData(name, e.target.value)}
                                    autoComplete={autoComplete}
                                />
                                {errors[name] && <p className={ui.error}>{errors[name]}</p>}
                            </div>
                        ))}
                    </fieldset>
                    <button type="submit" className={ui.btnPrimary} disabled={processing || demo}>
                        {processing ? 'Saving…' : 'Change password'}
                    </button>
                </form>
            </SettingsTabs>
        </AdminLayout>
    );
}
