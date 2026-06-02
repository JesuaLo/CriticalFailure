import AppLayout from '@/Layouts/AppLayout';
import { Head } from '@inertiajs/react';

export default function Show({ auth, personaje, sistema, extraData, habilidades }) {
    if (!personaje) return <div className="text-white p-10">Cargando...</div>;

    // Extraemos los datos de D&D de forma segura
    const dnd = extraData?.dnd5e;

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
                        <div className="mb-6 border-b pb-4 flex justify-between items-end">
                            <div>
                                <h1 className="text-3xl font-bold text-gray-900">{personaje.nombre}</h1>
                                <p className="text-sm text-gray-600">Sistema: {sistema.nombre}</p>
                            </div>
                            {dnd && (
                                <div className="text-right">
                                    <span className="block text-xs font-bold text-indigo-500 uppercase">Bono Competencia</span>
                                    <span className="text-2xl font-black text-indigo-700">+{dnd.bono_competencia}</span>
                                </div>
                            )}
                        </div>

                        {/* Grid de Atributos */}
                        <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                            {personaje.atributos?.map((attr) => {
                                const mod = dnd?.modificadores[attr.atributo?.nombre];
                                return (
                                    <div key={attr.id} className="relative bg-indigo-50 p-4 rounded-lg border border-indigo-100 text-center">
                                        <span className="block text-xs font-semibold text-indigo-600 uppercase tracking-wider">
                                            {attr.atributo?.nombre}
                                        </span>
                                        <span className="text-3xl font-bold text-indigo-900">
                                            {attr.valor}
                                        </span>
                                        {/* Modificador flotante (estilo D&D) */}
                                        {dnd && (
                                            <div className="absolute -bottom-3 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">
                                                {mod >= 0 ? '+' : ''}{mod}
                                            </div>
                                        )}
                                    </div>
                                );
                            })}
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            {/* Columna Habilidades (Solo si hay datos de D&D) */}
                            {/* Sección de Habilidades en Show.jsx */}
                            {dnd && (
                                <div className="border rounded-lg p-4 bg-white shadow-sm">
                                    <h3 className="font-bold text-gray-800 mb-4 border-b pb-2 text-center uppercase text-sm tracking-widest">
                                        Habilidades
                                    </h3>
                                    <div className="space-y-1">
                                        {/* USAMOS 'habilidades' que viene del controlador */}
                                        {habilidades?.map((def) => {
                                            // Buscamos si el personaje tiene esta habilidad en su lista personal
                                            const relacion = personaje.habilidades?.find(
                                                h => h.habilidad_definicion_id === def.id
                                            );

                                            const grado = relacion ? relacion.entrenamiento : 0;

                                            // Cálculo de bonos usando los modificadores del controlador
                                            const modBase = dnd.modificadores[def.atributo?.nombre] || 0;
                                            const bonoTotal = modBase + (dnd.bono_competencia * grado);

                                            return (
                                                <div key={def.id} className="flex justify-between items-center text-sm p-1 hover:bg-indigo-50 rounded transition-colors">
                                                    <div className="flex items-center gap-2">
                                                        <span className="w-4 text-center">
                                                            {grado === 0 ? <span className="text-gray-300">○</span> :
                                                                grado === 1 ? <span className="text-indigo-600">●</span> :
                                                                    <span className="text-indigo-600 font-bold">◈</span>}
                                                        </span>
                                                        <span className="text-gray-700 font-medium">{def.nombre}</span>
                                                        <span className="text-[10px] text-gray-400 uppercase font-bold">
                                                            ({def.atributo?.abreviatura})
                                                        </span>
                                                    </div>
                                                    <span className={`font-mono font-bold ${bonoTotal >= 0 ? 'text-indigo-700' : 'text-red-500'}`}>
                                                        {bonoTotal >= 0 ? '+' : ''}{bonoTotal}
                                                    </span>
                                                </div>
                                            );
                                        })}
                                    </div>
                                </div>
                            )}

                            {/* Descripción y Notas */}
                            <div>
                                <div className="bg-gray-50 p-4 rounded-md h-full">
                                    <h3 className="font-semibold text-gray-800 mb-2">Biografía</h3>
                                    <p className="text-gray-600 italic leading-relaxed">
                                        {personaje.descripcion || "Sin descripción disponible."}
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
