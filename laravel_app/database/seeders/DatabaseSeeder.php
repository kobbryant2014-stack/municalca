<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\DocumentCategory;
use App\Models\HomepageSetting;
use App\Models\News;
use App\Models\Office;
use App\Models\Role;
use App\Models\Service;
use App\Models\TourismGallery;
use App\Models\TourismPlace;
use App\Models\TransparencyLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(TupaCatalogSeeder::class);

        $adminRole = Role::updateOrCreate(['slug' => 'admin'], ['name' => 'Administrador']);
        $editorRole = Role::updateOrCreate(['slug' => 'editor'], ['name' => 'Editor']);

        foreach ([
            [
                'email' => env('MUNICIPAL_ADMIN_EMAIL', 'admin@municalca.gob.pe'),
                'password' => env('MUNICIPAL_ADMIN_PASSWORD'),
                'name' => 'Administrador Municipal',
                'role_id' => $adminRole->id,
            ],
            [
                'email' => env('MUNICIPAL_EDITOR_EMAIL', 'editor@municalca.gob.pe'),
                'password' => env('MUNICIPAL_EDITOR_PASSWORD'),
                'name' => 'Editor Institucional',
                'role_id' => $editorRole->id,
            ],
        ] as $seedUser) {
            if (blank($seedUser['password'])) {
                continue;
            }

            User::updateOrCreate(
                ['email' => $seedUser['email']],
                [
                    'role_id' => $seedUser['role_id'],
                    'name' => $seedUser['name'],
                    'password' => Hash::make($seedUser['password']),
                ]
            );
        }

        $settings = [
            'hero_title' => 'Municipalidad Provincial de Calca',
            'hero_subtitle' => 'Gobierno local al servicio del ciudadano, la transparencia y el desarrollo sostenible del Valle Sagrado.',
            'hero_image' => 'assets/hero/aniversario-calca-201.webp',
            'hero_image_1' => 'assets/hero/aniversario-calca-201.webp',
            'hero_image_2' => 'assets/hero/fiestas-patrias-peru.webp',
            'hero_image_3' => 'assets/hero/expo-calca-2026.webp',
            'institutional_summary' => 'La Municipalidad Provincial de Calca impulsa una gestión moderna, cercana y transparente, orientada a mejorar los servicios públicos, fortalecer la identidad cultural y promover el desarrollo económico local.',
            'tourism_summary' => 'Calca ofrece paisajes andinos, centros arqueológicos, rutas culturales y experiencias vivas del Valle Sagrado de los Incas.',
        ];

        foreach ($settings as $key => $value) {
            HomepageSetting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => str_contains($key, 'image') ? 'image' : 'text']);
        }

        foreach (['Ordenanza', 'Resolución', 'Acuerdo de Concejo', 'Directiva', 'Informe'] as $category) {
            DocumentCategory::updateOrCreate(['slug' => Str::slug($category)], ['name' => $category]);
        }

        $offices = [
            ['Gerencia Municipal', 'Gerente Municipal', 'Conduce la gestión administrativa municipal y coordina la ejecución de políticas públicas locales.'],
            ['Gerencia de Desarrollo Económico', 'Responsable de Desarrollo Económico', 'Promueve iniciativas productivas, emprendimientos y articulación comercial en la provincia.'],
            ['Gerencia de Desarrollo Humano y Social', 'Responsable de Desarrollo Social', 'Impulsa programas de inclusión, participación ciudadana, educación, cultura y salud comunitaria.'],
            ['Gerencia de Infraestructura', 'Responsable de Infraestructura', 'Formula y supervisa proyectos de inversión pública, mantenimiento urbano y obras municipales.'],
            ['Oficina de Imagen Institucional', 'Jefe de Imagen Institucional', 'Difunde información oficial, comunicados, campañas y actividades municipales.'],
        ];

        foreach ($offices as [$name, $responsible, $description]) {
            Office::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'responsible' => $responsible,
                    'description' => $description,
                    'functions' => $description."\nCoordinar acciones interinstitucionales y atender requerimientos ciudadanos conforme a la normativa vigente.",
                    'contact_email' => 'mesadepartes@municalca.gob.pe',
                    'phone' => '944044961',
                ]
            );
        }

        $huchuyQosqoDescription = <<<'TEXT'
## Resumen del atractivo
Huchuy Qosqo es un conjunto arqueologico ubicado en la parte alta del Valle Sagrado. Su visita combina paisaje andino, arquitectura inca y una caminata tranquila para quienes buscan un recorrido cultural alejado de los circuitos mas concurridos. Desde sus terrazas se observan el valle, el rio Vilcanota, campos de cultivo y montanas emblematicas de Calca.

## Nombre e importancia
El nombre Huchuy Qosqo suele interpretarse como Pequeno Cusco. Esta denominacion expresa la relevancia que tuvo el lugar dentro de la organizacion territorial inca, ya que conserva espacios que evocan funciones administrativas, residenciales y ceremoniales en una escala menor a la capital imperial.

## Historia y funcion
La tradicion historica vincula este sitio con el inca Viracocha, quien habria utilizado la zona como residencia o espacio de retiro. Durante el periodo inca, el lugar pudo cumplir tareas de control del territorio, gestion agricola, almacenamiento y articulacion con caminos que conectaban el Cusco con el Valle Sagrado. En tiempos posteriores, varios sectores fueron abandonados, reutilizados o transformados, pero aun se conservan evidencias importantes de su uso original.

## Ubicacion y paisaje
El sitio se encuentra en la provincia de Calca, en una zona elevada del Valle Sagrado, a una altitud aproximada de 3 600 metros sobre el nivel del mar. Su posicion permite apreciar una vista amplia del valle, el cauce del Vilcanota, pueblos cercanos y montanas como el Pitusiray.

## Como llegar
El acceso se realiza por rutas de caminata que ascienden por senderos de montana hasta el complejo arqueologico. Tambien existen recorridos mas largos desde Cusco o desde la zona de Tambomachay, ideales para caminantes con mejor condicion fisica. Segun el punto de partida, la caminata puede tomar desde unas horas hasta una jornada completa; algunas agencias organizan rutas de dos dias con campamento.

## Atractivos principales
Entre sus elementos mas representativos destacan la kallanka o gran recinto rectangular, los andenes que adaptan la ladera para uso agricola, canales incas de conduccion de agua, recintos menores, caminos antiguos y un edificio de varios niveles construido con piedra y adobe. Estos componentes muestran la capacidad inca para integrar arquitectura, agricultura, agua y paisaje.

## Informacion para la visita
El horario y el costo de ingreso pueden variar, por lo que conviene confirmarlos antes de viajar con una fuente local u oficial. La temporada seca, de mayo a octubre, suele ofrecer mejores condiciones para caminar y mayor visibilidad. En temporada de lluvias, de noviembre a abril, el paisaje es mas verde, pero los senderos pueden volverse resbalosos.

## Consejos utiles
Se recomienda aclimatarse antes de realizar la caminata, iniciar temprano, llevar agua, bloqueador solar, sombrero, prenda de abrigo, impermeable en epoca de lluvias y calzado con buena traccion. Si no se conoce la ruta, es preferible ir con guia local. Durante la visita se debe evitar subir a los muros, mover piedras o dejar residuos, ya que se trata de un espacio patrimonial que pertenece a la memoria cultural de Calca.

## Preguntas frecuentes
El tiempo de caminata depende del punto de inicio y del ritmo del visitante. La dificultad es moderada a exigente por la pendiente y la altura. Es posible visitarlo sin guia, pero no siempre es lo mas conveniente para quienes no conocen los caminos. Vale la pena visitarlo por sus vistas panoramicas, su valor historico y la tranquilidad del recorrido.
TEXT;

        $ankasmarkaDescription = <<<'TEXT'
## Resumen del atractivo
Ankasmarka es un sitio arqueologico de la provincia de Calca que destaca por su relacion con el paisaje altoandino, la memoria local y las estructuras de piedra que evidencian una ocupacion antigua del territorio. Es una alternativa para visitantes interesados en patrimonio cultural, rutas menos concurridas y vistas amplias de los sectores altos del Valle Sagrado.

## Nombre e importancia
El nombre Ankasmarka suele asociarse a voces quechuas vinculadas a una poblacion o lugar de altura. En la tradicion local tambien se relaciona con relatos antiguos sobre proteccion, origen y continuidad de las comunidades andinas. Su valor esta en mostrar como los antiguos pobladores organizaron espacios de vivienda, control y almacenamiento en zonas estrategicas del valle.

## Historia y funcion
El sitio conserva evidencias de arquitectura prehispanica que permiten entender procesos de ocupacion anteriores y posteriores a la expansion inca. Sus recintos, muros y sectores abiertos sugieren funciones vinculadas a la vida comunitaria, el manejo de recursos, el control del entorno y la articulacion con caminos de altura. Como ocurre con varios sitios arqueologicos de Calca, su interpretacion requiere cuidado porque no todos los sectores han sido investigados o puestos en valor para visita masiva.

## Ubicacion y paisaje
Ankasmarka se ubica en el distrito y provincia de Calca, dentro de un paisaje de quebradas, laderas y montanas que forman parte del entorno cultural del Valle Sagrado. Desde sus alrededores se aprecian zonas agricolas, caminos tradicionales y elevaciones que ayudan a comprender la relacion entre territorio, agua, pastoreo y asentamientos antiguos.

## Como llegar
El acceso debe planificarse desde la ciudad de Calca, preferentemente con orientacion local. Segun la temporada, el estado de las vias y senderos puede variar, por lo que se recomienda confirmar la ruta antes de viajar. Para una visita segura es mejor coordinar con guias locales o con informacion municipal actualizada.

## Atractivos principales
Entre los elementos de interes se encuentran estructuras de piedra, recintos circulares o semicirculares, muros, espacios asociados a actividades comunitarias y el paisaje natural que rodea el conjunto. La experiencia combina observacion arqueologica, caminata y lectura del territorio.

## Informacion para la visita
El horario, acceso y condiciones de ingreso pueden cambiar segun disposiciones locales o trabajos de conservacion. Se recomienda visitar en temporada seca, llevar agua, proteccion solar y calzado adecuado. El recorrido debe realizarse sin intervenir muros, piedras ni materiales culturales.

## Consejos utiles
Es recomendable iniciar temprano, evitar caminar solo si no se conoce la ruta, llevar abrigo por los cambios de temperatura y retornar con todos los residuos. La visita debe realizarse con respeto al patrimonio y a las comunidades del entorno.

## Preguntas frecuentes
La dificultad depende del punto de acceso y del estado de los senderos. Es un destino recomendable para quienes buscan un sitio arqueologico menos concurrido. Si se necesita informacion exacta sobre accesos, horarios o restricciones, conviene consultar antes con la municipalidad o con un guia local.
TEXT;

        $urcoDescription = <<<'TEXT'
## Resumen del atractivo
Urco es un sitio arqueologico ubicado en el Valle Sagrado, dentro del distrito de Calca. Es reconocido por su relacion con el culto al agua, sus sectores ceremoniales y agricolas, y su posicion al pie de montanas importantes para la memoria cultural local. Es una visita ideal para comprender la conexion andina entre paisaje, agua, agricultura y ritualidad.

## Nombre e importancia
Urco, tambien escrito Urqo, forma parte de los espacios patrimoniales mas representativos de Calca. Su importancia se relaciona con la continuidad de ocupacion desde etapas preincas hasta el periodo inca, asi como con expresiones culturales actuales vinculadas al agua y al territorio.

## Historia y funcion
Las investigaciones y referencias historicas describen a Urco como un lugar con ocupacion continua desde el periodo Intermedio Tardio, asociado a la cultura Killke, hasta el Horizonte Tardio, vinculado al periodo inca. El sitio combina un sector ceremonial con elementos tallados y un sector agricola con andenerias. Esta organizacion muestra que Urco no fue solo un espacio de paso, sino un lugar donde se integraban produccion, simbolismo y control del agua.

## Ubicacion y paisaje
El sitio se encuentra en el valle del rio Vilcanota, a pocos kilometros de la ciudad de Calca, en direccion hacia Urubamba. Su entorno se asocia visualmente con la montana Pitusiray, campos de cultivo, laderas y canales que permiten leer la importancia del agua en la organizacion del paisaje.

## Como llegar
Desde Calca se puede avanzar por la carretera hacia Urubamba y luego tomar una via local hacia el sector arqueologico. La distancia es corta, pero las condiciones del acceso pueden variar por temporada, mantenimiento de vias o actividades locales. Se recomienda confirmar la ruta antes de la visita.

## Atractivos principales
El sitio presenta un sector ceremonial con estructuras y elementos vinculados al manejo simbolico del agua. Tambien cuenta con andenes agricolas que muestran el aprovechamiento de la pendiente para cultivo y control del suelo. Uno de sus valores principales es la relacion entre arquitectura, roca trabajada, canales y paisaje.

## Informacion para la visita
El acceso debe realizarse con respeto a las areas conservadas y a los espacios de uso local. En fechas culturales puede haber actividades relacionadas con el culto al agua, por lo que conviene informarse previamente. La temporada seca ofrece mejores condiciones para caminar y apreciar el entorno.

## Consejos utiles
Llevar agua, gorro, bloqueador y calzado comodo. No subir a muros, no retirar piedras ni ingresar a sectores restringidos. Si se visita durante actividades comunales o ceremoniales, se debe mantener una actitud respetuosa y seguir las indicaciones locales.

## Preguntas frecuentes
Urco es adecuado para una visita cultural de medio dia. Su dificultad suele ser baja a moderada, segun el punto de acceso. Es recomendable ir con guia si se desea comprender mejor la relacion del sitio con el agua, la agricultura y la historia local.
TEXT;

        $kalispuquioDescription = <<<'TEXT'
## Resumen del atractivo
Kalispuquio es un sitio arqueologico de interes local dentro de la provincia de Calca. Su visita permite acercarse a un patrimonio menos masificado, asociado a caminos, evidencias arquitectonicas y un entorno natural que conserva la relacion entre cultura andina, paisaje y recursos de agua.

## Nombre e importancia
El nombre del sitio se vincula a la memoria local y a referencias del territorio. En algunos registros tambien se encuentra mencionado como Calispuquio. Su importancia radica en formar parte del conjunto de sitios arqueologicos que explican la ocupacion prehispanica de Calca mas alla de los circuitos turisticos tradicionales.

## Historia y funcion
La informacion publica disponible sobre Kalispuquio es limitada, por lo que debe interpretarse con prudencia. Aun asi, el sitio es reconocido como espacio arqueologico de Calca y se relaciona con evidencias de ocupacion antigua, transito local y posibles usos comunitarios o ceremoniales asociados al paisaje.

## Ubicacion y paisaje
Se ubica en la provincia de Calca, en un entorno donde se combinan laderas, areas de cultivo, caminos y sectores naturales. Su valor paisajistico esta en mostrar como los antiguos pobladores se relacionaban con puntos de agua, pendientes y rutas que articulaban distintas zonas del valle.

## Como llegar
El acceso debe confirmarse desde Calca con orientacion local, ya que puede variar segun el estado de caminos, temporada de lluvias o actividades comunales. Para una primera visita se recomienda ir acompanado por un guia o persona que conozca la ruta.

## Atractivos principales
Los elementos de interes son las evidencias arqueologicas visibles, el paisaje rural andino, posibles trazos de caminos y sectores asociados al uso del territorio. Es un lugar apropiado para una visita de interpretacion cultural, fotografia responsable y caminata tranquila.

## Informacion para la visita
No todos los sectores cuentan con senalizacion o servicios permanentes. Por ello, es importante planificar la visita, llevar agua, proteccion solar y retornar con los residuos. Si existen restricciones locales o trabajos de conservacion, se deben respetar sin excepcion.

## Consejos utiles
Evitar intervenir estructuras o materiales, caminar por senderos reconocidos y consultar a pobladores o guias locales. En temporada de lluvias los caminos pueden estar resbalosos; se recomienda calzado con buena traccion.

## Preguntas frecuentes
Kalispuquio es recomendable para visitantes interesados en patrimonio local y rutas menos concurridas. La dificultad depende del acceso elegido. Si se requiere informacion actual de ingreso o ruta, conviene verificarla con la municipalidad o con operadores locales.
TEXT;

        $machacanchaDescription = <<<'TEXT'
## Resumen del atractivo
Machacancha es un destino turistico conocido por sus aguas termales y por el paisaje natural que rodea la zona. Aunque no es un sitio arqueologico principal, complementa el circuito cultural de Calca porque ofrece descanso, contacto con el entorno andino y servicios para visitantes locales y familias.

## Nombre e importancia
Machacancha forma parte de los espacios recreativos tradicionales de Calca. Su importancia turistica se relaciona con el aprovechamiento de aguas termales, la cercania a la ciudad y la posibilidad de combinar una visita cultural con un momento de descanso.

## Historia y funcion
El uso de aguas termales en los Andes tiene una larga relacion con practicas de descanso, salud y convivencia comunitaria. En Machacancha, el atractivo principal es el recurso termal y su entorno ribereno, por lo que la visita se orienta mas al bienestar y recreacion que a la interpretacion arqueologica.

## Importancia de sus aguas termales
Las aguas termales de Machacancha son valoradas tradicionalmente por su aporte al descanso, la relajacion corporal y la sensacion de alivio despues de caminatas, jornadas de trabajo o recorridos turisticos por Calca. Su temperatura natural y el contacto con el entorno andino convierten la visita en una experiencia de bienestar, tranquilidad y recuperacion fisica ligera. Este uso forma parte de la memoria local y de la relacion de la poblacion con los recursos naturales del territorio.

Es importante entender estas cualidades como una practica tradicional de bienestar y no como sustituto de atencion medica. Las personas con enfermedades cardiovasculares, presion alta, embarazo, problemas de piel u otras condiciones de salud deben consultar previamente con un profesional antes de ingresar a aguas termales por periodos prolongados.

## Ubicacion y paisaje
Se encuentra en el sector de Machacancha, en la provincia de Calca. El paisaje combina areas rurales, montanas, vegetacion y espacios vinculados al agua. Su ubicacion permite incluirlo como parada complementaria dentro de recorridos por la provincia.

## Como llegar
El acceso se realiza desde la ciudad de Calca por rutas locales. Es recomendable confirmar horarios, condiciones del servicio y disponibilidad antes de viajar, especialmente en feriados o temporadas de mayor afluencia.

## Atractivos principales
El atractivo principal son las aguas termales. Tambien destacan el paisaje, la tranquilidad del entorno y la posibilidad de descanso luego de caminatas o recorridos culturales cercanos.

## Informacion para la visita
Llevar ropa de bano, sandalias, toalla y una muda adicional. Verificar horarios y tarifas vigentes antes de ingresar. Si se visita con ninos o adultos mayores, tomar precauciones por la temperatura del agua y las superficies humedas.

## Consejos utiles
Evitar dejar residuos, respetar normas del establecimiento y cuidar pertenencias personales. Es preferible visitar con tiempo suficiente para disfrutar el lugar sin prisa y combinarlo con otros atractivos de Calca.

## Preguntas frecuentes
Machacancha es ideal para descanso familiar. La visita no requiere una caminata exigente si se accede por movilidad local. Las condiciones de ingreso pueden variar, por lo que se recomienda consultar informacion actualizada antes del viaje.
TEXT;

        $valleSagradoDescription = <<<'TEXT'
## Resumen del atractivo
El Valle Sagrado es un paisaje cultural vivo que integra pueblos, caminos, rios, montanas, areas agricolas y sitios arqueologicos. En el caso de Calca, el valle permite comprender la importancia de la provincia dentro de las rutas historicas, productivas y turisticas del Cusco.

## Nombre e importancia
Se le conoce como Valle Sagrado por la relevancia que tuvo para las sociedades andinas y, especialmente, para el periodo inca. Su fertilidad, clima, agua y ubicacion lo convirtieron en un espacio clave para la agricultura, el intercambio, la ritualidad y la organizacion territorial.

## Historia y funcion
Durante el periodo prehispanico, el valle fue un corredor estrategico entre Cusco, las zonas altas y otros territorios. En la provincia de Calca se conservan sitios, caminos, andenes y tradiciones que muestran la continuidad entre pasado y presente. Hoy, el valle combina patrimonio arqueologico, comunidades vivas, produccion agricola y servicios turisticos.

## Ubicacion y paisaje
El Valle Sagrado se extiende a lo largo del rio Vilcanota y conecta diversos pueblos del Cusco. En Calca destacan el paisaje agricola, las montanas tutelares, los miradores naturales, las rutas hacia sitios arqueologicos y la presencia de comunidades que mantienen practicas culturales propias.

## Como llegar
Se puede llegar a Calca desde Cusco por rutas terrestres que conectan con Pisac, Urubamba y otros puntos del valle. Desde la ciudad de Calca se organizan visitas hacia atractivos arqueologicos, paisajisticos, termales y culturales cercanos.

## Atractivos principales
Entre los principales intereses se encuentran Huchuy Qosqo, Ankasmarka, Urco, Kalispuquio, los paisajes agricolas, las aguas termales, caminos tradicionales, ferias locales y experiencias comunitarias vinculadas a la identidad calquena.

## Informacion para la visita
La mejor temporada para recorrer el valle suele ser la epoca seca, de mayo a octubre. Sin embargo, la temporada de lluvias ofrece paisajes mas verdes. Para recorridos arqueologicos o caminatas se recomienda verificar clima, rutas y disponibilidad de guias.

## Consejos utiles
Planificar por sectores, aclimatarse si se viene de zonas bajas, llevar agua, bloqueador, sombrero y abrigo ligero. Respetar comunidades, cultivos, caminos y espacios ceremoniales. Consumir servicios locales ayuda a fortalecer la economia de la provincia.

## Preguntas frecuentes
El Valle Sagrado puede recorrerse en uno o varios dias. Calca es una buena base para combinar patrimonio arqueologico, naturaleza, aguas termales y experiencias culturales. La dificultad depende del atractivo elegido: algunos son de facil acceso y otros requieren caminata.
TEXT;

        $places = [
            ['Huchuy Qosqo', 'huchuy-qosqo.webp', $huchuyQosqoDescription, 'Valle Sagrado, provincia de Calca'],
            ['Ankasmarka', 'ankasmarka.webp', $ankasmarkaDescription, 'Distrito de Calca'],
            ['Urco', 'urco.webp', $urcoDescription, 'Valle de Calca'],
            ['Kalispuquio', 'calispuquio.webp', $kalispuquioDescription, 'Provincia de Calca'],
            ['Machacancha', 'machacancha.webp', $machacanchaDescription, 'Machacancha, Calca'],
            ['Valle Sagrado', 'valle-sagrado.webp', $valleSagradoDescription, 'Valle Sagrado de los Incas'],
        ];

        foreach ($places as $index => [$name, $image, $description, $location]) {
            $place = TourismPlace::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'location' => $location,
                    'main_image_path' => 'assets/tourism/'.$image,
                    'sort_order' => $index + 1,
                    'is_featured' => true,
                ]
            );

            TourismGallery::updateOrCreate(
                ['tourism_place_id' => $place->id, 'image_path' => 'assets/tourism/'.$image],
                ['caption' => $name, 'sort_order' => 1]
            );
        }

        $services = [
            ['Mesa de Partes Virtual', 'Recepción digital de documentos para trámites institucionales.', 'https://facilita.gob.pe/t/13578'],
            ['Administración Tributaria', 'Orientación sobre obligaciones, pagos y servicios tributarios municipales.', 'https://www.gob.pe/municalca'],
            ['Licencias de conducir clase B', 'Información y acceso a trámites vinculados a licencias de conducir clase B.', 'https://sites.google.com/view/transitompc/inicio'],
            ['Libro de Reclamaciones', 'Canal oficial para registrar reclamos ciudadanos.', 'https://reclamos.servicios.gob.pe/'],
        ];

        foreach ($services as $index => [$title, $description, $url]) {
            Service::updateOrCreate(
                ['slug' => Str::slug($title)],
                ['title' => $title, 'description' => $description, 'url' => $url, 'category' => 'Servicios al ciudadano', 'sort_order' => $index + 1, 'is_active' => true]
            );
        }

        $links = [
            ['Portal Gob.pe', 'https://www.gob.pe/municalca', 'Información oficial de la Municipalidad Provincial de Calca.'],
            ['Portal de Transparencia', 'https://www.transparencia.gob.pe/enlaces/pte_transparencia_enlaces.aspx?id_entidad=11807', 'Acceso a información pública y obligaciones de transparencia.'],
            ['Normas y documentos', 'https://www.gob.pe/institucion/municalca/normas-y-documentos', 'Consulta de normas, documentos legales, informes y publicaciones oficiales.'],
        ];

        foreach ($links as $index => [$title, $url, $description]) {
            TransparencyLink::updateOrCreate(
                ['title' => $title],
                ['url' => $url, 'description' => $description, 'sort_order' => $index + 1, 'is_active' => true]
            );
        }

        $news = [
            ['Audiencia pública de rendición de cuentas 2026', 'La Municipalidad Provincial de Calca promueve espacios de transparencia y participación ciudadana.', 'La audiencia pública permite informar a la población sobre avances, proyectos, metas y prioridades de la gestión municipal.'],
            ['Impulso al turismo y la identidad cultural', 'Calca fortalece la promoción de sus atractivos turísticos y patrimonio cultural.', 'La provincia articula rutas, comunidades y servicios para consolidar una oferta turística sostenible y ordenada.'],
            ['Mejora de servicios de atención ciudadana', 'La gestión municipal moderniza canales de orientación, trámites y comunicación institucional.', 'El portal institucional forma parte de una estrategia para acercar información clara y oportuna a vecinos y visitantes.'],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(
                ['slug' => Str::slug($item[0])],
                ['title' => $item[0], 'category' => 'Institucional', 'excerpt' => $item[1], 'body' => $item[2], 'image_path' => 'assets/hero/feria-provincial-2.webp', 'is_published' => true, 'published_at' => now()]
            );
        }

        Announcement::updateOrCreate(
            ['slug' => 'comunicado-atencion-ciudadana'],
            [
                'title' => 'Comunicado sobre atención ciudadana',
                'summary' => 'Se comunica a la población los canales oficiales de atención y mesa de partes.',
                'body' => 'La Municipalidad Provincial de Calca recuerda a la ciudadanía que los canales oficiales de atención permiten registrar consultas, solicitudes y documentos conforme al horario institucional.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
    }
}
