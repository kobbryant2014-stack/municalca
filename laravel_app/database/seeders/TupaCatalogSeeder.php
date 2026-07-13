<?php

namespace Database\Seeders;

use App\Models\PublicOffice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TupaCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Registro Civil',
                'description' => 'Atiende actos registrales, nacimientos, defunciones, matrimonios, rectificaciones y copias certificadas.',
                'services' => [
                    ['Matrimonio civil', 'Orientación para iniciar el expediente matrimonial y programar la ceremonia civil.', ['quiero casarme', 'matrimonio', 'boda', 'casar', 'expediente matrimonial'], 15, null],
                    ['Inscripción de nacimiento', 'Registro del nacimiento para obtener el acta correspondiente.', ['nacimiento', 'recien nacido', 'inscribir hijo', 'partida de nacimiento'], 5, null],
                    ['Inscripción de defunción', 'Registro de fallecimiento para emitir el acta respectiva.', ['defuncion', 'fallecimiento', 'acta de defuncion'], 5, null],
                    ['Rectificación de actas', 'Corrección de datos en actas registrales según sustento presentado.', ['rectificar acta', 'corregir partida', 'error en acta'], 10, null],
                    ['Copias certificadas', 'Emisión de copias certificadas de actas registrales disponibles.', ['copia certificada', 'partida', 'acta certificada'], 3, null],
                    ['Inscripción por mandato judicial', 'Registro de actos ordenados por resolución judicial firme.', ['mandato judicial', 'sentencia', 'resolucion judicial'], 10, null],
                    ['Adopción por mandato judicial', 'Inscripción registral de adopción dispuesta por autoridad judicial.', ['adopcion', 'adoptar', 'mandato judicial adopcion'], 10, null],
                ],
            ],
            [
                'name' => 'Administración Tributaria',
                'description' => 'Orienta sobre impuesto predial, arbitrios, pagos, deudas tributarias y constancias municipales.',
                'services' => [
                    ['Pago de impuesto predial', 'Orientación para consultar y pagar el impuesto predial municipal.', ['predial', 'impuesto predial', 'pagar predial', 'tributo', 'autoavaluo'], 1, null],
                    ['Consulta de deuda tributaria', 'Revisión de deuda municipal vinculada a predios, arbitrios u obligaciones tributarias.', ['deuda', 'deuda tributaria', 'arbitrios', 'tributacion'], 1, null],
                    ['Constancia de no adeudo', 'Solicitud de constancia sobre obligaciones tributarias municipales.', ['no adeudo', 'constancia tributaria', 'estar al dia'], 5, null],
                    ['Declaración jurada predial', 'Registro o actualización de datos del predio para fines tributarios.', ['declaracion jurada', 'predio', 'casa', 'terreno'], 5, null],
                    ['Fraccionamiento de deuda', 'Orientación para solicitar facilidades de pago de deuda tributaria.', ['fraccionamiento', 'facilidades de pago', 'cuotas'], 10, null],
                ],
            ],
            [
                'name' => 'Desarrollo Urbano',
                'description' => 'Atiende trámites de edificaciones, habilitaciones urbanas, certificados, catastro y conformidad de obra.',
                'services' => [
                    ['Licencia de edificación', 'Autorización municipal para ejecutar obras de construcción según modalidad aplicable.', ['licencia de construccion', 'licencia de edificacion', 'construir', 'obra'], 20, null],
                    ['Certificado de parámetros urbanísticos', 'Documento que informa condiciones urbanísticas aplicables a un predio.', ['parametros urbanisticos', 'certificado urbano', 'zonificacion'], 8, null],
                    ['Conformidad de obra', 'Revisión municipal para verificar la ejecución de obra conforme a licencia aprobada.', ['conformidad de obra', 'finalizar obra', 'obra terminada'], 15, null],
                    ['Habilitación urbana', 'Procedimiento para transformar terreno rústico o eriazo en área urbana.', ['habilitacion urbana', 'lotizacion', 'urbanizacion'], 25, null],
                    ['Certificado catastral', 'Emisión de información catastral vinculada a un predio.', ['catastro', 'certificado catastral', 'ficha catastral'], 10, null],
                    ['Numeración municipal', 'Asignación o certificación de numeración para predios urbanos.', ['numeracion', 'numero de casa', 'direccion predio'], 7, null],
                ],
            ],
            [
                'name' => 'Defensa Civil',
                'description' => 'Orienta sobre inspecciones técnicas de seguridad, riesgo, eventos y condiciones de seguridad.',
                'services' => [
                    ['ITSE riesgo bajo', 'Inspección técnica de seguridad para establecimientos clasificados con riesgo bajo.', ['defensa civil', 'itse bajo', 'riesgo bajo', 'inspeccion seguridad'], 7, null],
                    ['ITSE riesgo medio', 'Inspección técnica de seguridad para establecimientos de riesgo medio.', ['itse medio', 'riesgo medio', 'pasar defensa civil'], 10, null],
                    ['ITSE riesgo alto', 'Inspección técnica para establecimientos con riesgo alto o muy alto.', ['itse alto', 'riesgo alto', 'certificado defensa civil'], 15, null],
                    ['ECSE para eventos', 'Evaluación de condiciones de seguridad para espectáculos o eventos temporales.', ['ecse', 'evento', 'actividad publica', 'espectaculo'], 7, null],
                    ['Inspección por seguridad', 'Orientación para solicitar evaluación preventiva o atención por riesgo.', ['inspeccion', 'riesgo', 'seguridad', 'emergencia'], 5, null],
                ],
            ],
            [
                'name' => 'Tránsito y Vialidad',
                'description' => 'Atiende trámites vinculados a licencias clase B, transporte menor, circulación y autorizaciones viales.',
                'services' => [
                    ['Licencia de conducir clase B', 'Orientación para trámites de licencia de conducir de vehículos menores.', ['licencia de conducir', 'brevete', 'moto', 'clase b'], 10, null],
                    ['Duplicado de licencia clase B', 'Solicitud de duplicado por pérdida, deterioro o actualización de datos.', ['duplicado licencia', 'perdi mi brevete', 'licencia moto'], 7, null],
                    ['Autorización de circulación', 'Orientación para permisos vinculados al uso de vías y circulación local.', ['circulacion', 'permiso vial', 'transito'], 10, null],
                    ['Permiso para transporte menor', 'Atención sobre autorizaciones vinculadas a transporte menor según normativa local.', ['mototaxi', 'transporte menor', 'permiso transporte'], 15, null],
                ],
            ],
            [
                'name' => 'Licencias de Funcionamiento',
                'description' => 'Orienta a negocios sobre licencia de funcionamiento, cambio de giro, cese y autorizaciones comerciales.',
                'services' => [
                    ['Licencia de funcionamiento', 'Autorización municipal para operar un establecimiento comercial o de servicios.', ['licencia para negocio', 'abrir negocio', 'funcionamiento', 'tienda', 'local'], 10, null],
                    ['Cambio de giro', 'Modificación de actividad económica autorizada en una licencia vigente.', ['cambio de giro', 'cambiar rubro', 'actividad economica'], 7, null],
                    ['Cese de actividades', 'Comunicación de cierre o término de actividad de un establecimiento.', ['cese', 'cerrar negocio', 'baja de licencia'], 5, null],
                    ['Duplicado de licencia de funcionamiento', 'Emisión de duplicado de licencia por pérdida o deterioro.', ['duplicado licencia funcionamiento', 'perdi licencia negocio'], 5, null],
                    ['Autorización para anuncio publicitario', 'Orientación para instalar avisos, letreros o elementos publicitarios.', ['anuncio', 'letrero', 'publicidad exterior'], 10, null],
                ],
            ],
            [
                'name' => 'Gestión Ambiental',
                'description' => 'Atiende solicitudes sobre residuos, limpieza pública, áreas verdes, ambiente y salubridad local.',
                'services' => [
                    ['Atención por residuos sólidos', 'Orientación para reportes o solicitudes relacionadas con manejo de residuos.', ['basura', 'residuos', 'limpieza publica', 'recojo'], 5, null],
                    ['Autorización ambiental municipal', 'Revisión municipal de solicitudes vinculadas a gestión ambiental local.', ['ambiental', 'medio ambiente', 'autorizacion ambiental'], 10, null],
                    ['Poda o retiro de árboles', 'Evaluación de solicitudes relacionadas con árboles o áreas verdes públicas.', ['poda', 'arbol', 'areas verdes'], 7, null],
                    ['Denuncia ambiental', 'Canal para comunicar afectaciones ambientales dentro de la jurisdicción.', ['denuncia ambiental', 'contaminacion', 'ruido', 'humo'], 5, null],
                ],
            ],
            [
                'name' => 'Mesa de Partes',
                'description' => 'Recibe documentos, solicitudes y expedientes para derivación a las áreas responsables.',
                'services' => [
                    ['Presentación de solicitud general', 'Ingreso de documentos para evaluación y derivación al área competente.', ['mesa de partes', 'presentar documento', 'solicitud', 'expediente'], 1, null],
                    ['Seguimiento de expediente', 'Orientación para consultar el estado o derivación de un expediente presentado.', ['seguimiento', 'expediente', 'estado de tramite'], 1, null],
                    ['Derivación a oficina responsable', 'Apoyo para clasificar consultas cuando el ciudadano no identifica el área.', ['derivar', 'funcionario', 'no se que tramite', 'ayuda'], 1, null],
                ],
            ],
        ];

        foreach ($catalog as $officeIndex => $officeData) {
            $office = PublicOffice::updateOrCreate(
                ['slug' => Str::slug($officeData['name'])],
                [
                    'name' => $officeData['name'],
                    'description' => $officeData['description'],
                    'public_attention' => true,
                    'is_active' => true,
                    'contact_email' => 'mesadepartes@municalca.gob.pe',
                    'phone' => '999009900',
                    'sort_order' => $officeIndex + 1,
                ]
            );

            foreach ($officeData['services'] as $serviceIndex => [$name, $summary, $keywords, $termDays, $fee]) {
                $service = $office->tupaServices()->updateOrCreate(
                    ['slug' => Str::slug($office->slug.'-'.$name)],
                    [
                        'name' => $name,
                        'procedure_number' => 'TUPA-'.$office->id.'-'.str_pad((string) ($serviceIndex + 1), 2, '0', STR_PAD_LEFT),
                        'summary' => $summary,
                        'keywords' => $keywords,
                        'term_days' => $termDays,
                        'fee_amount' => $fee,
                        'responsible_office' => $office->name,
                        'consultation_office' => $office->name,
                        'channel_summary' => $office->slug === 'mesa-de-partes'
                            ? 'Mesa de Partes presencial o canal virtual SUT-MPC.'
                            : 'Mesa de Partes, canal virtual SUT-MPC o atención presencial según evaluación.',
                        'requires_normative_validation' => true,
                        'status' => 'active',
                        'sort_order' => $serviceIndex + 1,
                    ]
                );

                $service->requirements()->delete();
                foreach ($this->requirementsFor($name) as $requirementIndex => $requirement) {
                    $service->requirements()->create([
                        'description' => $requirement,
                        'sort_order' => $requirementIndex + 1,
                    ]);
                }

                $service->channels()->delete();
                $service->channels()->createMany([
                    [
                        'name' => 'Mesa de Partes',
                        'url' => null,
                        'is_virtual' => false,
                        'instructions' => 'Presentar solicitud y documentos para derivación al área responsable.',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'SUT-MPC',
                        'url' => 'https://facilita.gob.pe/t/13578',
                        'is_virtual' => true,
                        'instructions' => 'Usar el canal virtual cuando el trámite esté habilitado.',
                        'sort_order' => 2,
                    ],
                ]);

                $service->fees()->delete();
                $service->fees()->create([
                    'concept' => 'Derecho de tramitación',
                    'amount' => $fee,
                    'currency' => 'PEN',
                ]);
            }
        }
    }

    private function requirementsFor(string $serviceName): array
    {
        return [
            'Solicitud dirigida a la Municipalidad Provincial de Calca.',
            'Documento de identidad del solicitante o representante.',
            'Documentos de sustento según el tipo de trámite.',
            'Comprobante de pago cuando corresponda.',
            'La oficina responsable puede solicitar validación adicional según normativa vigente.',
        ];
    }
}
