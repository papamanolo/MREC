<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicRepairPagesTest extends TestCase
{
    #[DataProvider('repairPages')]
    public function test_public_repair_page_renders_its_topic(string $uri, string $heading): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee($heading);
    }

    #[DataProvider('helpPages')]
    public function test_existing_help_page_links_to_its_related_repair_topic(string $uri, string $topicPath, string $label): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee($topicPath)
            ->assertSee($label);
    }

    public static function repairPages(): array
    {
        return [
            'computadora que no enciende' => ['/reparaciones/no-enciende', 'Diagnostica una computadora que no enciende.'],
            'pantalla azul' => ['/reparaciones/pantalla-azul', 'Entiende y revisa una pantalla azul.'],
            'sobrecalentamiento' => ['/reparaciones/sobrecalentamiento', 'Controla el sobrecalentamiento del equipo.'],
            'limpieza fisica' => ['/mantenimiento/limpieza-fisica', 'Limpia el equipo sin dañar sus componentes.'],
            'copia de seguridad' => ['/respaldo/copias-seguridad', 'Haz una copia de seguridad antes de reparar.'],
            'recuperar archivos' => ['/respaldo/recuperar-archivos', 'Actúa con cuidado para recuperar tus archivos.'],
            'compatibilidad de componentes' => ['/componentes/compatibilidad', 'Comprueba la compatibilidad antes de comprar.'],
            'problemas de wifi' => ['/red/problemas-wifi', 'Recupera la conexión Wi-Fi paso a paso.'],
            'teclado o mouse' => ['/perifericos/fallas-teclado-mouse', 'Revisa un teclado o mouse que no responde.'],
            'primer arranque' => ['/reparaciones/primer-arranque', 'Comprueba el equipo después de una reparación.'],
        ];
    }

    public static function helpPages(): array
    {
        return [
            'diagnostico ofrece la guia sin energia' => ['/diagnostico', '/reparaciones/no-enciende', 'No enciende'],
            'diagnostico ofrece la guia de pantalla azul' => ['/diagnostico', '/reparaciones/pantalla-azul', 'Pantalla azul'],
            'diagnostico ofrece la guia de temperatura' => ['/diagnostico', '/reparaciones/sobrecalentamiento', 'Se calienta demasiado'],
            'diagnostico ofrece la guia de wifi' => ['/diagnostico', '/red/problemas-wifi', 'Problemas de Wi-Fi'],
            'diagnostico ofrece la guia de perifericos' => ['/diagnostico', '/perifericos/fallas-teclado-mouse', 'Teclado o mouse'],
            'diagnostico ofrece la guia del primer arranque' => ['/diagnostico', '/reparaciones/primer-arranque', 'Primer arranque'],
            'mantenimiento ofrece la limpieza fisica' => ['/mantenimiento-preventivo', '/mantenimiento/limpieza-fisica', 'Limpieza física'],
            'mantenimiento ofrece la guia de temperatura' => ['/mantenimiento-preventivo', '/reparaciones/sobrecalentamiento', 'Sobrecalentamiento'],
            'lista de revision ofrece copias de seguridad' => ['/lista-revision', '/respaldo/copias-seguridad', 'Crear una copia de seguridad'],
            'lista de revision ofrece recuperar archivos' => ['/lista-revision', '/respaldo/recuperar-archivos', 'Recuperar archivos'],
            'componentes ofrece compatibilidad' => ['/componentes', '/componentes/compatibilidad', 'Compatibilidad'],
            'componentes ofrece el primer arranque' => ['/componentes', '/reparaciones/primer-arranque', 'Primer arranque'],
        ];
    }
}
