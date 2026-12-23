<?php

namespace Tests\Unit;

use App\Support\Periods;
use PHPUnit\Framework\TestCase;

/** Reglas puras del cierre de pagos: rango del período y minutos de salida tardía (no necesitan base de datos). */
class PeriodsTest extends TestCase
{
    public function test_quincena_se_corta_el_dia_15(): void
    {
        $this->assertSame(['2026-11-01', '2026-11-15'], Periods::rangeFor('2026-11-01', 'quincenal'));
        $this->assertSame(['2026-11-01', '2026-11-15'], Periods::rangeFor('2026-11-15', 'quincenal'));
        $this->assertSame(['2026-11-16', '2026-11-30'], Periods::rangeFor('2026-11-16', 'quincenal'));
    }

    public function test_segunda_quincena_llega_al_fin_de_mes(): void
    {
        $this->assertSame(['2026-12-16', '2026-12-31'], Periods::rangeFor('2026-12-31', 'quincenal'));
        $this->assertSame(['2027-02-16', '2027-02-28'], Periods::rangeFor('2027-02-20', 'quincenal'));
        $this->assertSame(['2028-02-16', '2028-02-29'], Periods::rangeFor('2028-02-20', 'quincenal'));
    }

    public function test_periodo_mensual_cubre_el_mes_completo(): void
    {
        $this->assertSame(['2026-11-01', '2026-11-30'], Periods::rangeFor('2026-11-18', 'mensual'));
    }

    public function test_salida_tardia_se_cuenta_en_tramos_de_15_minutos(): void
    {
        $end = '2026-11-10 20:00:00';
        $this->assertSame(0, Periods::lateMinutes($end, '2026-11-10 20:14:59', 0));
        $this->assertSame(15, Periods::lateMinutes($end, '2026-11-10 20:15:00', 0));
        $this->assertSame(30, Periods::lateMinutes($end, '2026-11-10 20:44:00', 0));
    }

    public function test_horas_extra_autorizadas_descuentan_la_salida_tardia(): void
    {
        $end = '2026-11-10 20:00:00';
        $this->assertSame(0, Periods::lateMinutes($end, '2026-11-10 21:00:00', 1.0));
        $this->assertSame(30, Periods::lateMinutes($end, '2026-11-10 21:30:00', 1.0));
    }

    public function test_sin_salida_o_con_salida_anticipada_no_hay_minutos_tardios(): void
    {
        $this->assertSame(0, Periods::lateMinutes('2026-11-10 20:00:00', null, 0));
        $this->assertSame(0, Periods::lateMinutes('2026-11-10 20:00:00', '2026-11-10 19:00:00', 0));
    }

    public function test_un_turno_nocturno_cuenta_en_el_dia_de_santiago(): void
    {
        // 02:00 UTC del 16 = 23:00 del 15 en Santiago: queda en la primera quincena
        $this->assertSame('2026-11-15', Periods::localDate('2026-11-16 02:00:00'));
    }
}
