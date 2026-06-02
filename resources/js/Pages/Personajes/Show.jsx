import AppLayout from '@/Layouts/AppLayout'; // Importa el layout de Breeze
import { Head } from '@inertiajs/react';

export default function Show({ auth, personaje }) {
    // Si 'personaje' llega vacío por algún motivo, evitamos el crash
    if (!personaje) return <div className="text-white">Cargando...</div>;

    return (
        <AppLayout
            auth={auth}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Ficha de Personaje</h2>}
        >
            <Head title={`Ficha - ${personaje.nombre}`} />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                        {/* Cabecera del personaje */}
                        <div className="mb-6 border-b pb-4">
                            <h1 className="text-3xl font-bold text-gray-900">{personaje.nombre}</h1>
                            <p className="text-sm text-gray-600">Sistema: {personaje.sistema_de_juego?.nombre}</p>
                        </div>

                        {/* Grid de Atributos EAV */}
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                            {personaje.atributos?.map((attr) => (
                                <div key={attr.id} className="bg-indigo-50 p-4 rounded-lg border border-indigo-100 text-center">
                                    <span className="block text-xs font-semibold text-indigo-600 uppercase tracking-wider">
                                        {attr.atributo?.nombre}
                                    </span>
                                    <span className="text-3xl font-bold text-indigo-900">
                                        {attr.valor}
                                    </span>
                                </div>
                            ))}
                        </div>

                        {/* Descripción */}
                        <div className="bg-gray-50 p-4 rounded-md">
                            <h3 className="font-semibold text-gray-800 mb-2">Descripción</h3>
                            <p className="text-gray-600 italic">
                                {personaje.descripcion || "Sin descripción disponible."}
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
