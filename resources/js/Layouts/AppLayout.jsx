import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Link } from '@inertiajs/react';
//import { Themes } from '@/Themes/Themes';

export default function AppLayout({ auth, header, children }) {
    // CASO 1: USUARIO LOGUEADO
    if (auth?.user) {
        return (
            <AuthenticatedLayout
                user={auth.user}
                header={header}
            >
                {children}
            </AuthenticatedLayout>
        );
    }

    // CASO 2: USUARIO NO LOGUEADO (Invitado)
    // Usamos el GuestLayout de Breeze pero le quitamos las restricciones de tamaño
    return (
        <div className="min-h-screen bg-gray-100">
            {/* Navbar simple para invitados */}
            <nav className="bg-white border-b border-gray-100 shadow-sm">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between h-16 items-center">
                        <div className="flex items-center font-black text-red-600 uppercase italic tracking-tighter">
                            Critical Failure
                        </div>
                        <div className="flex space-x-4">
                            <Link href={route('login')} className="text-sm text-gray-600 hover:text-gray-900 underline">
                                Entrar
                            </Link>
                            <Link href={route('register')} className="text-sm text-gray-600 hover:text-gray-900 underline">
                                Registrarse
                            </Link>
                        </div>
                    </div>
                </div>
            </nav>

            {/* Contenido principal */}
            <main className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {children}
                </div>
            </main>
        </div>
    );
}
