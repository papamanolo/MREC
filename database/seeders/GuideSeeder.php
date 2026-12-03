<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Guide;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Sistemas operativos', 'slug' => 'sistemas-operativos', 'description' => 'Instalación y primeros pasos en Linux y Windows.'],
            ['name' => 'Mantenimiento preventivo', 'slug' => 'mantenimiento-preventivo', 'description' => 'Rutinas para cuidar, limpiar y prolongar la vida de tu equipo.'],
            ['name' => 'Componentes', 'slug' => 'componentes', 'description' => 'Diagnóstico y reemplazo seguro de componentes.'],
        ])->mapWithKeys(fn (array $category) => [
            $category['slug'] => Category::updateOrCreate(['slug' => $category['slug']], $category),
        ]);

        $toolDefinitions = [
            ['name' => 'Pulsera antiestática', 'slug' => 'pulsera-antiestatica', 'description' => 'Descarga la electricidad estática antes de tocar componentes.'],
            ['name' => 'Destornillador Phillips', 'slug' => 'destornillador-phillips', 'description' => 'Herramienta de precisión para tornillos comunes del gabinete.'],
            ['name' => 'Aire comprimido', 'slug' => 'aire-comprimido', 'description' => 'Ayuda a retirar polvo sin tocar directamente los componentes.'],
            ['name' => 'Pasta térmica', 'slug' => 'pasta-termica', 'description' => 'Mejora la transferencia de calor entre procesador y disipador.'],
        ];
        $tools = collect($toolDefinitions)->mapWithKeys(fn (array $tool) => [
            $tool['slug'] => Tool::updateOrCreate(['slug' => $tool['slug']], $tool),
        ]);

        $guides = [
            [
                'category' => 'sistemas-operativos',
                'title' => 'Instalar Linux Mint desde una memoria USB',
                'slug' => 'instalar-linux-mint-usb',
                'excerpt' => 'Prepara una memoria USB de arranque e instala Linux Mint con una lista de comprobación clara.',
                'introduction' => 'Respalda primero tus archivos. Esta guía recorre la preparación del medio, el arranque y la instalación inicial de Linux Mint.',
                'level' => 'principiante',
                'duration_minutes' => 45,
                'steps' => [
                    ['title' => 'Respalda y revisa el equipo', 'body' => 'Copia tus archivos importantes a un disco externo y confirma que el equipo pueda arrancar desde una memoria USB.', 'safety_note' => 'La instalación puede borrar particiones. No avances si no tienes una copia verificada.'],
                    ['title' => 'Crea la memoria USB de arranque', 'body' => 'Descarga la imagen desde el sitio oficial de Linux Mint y usa una herramienta confiable para escribirla en una memoria USB de 8 GB o mayor.'],
                    ['title' => 'Arranca e instala', 'body' => 'Inicia desde la memoria USB, prueba el escritorio y abre el instalador. Lee con cuidado la selección de disco antes de confirmar.'],
                    ['title' => 'Actualiza el sistema', 'body' => 'Al terminar, conecta la red, instala las actualizaciones disponibles y comprueba audio, Wi-Fi y pantalla.'],
                ],
                'tools' => ['destornillador-phillips'],
            ],
            [
                'category' => 'sistemas-operativos',
                'title' => 'Preparar e instalar Windows 11',
                'slug' => 'instalar-windows-11',
                'excerpt' => 'Comprueba los requisitos, crea el medio oficial y completa una instalación limpia con respaldo.',
                'introduction' => 'Antes de reinstalar Windows, verifica la compatibilidad, la licencia y el respaldo. Nunca borres una unidad sin confirmar su contenido.',
                'level' => 'intermedio',
                'duration_minutes' => 60,
                'steps' => [
                    ['title' => 'Verifica compatibilidad y respaldo', 'body' => 'Comprueba requisitos oficiales, espacio disponible, licencia y copia de tus documentos.'],
                    ['title' => 'Crea el medio oficial', 'body' => 'Usa la herramienta de creación de medios de Microsoft y una memoria USB vacía de capacidad suficiente.'],
                    ['title' => 'Inicia el instalador', 'body' => 'Arranca desde la memoria USB y selecciona el idioma y la edición. Revisa cada unidad y partición antes de modificarla.', 'safety_note' => 'Eliminar una partición borra sus datos. Detente si no identificas con certeza el disco correcto.'],
                    ['title' => 'Completa las actualizaciones y los controladores', 'body' => 'Al llegar al escritorio, instala las actualizaciones de Windows y revisa el Administrador de dispositivos.'],
                ],
                'tools' => [],
            ],
            [
                'category' => 'mantenimiento-preventivo',
                'title' => 'Limpieza preventiva de una computadora de escritorio',
                'slug' => 'limpieza-preventiva-pc',
                'excerpt' => 'Reduce polvo y obstrucciones con una rutina segura para el gabinete y sus ventiladores.',
                'introduction' => 'Una limpieza periódica ayuda al flujo de aire. Apaga el equipo, desconéctalo y trabaja en un espacio limpio y bien iluminado.',
                'level' => 'principiante',
                'duration_minutes' => 30,
                'steps' => [
                    ['title' => 'Desconecta y prepara el area', 'body' => 'Apaga la computadora, desconecta el cable de corriente y los perifericos. Usa una superficie estable y sin alfombra.'],
                    ['title' => 'Abre el gabinete con cuidado', 'body' => 'Retira el panel lateral y guarda los tornillos. Toma una foto antes de mover cables.'],
                    ['title' => 'Retira polvo sin girar los ventiladores', 'body' => 'Usa aire comprimido en pulsos cortos y sujeta las aspas para que no giren libremente. No acerques la boquilla a la placa.'],
                    ['title' => 'Cierra y verifica', 'body' => 'Comprueba que no queden herramientas dentro, coloca el panel y valida que los ventiladores funcionen al encender.'],
                ],
                'tools' => ['pulsera-antiestatica', 'destornillador-phillips', 'aire-comprimido'],
            ],
            [
                'category' => 'componentes',
                'title' => 'Instalar o reemplazar memoria RAM',
                'slug' => 'cambiar-memoria-ram',
                'excerpt' => 'Identifica el tipo de memoria compatible y colócala correctamente en sus ranuras.',
                'introduction' => 'Consulta el manual de la placa base para identificar el tipo, la capacidad máxima y el orden recomendado de las ranuras.',
                'level' => 'intermedio',
                'duration_minutes' => 25,
                'steps' => [
                    ['title' => 'Confirma la compatibilidad', 'body' => 'Revisa el tipo de RAM, la capacidad admitida y las ranuras recomendadas en el manual del fabricante.'],
                    ['title' => 'Apaga y descarga el equipo', 'body' => 'Desconecta la corriente, presiona el botón de encendido unos segundos y usa protección antiestática.', 'safety_note' => 'No manipules la memoria con el equipo conectado a la corriente.'],
                    ['title' => 'Coloca el módulo', 'body' => 'Abre los seguros de la ranura, alinea la muesca y presiona de manera uniforme hasta que los seguros cierren.'],
                    ['title' => 'Comprueba la memoria', 'body' => 'Enciende el equipo y confirma la capacidad detectada en BIOS/UEFI o en el sistema operativo.'],
                ],
                'tools' => ['pulsera-antiestatica'],
            ],
            [
                'category' => 'componentes',
                'title' => 'Reemplazar un procesador de escritorio',
                'slug' => 'cambiar-procesador',
                'excerpt' => 'Verifica el zócalo y la BIOS, retira el disipador y coloca el procesador sin forzar sus contactos.',
                'introduction' => 'El procesador debe ser compatible con el zócalo, el conjunto de circuitos y la versión de BIOS. Consulta la lista de compatibilidad de la placa antes de comprarlo.',
                'level' => 'avanzado',
                'duration_minutes' => 50,
                'steps' => [
                    ['title' => 'Verifica la compatibilidad de la placa', 'body' => 'Consulta el fabricante, el zócalo, el conjunto de circuitos, la versión mínima de BIOS y los límites térmicos antes de iniciar.'],
                    ['title' => 'Retira el disipador', 'body' => 'Apaga y desconecta el equipo. Afloja el disipador de forma gradual y desconecta su ventilador.'],
                    ['title' => 'Cambia el procesador', 'body' => 'Libera el mecanismo del zócalo, retira el procesador por los bordes y alinea las marcas del nuevo. No presiones ni deslices el procesador.'],
                    ['title' => 'Aplica pasta y vuelve a montar', 'body' => 'Aplica la cantidad recomendada por el fabricante, fija el disipador en cruz y conecta su ventilador.'],
                    ['title' => 'Verifica las temperaturas', 'body' => 'Enciende, confirma que el sistema reconozca el procesador y vigila las temperaturas bajo una carga moderada.', 'safety_note' => 'Si el zócalo o los contactos están dañados, no fuerces el montaje y solicita asistencia técnica.'],
                ],
                'tools' => ['pulsera-antiestatica', 'destornillador-phillips', 'pasta-termica'],
            ],
            [
                'category' => 'componentes',
                'title' => 'Cambiar la pasta térmica del procesador',
                'slug' => 'cambiar-pasta-termica',
                'excerpt' => 'Limpia el contacto del disipador y aplica pasta térmica nueva de manera uniforme.',
                'introduction' => 'Si las temperaturas aumentaron, revisa primero la ventilación y el montaje. Cambiar la pasta no corrige un disipador incompatible o un ventilador detenido.',
                'level' => 'intermedio',
                'duration_minutes' => 35,
                'steps' => [
                    ['title' => 'Apaga y retira el disipador', 'body' => 'Desconecta el equipo y libera el disipador según el manual del fabricante.'],
                    ['title' => 'Limpia las superficies', 'body' => 'Retira la pasta anterior con material sin pelusa y el producto recomendado para componentes electrónicos.'],
                    ['title' => 'Aplica una cantidad moderada', 'body' => 'Coloca la cantidad y el patrón indicados por el fabricante de la pasta, sin tocar los contactos.'],
                    ['title' => 'Monta y valida', 'body' => 'Fija el disipador uniformemente, conecta el ventilador y observa las temperaturas tras iniciar.'],
                ],
                'tools' => ['pulsera-antiestatica', 'destornillador-phillips', 'pasta-termica'],
            ],
            [
                'category' => 'componentes',
                'title' => 'Actualizar un disco duro a una unidad SSD',
                'slug' => 'instalar-unidad-ssd',
                'excerpt' => 'Prepara una copia de seguridad y revisa conexiones antes de instalar una nueva unidad.',
                'introduction' => 'Confirma el formato físico y la interfaz compatible. Decide si harás una instalación limpia o una migración antes de desconectar el disco actual.',
                'level' => 'principiante',
                'duration_minutes' => 40,
                'steps' => [
                    ['title' => 'Respalda tus datos', 'body' => 'Verifica una copia de los archivos importantes y anota el método de reinstalación o migración.'],
                    ['title' => 'Comprueba el formato y la interfaz', 'body' => 'Revisa el manual del equipo para identificar SATA de 2,5 pulgadas, M.2 SATA o NVMe.'],
                    ['title' => 'Instala la unidad', 'body' => 'Apaga y desconecta el equipo. Fija la unidad y conecta los cables o tornillos indicados por el fabricante.'],
                    ['title' => 'Inicializa e instala', 'body' => 'Arranca el instalador o el sistema existente y confirma en BIOS/UEFI que la unidad aparezca.'],
                ],
                'tools' => ['destornillador-phillips'],
            ],
            [
                'category' => 'mantenimiento-preventivo',
                'title' => 'Lista mensual de mantenimiento',
                'slug' => 'lista-mensual-mantenimiento',
                'excerpt' => 'Una lista breve para revisar actualizaciones, copias de seguridad, espacio y ventilación.',
                'introduction' => 'El mantenimiento preventivo combina hábitos digitales y físicos. Registra las tareas realizadas para detectar cambios a tiempo.',
                'level' => 'principiante',
                'duration_minutes' => 20,
                'steps' => [
                    ['title' => 'Revisa actualizaciones', 'body' => 'Instala actualizaciones del sistema y aplicaciones desde sus canales oficiales.'],
                    ['title' => 'Verifica respaldos', 'body' => 'Comprueba que la copia de seguridad mas reciente se pueda abrir y restaurar.'],
                    ['title' => 'Revisa el espacio y las alertas', 'body' => 'Comprueba el almacenamiento disponible, los mensajes de error y cualquier comportamiento inusual.'],
                    ['title' => 'Inspecciona la ventilación externa', 'body' => 'Mantén despejadas las rejillas y observa ruidos o temperaturas fuera de lo habitual.'],
                ],
                'tools' => [],
            ],
        ];

        foreach ($guides as $definition) {
            $guide = Guide::updateOrCreate(
                ['slug' => $definition['slug']],
                [
                    'category_id' => $categories[$definition['category']]->id,
                    'title' => $definition['title'],
                    'excerpt' => $definition['excerpt'],
                    'introduction' => $definition['introduction'],
                    'level' => $definition['level'],
                    'duration_minutes' => $definition['duration_minutes'],
                    'is_published' => true,
                ],
            );

            $guide->steps()->delete();
            foreach ($definition['steps'] as $position => $step) {
                $guide->steps()->create([
                    'position' => $position + 1,
                    'title' => $step['title'],
                    'body' => $step['body'],
                    'safety_note' => $step['safety_note'] ?? null,
                ]);
            }

            $guide->tools()->sync(collect($definition['tools'])->mapWithKeys(fn (string $slug) => [
                $tools[$slug]->id => ['usage_note' => null],
            ])->all());
        }
    }
}
