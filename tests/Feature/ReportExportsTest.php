<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Distribuidor;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReportExportsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_inventario_se_descarga_en_xlsx_seguro_y_pdf(): void
    {
        $producto = $this->producto('=HYPERLINK("https://example.test")');
        $inventario = $this->inventario('Inventario diciembre', '2026-12-01', 'cerrado');
        $inventario->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 4.5, 'observaciones' => '+texto de prueba']);

        $excel = $this->get(route('informes.inventario.excel', $inventario))->assertOk();
        $this->assertSame('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', $excel->headers->get('Content-Type'));
        $this->assertStringStartsWith('PK', $excel->getContent());
        $xml = $this->xlsxXml($excel->getContent());
        $this->assertStringContainsString('Inventario diciembre', $xml);
        $this->assertStringContainsString('Distribuidor', $xml);
        $this->assertStringContainsString('=HYPERLINK(', $xml);
        $this->assertStringNotContainsString('<f>', $xml, 'Las celdas de texto deben ser cadenas, nunca fórmulas.');

        $open = $this->inventario('Inventario abierto', '2026-12-02', 'abierto');
        $open->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 1]);
        $this->assertStringContainsString('Estado: Abierto', $this->xlsxXml($this->get(route('informes.inventario.excel', $open))->getContent()));

        $pdf = $this->get(route('informes.inventario.pdf', $inventario))->assertOk();
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
    }

    public function test_comparativas_se_descargan_en_excel_y_pdf_con_unidades_y_nota(): void
    {
        $producto = $this->producto('Cerveza');
        $first = $this->inventario('Cierre 1', '2026-10-01', 'cerrado');
        $second = $this->inventario('Cierre 2', '2026-11-01', 'cerrado');
        $first->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 10]);
        $second->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 7]);
        $params = ['inventario_1' => $first->id, 'inventario_2' => $second->id];

        $excel = $this->get(route('informes.comparativa.excel', $params))->assertOk();
        $xml = $this->xlsxXml($excel->getContent());
        $this->assertStringContainsString('Diferencia', $xml);
        $this->assertStringContainsString('Cierre 1', $xml);
        $this->assertStringContainsString('Cierre 2', $xml);
        $this->assertStringContainsString('variaciones de existencias', $xml);
        $this->get(route('informes.comparativa.pdf', $params))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_exportaciones_de_alertas_respetan_filtros_y_usan_alertas_compartidas(): void
    {
        $producto = $this->producto('Agua', 5);
        $cerrado = $this->inventario('Cerrado reciente', '2026-11-01', 'cerrado');
        $abierto = $this->inventario('Abierto posterior', '2026-12-01', 'abierto');
        $cerrado->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 2]);
        $abierto->detalles()->create(['producto_id' => $producto->id, 'cantidad' => 0]);

        $query = ['tipo' => 'bajo_minimo', 'distribuidor_id' => $producto->distribuidor_id, 'categoria_id' => $producto->categoria_id];
        $excel = $this->get(route('informes.alertas.excel', $query))->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $xml = $this->xlsxXml($excel->getContent());
        $this->assertStringContainsString('Agua', $xml);
        $this->assertStringContainsString('Por debajo del stock mínimo', $xml);
        $this->assertStringNotContainsString('Sin existencias', $xml);
        $this->get(route('informes.alertas.pdf', $query))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('informes.alertas.pdf', ['tipo' => 'sin_existencias']))->assertOk();
    }

    public function test_exportaciones_respetan_permisos_en_el_servidor(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['permissions' => ['gestionar_inventarios' => false, 'ver_comparativas' => false, 'ver_alertas_existencias' => false]])->save();
        $this->actingAs($user);
        $inventario = $this->inventario('Privado', '2026-12-01', 'cerrado');

        $this->get(route('informes.inventario.excel', $inventario))->assertForbidden();
        $this->get(route('informes.alertas.pdf'))->assertForbidden();
        $this->get(route('informes.comparativa.pdf', ['inventario_1' => $inventario->id, 'inventario_2' => $inventario->id]))->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN, 'permissions' => []])->save();
        $this->actingAs($admin)->get(route('informes.inventario.pdf', $inventario))->assertOk();

        $employee = User::factory()->create();
        $employee->forceFill(['permissions' => ['gestionar_inventarios' => true]])->save();
        $this->actingAs($employee)->get(route('informes.inventario.excel', $inventario))->assertOk();
    }

    private function xlsxXml(string $zip): string
    {
        $position = 0;
        $xml = '';
        while (substr($zip, $position, 4) === "PK\x03\x04") {
            $header = unpack('Vsignature/vversion/vflags/vmethod/vtime/vdate/Vcrc/Vcompressed/Vsize/vname/vextra', substr($zip, $position, 30));
            $name = substr($zip, $position + 30, $header['name']);
            $dataOffset = $position + 30 + $header['name'] + $header['extra'];
            $data = substr($zip, $dataOffset, $header['compressed']);
            if ($header['method'] === 8) $data = gzinflate($data);
            $xml .= $data;
            $position = $dataOffset + $header['compressed'];
        }
        return $xml;
    }

    private function producto(string $nombre, ?float $stockMinimo = null): Producto
    {
        $distribuidor = Distribuidor::create(['nombre' => 'Distribuidor '.uniqid()]);
        $categoria = Categoria::create(['nombre' => 'Categoría '.uniqid()]);
        return Producto::create(['nombre' => $nombre, 'distribuidor_id' => $distribuidor->id, 'categoria_id' => $categoria->id, 'unidad_medida' => 'kg', 'stock_minimo' => $stockMinimo, 'activo' => true]);
    }

    private function inventario(string $nombre, string $fecha, string $estado): Inventario
    {
        return Inventario::create(['nombre' => $nombre, 'fecha_inicio' => $fecha, 'fecha_cierre' => $estado === 'cerrado' ? $fecha : null, 'estado' => $estado]);
    }
}
