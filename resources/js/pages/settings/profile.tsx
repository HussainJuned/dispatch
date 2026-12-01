import AdminLayout, { PageHeader } from '@/components/admin/AdminLayout';
import SettingsTabs from '@/components/admin/SettingsTabs';
import { ui } from '@/components/admin/ui';
import { useForm, usePage } from '@inertiajs/react';
import { FormEventHandler } from 'react';

export default function Profile() {
    const { auth, demo } = usePage<{ auth: { user: { name: string; email: string } }; demo: boolean }>().props;
    const { data, setData, patch, errors, processing } = useForm({ name: auth.user.name, email: auth.user.email });

    const save: FormEventHandler = (e) => {
        e.preventDefault();
        patch(route('profile.update'), { preserveScroll: true });
    };

    return (
        <AdminLayout title="Profile">
            <PageHeader title="Settings" description="Your name appears as the byline on the articles you write." />
            <SettingsTabs>
                <form onSubmit={save} className="space-y-4">
                    <fieldset disabled={demo} className="space-y-4">
                        <div>
                            <label htmlFor="name" className={ui.label}>
                                Name
                            </label>
                            <input
                                id="name"
                                className={ui.input}
                                value={data.name}
                                onChange={(e) => setData('name', e.target.value)}
                                autoComplete="name"
                                required
                            />
                            {errors.name && <p className={ui.error}>{errors.name}</p>}
                        </div>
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
                                required
                            />
                            {errors.email && <p className={ui.error}>{errors.email}</p>}
                        </div>
                    </fieldset>
                    <button type="submit" className={ui.btnPrimary} disabled={processing || demo}>
                        {processing ? 'Saving…' : 'Save'}
                    </button>
                </form>
            </SettingsTabs>
        </AdminLayout>
    );
}
