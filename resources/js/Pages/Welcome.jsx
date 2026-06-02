import { Link, Head } from '@inertiajs/react';

export default function Welcome({ auth, totalPersonajes }) {
    return (
        <>
            <Head title="Bienvenidos a Critical Failure" />

            <div className="min-h-screen bg-gray-900 text-white selection:bg-red-600">
                {/* Navbar de la Landing */}
                <nav className="p-6 flex justify-between items-center max-w-7xl mx-auto">
                    <div className="text-2xl font-black tracking-tighter italic text-red-600 uppercase">
                        Critical Failure
                    </div>
                    <div className="space-x-4">
                        {auth.user ? (
                            <Link href={route('dashboard')} className="font-semibold hover:text-red-500">Dashboard</Link>
                        ) : (
                            <>
                                <Link href={route('login')} className="font-semibold hover:text-red-500">Entrar</Link>
                                <Link href={route('register')} className="ml-4 bg-red-600 px-4 py-2 rounded font-bold hover:bg-red-700 transition">Forjar Cuenta</Link>
                            </>
                        )}
                    </div>
                </nav>

                {/* Hero Section */}
                <main className="max-w-7xl mx-auto px-6 py-20 text-center">
                    <h1 className="text-6xl md:text-8xl font-black uppercase italic tracking-tighter mb-4">
                        Tus héroes, <span className="text-red-600 text-outline">sin límites.</span>
                    </h1>
                    <p className="text-xl text-gray-400 max-w-2xl mx-auto mb-10">
                        La plataforma definitiva para gestionar tus personajes de rol.
                        Cualquier sistema, cualquier atributo, un solo lugar.
                    </p>

                    <div className="flex justify-center gap-4">
                        <Link href={route('register')} className="bg-red-600 px-8 py-4 rounded-lg text-xl font-black uppercase hover:scale-105 transition shadow-[0_0_20px_rgba(220,38,38,0.4)]">
                            Empieza tu aventura
                        </Link>
                    </div>

                    {/* Stats */}
                    <div className="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 border-t border-gray-800 pt-10">
                        <div>
                            <p className="text-4xl font-bold">{totalPersonajes}</p>
                            <p className="text-gray-500 uppercase text-sm tracking-widest">Héroes Creados</p>
                        </div>
                        <div>
                            <p className="text-4xl font-bold">100%</p>
                            <p className="text-gray-500 uppercase text-sm tracking-widest">Personalizable</p>
                        </div>
                        <div>
                            <p className="text-4xl font-bold">∞</p>
                            <p className="text-gray-500 uppercase text-sm tracking-widest">Sistemas de Juego</p>
                        </div>
                    </div>
                </main>
            </div>
        </>
    );
}
