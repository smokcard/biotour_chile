<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

/**
 * Contrato con el modulo de Reserva (otro grupo). Ver docs/INTEGRACION.md.
 * Nuestro modulo depende SOLO de esta interfaz, no de su implementacion.
 */
interface ReservaGatewayInterface
{
    /** IDs de ofertas con disponibilidad en el rango para N personas. */
    public function ofertasDisponibles(string $fechaInicio, string $fechaFin, int $personas): array;

    /** KPIs resumidos para el dashboard del admin. */
    public function resumenReservas(array $filtros = []): array;

    /** Conteo de reservas por codigo de estado: ['reservada'=>n, ...]. */
    public function reservasPorEstado(): array;

    /** Monto CLP de comision por cobrar (estimado). */
    public function comisionPendiente(): int;

    /** URL del modulo de reserva para el boton "Reservar". */
    public function urlReservar(int $ofertaId): string;

    /**
     * Si el contacto/direccion exacta de la pyme debe ser visible para este
     * usuario (regla: solo con reserva pagada y validada). Por defecto false.
     */
    public function contactoVisible(int $ofertaId, ?int $usuarioId): bool;
}
