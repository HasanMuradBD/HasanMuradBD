import { Head, router } from '@inertiajs/react';
import AppLayout from '@/Components/AppLayout';

/* Band badge — green when achieved, matching jumpinto's score chips. */
function BandBadge({ band }) {
    if (band === null || band === undefined) return null;
    return (
        <span className="ml-2 inline-flex items-center justify-center min-w-[2.2rem] px-1.5 py-0.5 rounded-md bg-emerald-600 text-white text-xs font-bold">
            {Number(band).toFixed(1)}
        </span>
    );
}

const MODULE_META = {
    listening: { label: 'Listening', icon: '🎧' },
    reading:   { label: 'Reading',   icon: '📖' },
    writing:   { label: 'Writing',   icon: '✏️' },
    speaking:  { label: 'Speaking',  icon: '🎤' },
};

function ModuleRow({ mod }) {
    const meta = MODULE_META[mod.module];
    const start = () => {
        if (!mod.available || !mod.test_id) return;
        router.post(route('test-attempts.start'), { test_id: mod.test_id });
    };

    return (
        <button
            onClick={start}
            disabled={!mod.available}
            className={`group w-full flex items-center justify-between py-2 border-b border-gray-100 last:border-0 transition ${
                mod.available ? 'hover:pl-1 cursor-pointer' : 'opacity-40 cursor-not-allowed'
            }`}
        >
            <span className="flex items-center gap-2 text-[0.95rem] text-gray-700 group-hover:text-indigo-600">
                <span className="text-sm">{meta.icon}</span>
                {meta.label}
            </span>
            {mod.band !== null && mod.band !== undefined
                ? <BandBadge band={mod.band} />
                : mod.available
                    ? <span className="text-xs text-gray-300 group-hover:text-indigo-500">Start →</span>
                    : <span className="text-xs text-gray-300">—</span>}
        </button>
    );
}

function TestCard({ set }) {
    return (
        <div className="bg-white border border-gray-200 rounded-2xl p-5 hover:shadow-lg hover:border-indigo-200 transition flex flex-col">
            <div className="flex items-center justify-between mb-4">
                <h3 className="text-lg font-bold text-gray-900">{set.label}</h3>
                {set.overall !== null && set.overall !== undefined && (
                    <span className="inline-flex items-center justify-center min-w-[2.6rem] px-2 py-1 rounded-lg bg-emerald-600 text-white text-sm font-extrabold">
                        {Number(set.overall).toFixed(1)}
                    </span>
                )}
            </div>
            <div className="flex flex-col">
                {set.modules.map(m => <ModuleRow key={m.module} mod={m} />)}
            </div>
        </div>
    );
}

export default function PracticeTests({ series = [] }) {
    const hasContent = series.some(s => s.sets.length > 0);

    return (
        <AppLayout>
            <Head title="Practice Tests" />

            <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                {series.map((s, i) => (
                    <section key={i} className="mb-12">
                        <h2 className="flex items-center justify-center gap-2 text-2xl sm:text-3xl font-extrabold text-rose-600 mb-7 text-center">
                            {s.name}
                            <span className="text-xl">✨</span>
                        </h2>
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                            {s.sets.map(set => <TestCard key={set.set_number} set={set} />)}
                        </div>
                    </section>
                ))}

                {!hasContent && (
                    <div className="text-center bg-gray-50 border border-dashed border-gray-300 rounded-2xl py-16">
                        <p className="text-4xl mb-2">📭</p>
                        <p className="text-gray-600 font-medium">No practice tests available yet.</p>
                        <p className="text-sm text-gray-400 mt-1">New test sets are added regularly — check back soon.</p>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
