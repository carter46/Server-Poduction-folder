<?php
/**
 * license_settings.ui_template — global public UI presentation (classic|slate|aurora).
 */

return [
    'id' => '2026_12_01_100000_ui_template',
    'description' => 'license_settings.ui_template ENUM for Classic/Slate/Aurora public templates',
    'up' => function (PDO $pdo) {
        DatabaseAutoMigrate::ensureColumn(
            $pdo,
            'license_settings',
            'ui_template',
            "`ui_template` ENUM('classic','slate','aurora') NOT NULL DEFAULT 'classic'"
        );
    },
];
