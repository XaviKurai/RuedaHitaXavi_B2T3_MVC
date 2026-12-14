<?php

/**
 * Desa avisos de sessió per mostrar-los una sola vegada.
 */
class FlashMessages
{
    private const TYPES = ['success', 'error', 'warning', 'info'];

    /**
     * Afegeix un missatge de tipus conegut a la sessió actual.
     */
    public static function add(string $type, string $message): void
    {
        // Acceptem només els tipus que el layout sap convertir en alertes Bootstrap.
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException('El tipus de missatge flash no és vàlid.');
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new LogicException('Cal iniciar la sessió abans de desar un missatge flash.');
        }

        $_SESSION['flash'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Retorna els missatges pendents i els elimina de la sessió.
     */
    public static function getAll(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            throw new LogicException('Cal iniciar la sessió abans de llegir missatges flash.');
        }

        // Llegir-los també els consumeix: un missatge només apareix a la pàgina següent.
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $messages;
    }
}
